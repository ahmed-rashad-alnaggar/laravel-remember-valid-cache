<?php

use Alnaggar\Laravel\RememberValidCacheServiceProvider;
use Illuminate\Foundation\Application;

return Application::configure(basePath: dirname(__DIR__))
    ->withProviders([RememberValidCacheServiceProvider::class])
    ->withExceptions()
    ->create()
    ->useAppPath(dirname(__DIR__).'/src');
