<?php

namespace JoBins\Events\Producer;

use Illuminate\Database\Eloquent\Model;
use JoBins\Events\Support\DataComparator;

trait HasEventProducer
{
    public static function bootHasEventProducer(): void
    {
        static::created(function (Model $model) {
            self::fireEvent($model, EventType::CREATED);
        });

        static::updated(function (Model $model) {
            self::fireEvent($model, EventType::UPDATED);
        });

        static::deleting(function (Model $model) {
            self::fireEvent($model, EventType::DELETED);
        });
    }

    public function getEventAttributes(): array
    {
        return $this->toArray();
    }

    public static function fireEvent(Model $model, EventType $eventType): void
    {
        $message = new Message(
            key: "{$model->getTable()}.{$model->getKey()}.{$eventType->value}",
            body: [
                'attributes' => $model->getEventAttributes(),
                'changes'    => DataComparator::changes($model->getOriginal(), $model->toArray()),
            ],
            headers: [
                'table'       => $model->getTable(),
                'action'      => $eventType->value,
                'identifier'  => $model->getKey(),
                'primary_key' => $model->primaryKey,
            ]
        );

        EventProducer::publish()
            ->onTopic($model->toTopics()->value)
            ->withMessage($message)
            ->send();
    }

    abstract public function toTopics(): EventTopic;
}
