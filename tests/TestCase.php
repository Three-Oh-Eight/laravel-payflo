<?php

declare(strict_types=1);

namespace ThreeOhEight\Payflo\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use ThreeOhEight\Payflo\Facades\Payflo;
use ThreeOhEight\Payflo\PayfloServiceProvider;

abstract class TestCase extends Orchestra
{
    /**
     * @return array<int, class-string>
     */
    protected function getPackageProviders($app): array
    {
        return [PayfloServiceProvider::class];
    }

    /**
     * @return array<string, class-string>
     */
    protected function getPackageAliases($app): array
    {
        return [
            'Payflo' => Payflo::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('payflo.enabled', true);
        $app['config']->set('payflo.api_key', 'test-key');
        $app['config']->set('payflo.base_url', 'https://payflo.test/api/v1');
        $app['config']->set('payflo.currency_id', 1);
        $app['config']->set('payflo.country_id', 150);
    }
}
