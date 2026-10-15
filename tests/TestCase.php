<?php

namespace Datalogix\GuardianBr\Tests;

use Datalogix\GuardianBr\BrServiceProvider;
use Datalogix\GuardianPluginKit\Testing\TestCase as GuardianTestCase;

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
