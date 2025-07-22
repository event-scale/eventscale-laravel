<?php

namespace JoBins\Events\Producer;

enum EventType: string
{
    case CREATED = 'created';
    case UPDATED = 'updated';
    case DELETED = 'deleted';
}
