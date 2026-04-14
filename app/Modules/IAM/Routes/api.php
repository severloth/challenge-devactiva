<?php

use App\Modules\IAM\Actions\CreateUserAction;
use App\Modules\IAM\Actions\DeleteUserAction;
use App\Modules\IAM\Actions\ListUsersAction;
use App\Modules\IAM\Actions\LoginAction;
use App\Modules\IAM\Actions\LogoutAction;
use App\Modules\IAM\Actions\ShowUserAction;
use App\Modules\IAM\Actions\UpdateUserAction;
use Illuminate\Support\Facades\Route;

Route::post('/auth/login', LoginAction::class);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/auth/logout', LogoutAction::class);

    Route::get('/users', ListUsersAction::class);
    Route::post('/users', CreateUserAction::class);
    Route::get('/users/{user}', ShowUserAction::class);
    Route::put('/users/{user}', UpdateUserAction::class);
    Route::delete('/users/{user}', DeleteUserAction::class);
});
