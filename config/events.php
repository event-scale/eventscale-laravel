<?php

return [
    'default' => env('EVENT_DRIVER', 'eventbridge'),

    'connections' => [
        'eventbridge' => [
            'source'   => env('EVENT_DRIVER_SOURCE', 'JoBins.Core'),
            'endpoint' => env('AWS_EVENTBRIDGE_ENDPOINT', 'http://localhost:4566'),
            'key'      => env('AWS_EVENTBRIDGE_ACCESS_KEY_ID', 'test'),
            'secret'   => env('AWS_EVENTBRIDGE_SECRET_ACCESS_KEY', 'test'),
            'region'   => env('AWS_EVENTBRIDGE_REGION', 'us-east-1'),
        ],
    ],
];
