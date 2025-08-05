<?php

namespace JoBins\Events;

use Illuminate\Support\ServiceProvider;
use JoBins\Events\Console\SettingSyncCommand;

class JoBinsEventServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        app('queue')->extend('sqsEvent', function () {
            return new SqsEventConnector();
        });

        $this->publishes([
            __DIR__.'/../config/events.php' => config_path('events.php'),
        ]);

        $this->commands([
            SettingSyncCommand::class,
        ]);
    }

    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/events.php', 'events'
        );
    }
}
