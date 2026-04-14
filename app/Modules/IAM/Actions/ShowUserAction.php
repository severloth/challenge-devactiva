<?php

namespace App\Modules\IAM\Actions;

use App\Modules\IAM\DataObjects\UserData;
use App\Modules\IAM\Models\User;
use Illuminate\Http\JsonResponse;
use Lorisleiva\Actions\Concerns\AsAction;

class ShowUserAction
{
    use AsAction;

    public function handle(User $user): UserData
    {
        return UserData::fromModel($user);
    }

    public function asController(User $user): JsonResponse
    {
        return response()->json(['data' => $this->handle($user)->toArray()]);
    }
}
