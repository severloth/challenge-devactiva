<?php

namespace App\Modules\IAM\Actions;

use Lorisleiva\Actions\Concerns\AsAction;

class LogoutAction
{
    use AsAction;

    public function handle(): void
    {
        request()->user()->currentAccessToken()->delete();
    }

    public function asController(): \Illuminate\Http\JsonResponse
    {
        $this->handle();

        return response()->json(['message' => 'Sesión cerrada correctamente.']);
    }
}
