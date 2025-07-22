<?php

namespace JoBins\Events;

use Illuminate\Support\ServiceProvider;

class JoBinsEventServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        app('queue')->extend('sqsEvent', function () {
            return new SqsEventConnector();
        });
    }

    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/events.php', 'events'
        );
    }
}
