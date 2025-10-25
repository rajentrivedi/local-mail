<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        
        // Set up default configuration for tests
        config([
            'local-mail.table_name' => 'email_messages',
            'local-mail.truncate.enabled' => false,
        ]);
    }
}