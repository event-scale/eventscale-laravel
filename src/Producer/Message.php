<?php

namespace JoBins\Events\Producer;

class Message
{
    protected string $source;

    public function __construct(
        public ?string $key = null,
        public ?array $body = null,
        public ?array $headers = [],
    ) {
        $this->source = 'jobins.core';
    }

    public function toArray(): array
    {
        return [
            'key'     => $this->key,
            'body'    => $this->body,
            'headers' => $this->headers,
        ];
    }
}
