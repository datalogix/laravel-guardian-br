<?php

namespace Datalogix\GuardianBr\Tests;

use Datalogix\Guardian\Testing\TestCase as GuardianTestCase;
use Datalogix\GuardianBr\BrServiceProvider;

/**
 * Guardian's own test case, with the package installed.
 */
abstract class TestCase extends GuardianTestCase
{
    protected function getPackageProviders($app): array
    {
        return [...parent::getPackageProviders($app), BrServiceProvider::class];
    }
}
