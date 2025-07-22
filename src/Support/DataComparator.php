<?php

namespace JoBins\Events\Support;

use Illuminate\Support\Arr;

class DataComparator
{
    public static function isAssocArray(mixed $array): bool
    {
        return is_array($array) && Arr::isAssoc($array);
    }

    public static function changes(array $original, array $attributes, string $parentKey = '')
    {
        $allKeys = array_unique(array_merge(array_keys($original), array_keys($attributes)));

        $changes = [];

        foreach ($allKeys as $key) {
            $fullKey = $parentKey ? "{$parentKey}.{$key}" : $key;

            $oldValue = $original[$key] ?? null;
            $newValue = $attributes[$key] ?? null;

            if (self::isAssocArray($newValue) && self::isAssocArray($oldValue)) {
                $arrayChanges = self::changes($oldValue, $newValue, $fullKey);
                $changes      = [...$changes, ...$arrayChanges];

                continue;
            }

            // If the data types are array
            if (is_array($newValue) && is_array($oldValue)) {
                sort($newValue);
                sort($oldValue);
            }

            if ($oldValue !== $newValue) {
                $changes[$fullKey] = $oldValue;
            }
        }

        return $changes;
    }
}
