<?php

use App\Modules\Content\Providers\ContentServiceProvider;
use App\Modules\IAM\Providers\IamServiceProvider;
use App\Providers\AppServiceProvider;

return [
    AppServiceProvider::class,
    IamServiceProvider::class,
    ContentServiceProvider::class,
];
