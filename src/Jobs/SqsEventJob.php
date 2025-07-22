<?php

namespace JoBins\Events\Jobs;

use Illuminate\Queue\Jobs\SqsJob;

class SqsEventJob extends SqsJob
{
    public function fire()
    {
        $payload = $this->payload();

        dd($payload);
    }
}
