<?php

use JoBins\Events\Brokers\SqsClient;

$eventBridgeRuleName     = env('AWS_EVENTBRIDGE_RULE', 'jobins-events-rule');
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

            'resources' => [
                'sqs' => [
                    'queue' => $eventBridgeSqsQueueName,
                ],
            ],

            'rules' => [
                [
                    'name'         => $eventBridgeRuleName,
                    'eventPattern' => json_encode([
                        'source' => [
                            'JoBins.Core',
                            'JoBins.API',
                        ],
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
                            'arn'           => fn () => SqsClient::new()->getQueueArn($eventBridgeSqsQueueName),
                            'sqsParameters' => [
                                'messageGroupId' => 'default',
                            ],
                        ],
                    ],
                ],
            ],

            'policy' => [
                'version'   => '2012-10-17',
                'id'        => 'EventBridgeSQSPolicy',
                'statement' => [
                    [
                        'sid'       => 'AllowEventBridgeSendMessage',
                        'effect'    => 'Allow',
                        'principal' => [
                            'Service' => 'events.amazonaws.com',
                        ],
                        'action'    => 'sqs:SendMessage',
                        'resource'  => fn () => SqsClient::new()->getQueueArn($eventBridgeSqsQueueName),
                    ],
                ],
            ],
        ],
    ],
];
