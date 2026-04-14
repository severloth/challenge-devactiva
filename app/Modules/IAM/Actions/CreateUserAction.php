<?php

namespace App\Modules\IAM\Actions;

use App\Modules\IAM\Contracts\UserRepositoryInterface;
use App\Modules\IAM\DataObjects\UserData;
use App\Modules\IAM\Models\User;
use Illuminate\Http\JsonResponse;
use Lorisleiva\Actions\ActionRequest;
use Lorisleiva\Actions\Concerns\AsAction;

class CreateUserAction
{
    use AsAction;

    public function __construct(private readonly UserRepositoryInterface $users) {}

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', 'in:admin,editor'],
            'status' => ['sometimes', 'in:active,inactive'],
        ];
    }

    public function handle(array $data): User
    {
        return $this->users->create($data);
    }

    public function asController(ActionRequest $request): JsonResponse
    {
        $user = $this->handle($request->validated());

        return response()->json(['data' => UserData::fromModel($user)->toArray()], 201);
    }
}
