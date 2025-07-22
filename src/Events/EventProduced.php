<?php

namespace JoBins\Events\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use JoBins\Events\Producer\Message;

class EventProduced
{
    use Dispatchable, SerializesModels;

    public function __construct(protected Message $message, protected ?string $topic) {}
}
