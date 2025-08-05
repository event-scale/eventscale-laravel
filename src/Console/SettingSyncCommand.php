<?php

namespace JoBins\Events\Console;

use Illuminate\Console\Command;
use Illuminate\Support\Str;
use JoBins\Events\Brokers\EventBridge;

class SettingSyncCommand extends Command
{
    protected $signature = 'jobins:events:setting-sync';

    public function handle(): void
    {
        $this->syncRules();

        $this->syncTargets();
        $this->info("Event Settings Sync Completed.");
    }

    protected function syncRules(): void
    {
        $rules = config('events.connections.eventbridge.rules');

        $eventBridgeClient = EventBridge::new()->getClient();

        foreach ($rules as $rule) {
            $attributes = $this->prepareAttributes($rule);

            $eventBridgeClient->putRule($attributes);
        }
    }

    public function syncTargets(): void
    {
        $targets           = config('events.connections.eventbridge.targets');
        $eventBridgeClient = EventBridge::new()->getClient();

        foreach ($targets as $target) {
            $attributes = $this->prepareAttributes($target);

            $eventBridgeClient->putTargets($attributes);
        }
    }

    protected function prepareAttributes(array $attributes): array
    {
        return collect($attributes)
            ->mapWithKeys(function ($value, $key) {
                $value = value($value);

                if (is_array($value)) {
                    $value = $this->prepareAttributes($value);
                }

                return [Str::pascal($key) => $value];
            })->toArray();
    }
}
