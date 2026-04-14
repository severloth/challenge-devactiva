<?php

namespace App\Modules\IAM\Actions;

use App\Modules\IAM\Contracts\UserRepositoryInterface;
use App\Modules\IAM\Models\User;
use Lorisleiva\Actions\Concerns\AsAction;

class DeleteUserAction
{
    use AsAction;

    public function __construct(private readonly UserRepositoryInterface $users) {}

    public function handle(User $user): void
    {
        $this->users->delete($user);
    }

    public function asController(User $user): \Illuminate\Http\JsonResponse
    {
        $this->handle($user);

        return response()->json(null, 204);
    }
}
