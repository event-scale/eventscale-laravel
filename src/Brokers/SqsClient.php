<?php

namespace JoBins\Events\Brokers;

use Aws\Exception\AwsException;
use Aws\Result;
use Aws\Sqs\SqsClient as BaseSqsClient;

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
                        'FifoQueue'                 => 'true',
                        'DelaySeconds'              => '0',
                        'VisibilityTimeout'         => '30',
                        'ContentBasedDeduplication' => 'true'
                    ],
                ]);
            }

            throw $e;
        }
    }

    public function getQueueArn(string $queueName): string
    {
        $queueUrl = $this->getQueueUrl($queueName);

        return $this->client->getQueueArn($queueUrl);
    }

    public function getQueueUrl(string $queueName)
    {
        $result = $this->createQueueIfNotExist($queueName);

        return $result->toArray()['QueueUrl'];
    }

    public function getClient()
    {
        return $this->client;
    }
}
