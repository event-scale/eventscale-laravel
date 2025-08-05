<?php

use JoBins\Events\Brokers\SqsClient;

$eventBridgeRuleName     = env('AWS_EVENTBRIDGE_RULE', 'ListenJoBinsEvents');
$eventBridgeSqsQueueName = env('AWS_EVENTBRIDGE_SQS_QUEUE', 'jobins-events-queue').'.fifo';

return [
    'default' => env('EVENT_DRIVER', 'eventbridge'),

    'connections' => [
        'eventbridge' => [
            'source'   => env('EVENT_DRIVER_SOURCE', 'JoBins.Core'),
            'endpoint' => env('AWS_EVENTBRIDGE_ENDPOINT', 'http://localhost:4566'),
            'key'      => env('AWS_EVENTBRIDGE_ACCESS_KEY_ID', 'test'),
            'secret'   => env('AWS_EVENTBRIDGE_SECRET_ACCESS_KEY', 'test'),
            'region'   => env('AWS_EVENTBRIDGE_REGION', 'us-east-1'),

            'rules' => [
                [
                    'name'         => $eventBridgeRuleName,
                    'eventPattern' => json_encode([
                        'source' => [
                            'JoBins.Core',
                            'JoBins.API',
                        ]
                    ]),
                    'state'        => 'ENABLED',
                    'eventBusName' => 'default',
                ],
            ],

            'targets' => [
                [
                    'rule'         => $eventBridgeRuleName,
                    'eventBusName' => 'default',
                    'targets'      => [
                        [
                            'id'            => 'TargetSQSQueue',
                            'arn'           => fn() => SqsClient::new()->toQueueArn($eventBridgeSqsQueueName),
                            'sqsParameters' => [
                                'messageGroupId' => 'default',
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ],
];
