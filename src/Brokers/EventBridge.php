<?php

namespace JoBins\Events\Brokers;

use Aws\EventBridge\EventBridgeClient;

class EventBridge
{
    protected EventBridgeClient $client;

    public function __construct()
    {
        $this->client = new EventBridgeClient(array_filter([
            'region'      => config('events.connections.eventbridge.region'),
            'version'     => 'latest',
            'endpoint'    => config('events.connections.eventbridge.endpoint'),
            'credentials' => [
                'key'    => config('events.connections.eventbridge.key'),
                'secret' => config('events.connections.eventbridge.secret'),
            ],
        ]));
    }

    public static function new(): self
    {
        return new static();
    }

    public function getClient(): EventBridgeClient
    {
        return $this->client;
    }

    public function send(array $detail, string $detailType, string $bus = 'default'): void
    {
        $this->client->putEvents([
            'Entries' => [
                [
                    'Source'       => config('events.connections.eventbridge.source'),
                    'DetailType'   => $detailType,
                    'Detail'       => json_encode($detail),
                    'EventBusName' => $bus,
                ],
            ],
        ]);
    }
}
