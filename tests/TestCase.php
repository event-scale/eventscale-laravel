<?php

namespace JoBins\Events\Tests;

use Illuminate\Database\Schema\Blueprint;
use Orchestra\Testbench\TestCase as BaseTestCase;

class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->setUpDatabase($this->app);
    }

    protected function getEnvironmentSetUp($app): void
    {
        $app['config']->set('database.default', 'testbench');
        $app['config']->set('database.connections.testbench', [
            'driver'                  => 'sqlite',
            'database'                => ':memory:',
            'foreign_key_constraints' => true,
            'prefix'                  => '',
        ], 'constraints_set');

        $app['config']->set('events.connections.eventbridge', [
            'endpoint' => 'localhost:4566', // Fake Host
            'key'      => 'test',
            'secret'   => 'test',
            'region'   => 'us-east-1',
        ]);
    }

    protected function setUpDatabase($app): void
    {
        $app['db']->connection()->getSchemaBuilder()->create('test_events', function (Blueprint $table) {
            $table->id();
            $table->string('string_example')->nullable();
            $table->boolean('boolean_example')->nullable();
            $table->decimal('decimal_example', 10)->nullable();
            $table->json('array_example')->nullable();
            $table->json('object_example')->nullable();

            $table->timestamps();
        });
    }
}
