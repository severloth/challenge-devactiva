<?php

namespace App\Modules\IAM\Actions;

use App\Modules\IAM\Contracts\UserRepositoryInterface;
use Illuminate\Support\Facades\Hash;
use Lorisleiva\Actions\ActionRequest;
use Lorisleiva\Actions\Concerns\AsAction;

class LoginAction
{
    use AsAction;

    public function __construct(private readonly UserRepositoryInterface $users) {}

    public function rules(): array
    {
        return [
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    public function handle(string $email, string $password): array
    {
        $user = $this->users->findByEmail($email);

        if (!$user || !Hash::check($password, $user->password)) {
            abort(401, 'Las credenciales son incorrectas.');
        }

        if (!$user->isActive()) {
            abort(403, 'La cuenta está inactiva.');
        }

        $user->tokens()->delete();
        $token = $user->createToken('api-token')->plainTextToken;

        return ['user' => $user, 'token' => $token];
    }

    public function asController(ActionRequest $request): \Illuminate\Http\JsonResponse
    {
        $result = $this->handle(
            $request->validated('email'),
            $request->validated('password'),
        );

        return response()->json([
            'token' => $result['token'],
            'user' => [
                'id' => $result['user']->id,
                'name' => $result['user']->name,
                'email' => $result['user']->email,
                'role' => $result['user']->role,
            ],
        ]);
    }
}
