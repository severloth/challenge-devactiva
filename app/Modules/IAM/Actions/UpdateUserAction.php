<?php

namespace App\Modules\IAM\Actions;

use App\Modules\IAM\Contracts\UserRepositoryInterface;
use App\Modules\IAM\DataObjects\UserData;
use App\Modules\IAM\Models\User;
use Illuminate\Http\JsonResponse;
use Lorisleiva\Actions\ActionRequest;
use Lorisleiva\Actions\Concerns\AsAction;

class UpdateUserAction
{
    use AsAction;

    public function __construct(private readonly UserRepositoryInterface $users) {}

    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'string', 'max:255'],
            'email' => ['sometimes', 'email', 'unique:users,email,' . request()->route('user')],
            'password' => ['sometimes', 'string', 'min:8'],
            'role' => ['sometimes', 'in:admin,editor'],
            'status' => ['sometimes', 'in:active,inactive'],
        ];
    }

    public function handle(User $user, array $data): User
    {
        return $this->users->update($user, $data);
    }

    public function asController(ActionRequest $request, User $user): JsonResponse
    {
        $updated = $this->handle($user, $request->validated());

        return response()->json(['data' => UserData::fromModel($updated)->toArray()]);
    }
}
