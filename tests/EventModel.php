<?php

namespace JoBins\Events\Tests;

use Illuminate\Database\Eloquent\Model;
use JoBins\Events\Producer\EventTopic;
use JoBins\Events\Producer\HasEventProducer;

class EventModel extends Model
{
    use HasEventProducer;

    protected $table = 'test_events';

    protected $guarded = [];

    public function casts(): array
    {
        return [
            'boolean_example' => 'boolean',
            'decimal_example' => 'decimal:10',
            'array_example'   => 'array',
            'object_example'  => 'json'
        ];
    }

    public function toTopics(): EventTopic
    {
        return EventTopic::SOURCE_DATABASE;
    }
}
