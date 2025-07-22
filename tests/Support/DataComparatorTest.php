<?php

namespace JoBins\Events\Tests\Support;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class DataComparatorTest extends TestCase
{
    #[Test]
    public function it_does_not_complain_for_same_data()
    {
        $attributes = [
            'job_title'         => 'title',
            'is_email_verified' => true,
            'is_integer_1'      => 1,
            'is_integer_0'      => 0,
            'is_decimal'        => 0.9999999999,
            'array'             => ['array1', 'array2', 'array3'],
            'user'              => [
                'email' => 'example@jobins.jps',
                'name'  => 'Example User',
            ],
        ];

        $old = [
            'job_title'         => 'title',
            'is_email_verified' => true,
            'is_integer_1'      => 1,
            'is_integer_0'      => 0,
            'is_decimal'        => 0.9999999999,
            'array'             => ['array3', 'array2', 'array1'],
            'user'              => [
                'name'  => 'Example User',
                'email' => 'example@jobins.jp',
            ],
        ];

        $changes = \JoBins\Events\Support\DataComparator::changes($old, $attributes);

        $this->assertCount(0, $changes);
    }
}
