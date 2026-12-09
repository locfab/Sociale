<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Garde-fou : RefreshDatabase vide la base, ne jamais le laisser viser MySQL de dev.
        if (config('database.default') !== 'sqlite') {
            $this->fail('Les tests doivent tourner sur sqlite (voir phpunit.xml), pas sur '.config('database.default'));
        }
    }
}
