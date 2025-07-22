<?php

namespace JoBins\Events\Producer;

use JoBins\Events\Brokers\EventBridge;
use JoBins\Events\Events\EventProduced;

class EventProducer
{
    public ?string $topic = null;

    public ?Message $message = null;

    public static function publish(): EventProducer
    {
        return new self();
    }

    public function onTopic(?string $topic): static
    {
        $this->topic = $topic;

        return $this;
    }

    public function withMessage(Message $message): static
    {
        $this->message = $message;

        return $this;
    }

    public function send(): void
    {
        EventBridge::new()->send(
            detail: $this->message->toArray(),
            detailType: $this->topic,
        );

        event(new EventProduced($this->message, $this->topic));
    }
}
