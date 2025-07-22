<?php

namespace JoBins\Events\Tests;

use Illuminate\Support\Facades\Http;
use PHPUnit\Framework\Attributes\Test;

class EventProducerTest extends TestCase
{
    #[Test]
    public function it_detects_the_changes()
    {
        Http::fake([
            // Stub a JSON response for GitHub endpoints...
            'eventbridge.host/*' => Http::response(['foo' => 'bar'], 200),
        ]);

        $event = EventModel::query()->create([
            'string_example'  => 'String',
            'boolean_example' => false,
            'decimal_example' => 1.1111,
            'array_example'   => ['First', 'Second', 'Third'],
            'object_example'  => ['email' => 'example', 'age' => 25],
        ]);

        $event = EventModel::query()->find($event->id);

        $event->update([
            'string_example'  => 'String Changes',
            'boolean_example' => true,
            'decimal_example' => 2.22222,
            'array_example'   => ['First', 'Second', 'Third', 'Fourth'],
            'object_example'  => ['email' => 'examples', 'age' => 26],
        ]);
    }

    #[Test]
    public function changes_are_empty_for_same_value()
    {
        $event = EventModel::query()->create([
            'string_example'  => 'String',
            'boolean_example' => false,
            'decimal_example' => 1.1111,
            'array_example'   => ['First', 'Second', 'Third'],
            'object_example'  => ['email' => 'example', 'age' => 25],
        ]);

        $event = EventModel::query()->find($event->id);

        $event->update([
            'string_example'  => 'String',
            'boolean_example' => 0,
            'decimal_example' => 1.1111,
            'array_example'   => ['First', 'Second', 'Third'],
            'object_example'  => ['email' => 'example', 'age' => 26],
        ]);
    }
}
