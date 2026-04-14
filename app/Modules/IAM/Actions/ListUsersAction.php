<?php

namespace App\Modules\IAM\Actions;

use App\Modules\IAM\Contracts\UserRepositoryInterface;
use App\Modules\IAM\DataObjects\UserData;
use Illuminate\Http\JsonResponse;
use Lorisleiva\Actions\Concerns\AsAction;

class ListUsersAction
{
    use AsAction;

    public function __construct(private readonly UserRepositoryInterface $users) {}

    public function handle(): \Illuminate\Pagination\LengthAwarePaginator
    {
        return $this->users->paginate();
    }

    public function asController(): JsonResponse
    {
        $paginator = $this->handle();

        return response()->json([
            'data' => $paginator->map(fn ($user) => UserData::fromModel($user)->toArray())->values(),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'last_page' => $paginator->lastPage(),
            ],
        ]);
    }
}
