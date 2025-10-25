<?php

use Rajentrivedi\LocalMail\Models\EmailMessage;
use Illuminate\Support\Facades\Config;

test('it uses configured table name', function () {
    Config::set('local-mail.table_name', 'custom_emails');
    
    $email = new EmailMessage();
    
    expect($email->getTable())->toBe('custom_emails');
});

test('it defaults to standard table name when not configured', function () {
    Config::set('local-mail.table_name', null);
    
    $email = new EmailMessage();
    
    expect($email->getTable())->toBe('email_messages');
});

test('it can create email message', function () {
    $email = createTestEmail();
    
    expect($email)
        ->toBeInstanceOf(EmailMessage::class)
        ->subject->toBe('Test Email')
        ->body->toBe('<p>This is a test email</p>')
        ->to->toBe(['test@example.com']);
});

test('it casts json fields correctly', function () {
    $email = createTestEmail([
        'to' => ['recipient1@example.com', 'recipient2@example.com'],
        'cc' => ['cc@example.com'],
        'bcc' => ['bcc@example.com'],
        'attachments' => [['filename' => 'test.pdf', 'path' => '/path/to/test.pdf']],
    ]);
    
    expect($email->to)->toBeArray()->toHaveCount(2);
    expect($email->cc)->toBeArray()->toHaveCount(1);
    expect($email->bcc)->toBeArray()->toHaveCount(1);
    expect($email->attachments)->toBeArray()->toHaveCount(1);
});

test('truncateIfNecessary does nothing when under limit', function () {
    Config::set('local-mail.truncate.enabled', true);
    Config::set('local-mail.truncate.max_records', 10);
    
    // Create 5 emails (under the limit)
    collect(range(1, 5))->each(fn() => createTestEmail());
    
    $deleted = EmailMessage::truncateIfNecessary();
    
    expect($deleted)->toBe(0);
    expect(EmailMessage::count())->toBe(5);
});

test('truncateIfNecessary deletes oldest emails when over limit', function () {
    Config::set('local-mail.truncate.enabled', true);
    Config::set('local-mail.truncate.max_records', 3);
    
    // Create 5 emails
    $emails = collect(range(1, 5))->map(function ($i) {
        return createTestEmail([
            'message_id' => 'test-' . $i,
            'created_at' => now()->subMinutes(5 - $i), // Older emails first
        ]);
    });
    
    $deleted = EmailMessage::truncateIfNecessary();
    
    expect($deleted)->toBe(2);
    expect(EmailMessage::count())->toBe(3);
    
    // Should keep the newest 3 emails
    $remaining = EmailMessage::orderBy('created_at', 'desc')->pluck('message_id');
    expect($remaining)->toContain('test-5', 'test-4', 'test-3');
});

test('truncateIfNecessary returns 0 when disabled', function () {
    Config::set('local-mail.truncate.enabled', false);
    
    collect(range(1, 5))->each(fn() => createTestEmail());
    
    $deleted = EmailMessage::truncateIfNecessary();
    
    expect($deleted)->toBe(0);
    expect(EmailMessage::count())->toBe(5);
});

test('cleanupOldEmails deletes emails older than configured days', function () {
    Config::set('local-mail.truncate.enabled', true);
    Config::set('local-mail.truncate.cleanup_days', 7);
    
    // Create emails at different times
    createTestEmail(['created_at' => now()->subDays(10)]); // Should be deleted
    createTestEmail(['created_at' => now()->subDays(5)]);  // Should be kept
    createTestEmail(['created_at' => now()]);              // Should be kept
    
    $deleted = EmailMessage::cleanupOldEmails();
    
    expect($deleted)->toBe(1);
    expect(EmailMessage::count())->toBe(2);
});

test('truncateAll deletes all emails', function () {
    collect(range(1, 5))->each(fn() => createTestEmail());
    
    $count = EmailMessage::truncateAll();
    
    expect($count)->toBe(5);
    expect(EmailMessage::count())->toBe(0);
});