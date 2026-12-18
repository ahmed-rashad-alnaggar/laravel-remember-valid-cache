<?php

namespace Tests;

use Alnaggar\Laravel\RememberValidCacheServiceProvider;
use Illuminate\Foundation\Testing\TestCase;

final class ServiceProviderTest extends TestCase
{
    public function test_the_package_provider_is_registered(): void
    {
        $this->assertTrue($this->app->runningUnitTests());
        $this->assertTrue($this->app->providerIsLoaded(RememberValidCacheServiceProvider::class));
    }
}
