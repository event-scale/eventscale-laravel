<?php

namespace JoBins\Events\Producer;

enum EventTopic: string
{
    case SOURCE_DATABASE = 'source.database.events';

    // TARGET topics — direct message to a specific service
    // case TARGET_JRS_AI     = 'target.jrs.ai.events';
    // case TARGET_JOBINS_API = 'target.jobins.api.events';
    // case TARGET_JOBINS     = 'target.jobins.events';
}
