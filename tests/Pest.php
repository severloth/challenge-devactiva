<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->in(
        'Feature',
        '../app/Modules/IAM/tests/unit',
        '../app/Modules/Content/tests/unit',
    );
