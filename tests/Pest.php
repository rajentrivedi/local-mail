<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Rajentrivedi\LocalMail\Models\EmailMessage;

pest()->extend(\Tests\TestCase::class)
    ->use(RefreshDatabase::class)
    ->in('Feature');

// Helper function to create test emails
function createTestEmail(array $overrides = []): EmailMessage
{
    return EmailMessage::create(array_merge([
        'message_id' => 'test-' . uniqid(),
        'subject' => 'Test Email',
        'body' => '<p>This is a test email</p>',
        'to' => ['test@example.com'],
        'from' => ['from@example.com'],
        'cc' => [],
        'bcc' => [],
        'attachments' => [],
    ], $overrides));
}