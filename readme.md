# JoBins Events

### Listener

Define a queue

```php 
# queue.php
'events' => [
    'driver'       => 'sqsEvent',
    'key'          => env('AWS_ACCESS_KEY_ID', 'test'),
    'secret'       => env('AWS_SECRET_ACCESS_KEY', 'test'),
    'prefix'       => env('SQS_EVENT_PREFIX', 'http://sqs.us-east-1.localhost.localstack.cloud:4566/000000000000'),
    'queue'        => env('SQS_EVENT_QUEUE', 'jrs-queue'),
    'suffix'       => env('SQS_SUFFIX'),
    'region'       => env('AWS_DEFAULT_REGION', 'us-east-1'),
    'endpoint'     => 'http://sqs.us-east-1.localhost.localstack.cloud:4566',
    'after_commit' => false,
],
```
