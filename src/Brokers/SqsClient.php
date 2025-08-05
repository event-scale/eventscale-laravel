<?php

namespace JoBins\Events\Brokers;

use Aws\Exception\AwsException;
use Aws\Result;
use \Aws\Sqs\SqsClient as BaseSqsClient;

class SqsClient
{
    protected BaseSqsClient $client;

    public function __construct()
    {
        $this->client = new BaseSqsClient([
            'region'      => config('events.connections.eventbridge.region'),
            'version'     => 'latest',
            'credentials' => [
                'key'    => config('events.connections.eventbridge.key'),
                'secret' => config('events.connections.eventbridge.secret'),
            ],
        ]);
    }

    public static function new(): self
    {
        return new static();
    }

    public function createQueueIfNotExist(string $queueName): Result
    {
        try {
            return $this->client->getQueueUrl([
                'QueueName' => $queueName,
            ]);
        } catch (AwsException $e) {
            if ($e->getAwsErrorCode() === 'AWS.SimpleQueueService.NonExistentQueue') {
                return $this->client->createQueue([
                    'QueueName'  => $queueName,
                    'Attributes' => [
                        'FifoQueue'         => 'true',
                        'DelaySeconds'      => '0',
                        'VisibilityTimeout' => '30',
                    ],
                ]);
            }

            throw $e;
        }
    }

    public function toQueueArn(string $queueName): string
    {
        $result   = $this->createQueueIfNotExist($queueName);
        $queueURl = $result->toArray()['QueueUrl'];

        return $this->client->getQueueArn($queueURl);
    }
}
