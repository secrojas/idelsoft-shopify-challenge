<?php

use Nuwave\Lighthouse\Testing\MakesGraphQLRequests;

pest()->extend(Tests\TestCase::class)
    ->use(Illuminate\Foundation\Testing\RefreshDatabase::class)
    ->use(MakesGraphQLRequests::class)
    ->in('Feature');

pest()->extend(Tests\TestCase::class)
    ->in('Unit');
