<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Config;
use Rajentrivedi\LocalMail\Models\EmailMessage;

test('cleanup command with type all deletes all emails', function () {
    // Create test emails
    collect(range(1, 5))->each(fn() => createTestEmail());
    
    $this->artisan('local-mail:cleanup', ['--type' => 'all', '--force' => true])
         ->assertExitCode(0);
    
    expect(EmailMessage::count())->toBe(0);
});

test('cleanup command with type old deletes old emails', function () {
    Config::set('local-mail.truncate.enabled', true);
    Config::set('local-mail.truncate.cleanup_days', 7);
    
    // Create emails at different times
    createTestEmail(['created_at' => now()->subDays(10)]);
    createTestEmail(['created_at' => now()->subDays(5)]);
    createTestEmail(['created_at' => now()]);
    
    $this->artisan('local-mail:cleanup', ['--type' => 'old', '--force' => true])
         ->assertExitCode(0);
    
    expect(EmailMessage::count())->toBe(2);
});

test('cleanup command with type limit enforces record limit', function () {
    Config::set('local-mail.truncate.enabled', true);
    Config::set('local-mail.truncate.max_records', 3);
    
    // Create 5 emails
    collect(range(1, 5))->each(fn() => createTestEmail());
    
    $this->artisan('local-mail:cleanup', ['--type' => 'limit', '--force' => true])
         ->assertExitCode(0);
    
    expect(EmailMessage::count())->toBe(3);
});

test('cleanup command prompts for confirmation without force flag', function () {
    createTestEmail();
    
    $this->artisan('local-mail:cleanup', ['--type' => 'all'])
         ->expectsConfirmation('This will delete ALL email messages. Continue?', false)
         ->assertExitCode(0);
    
    expect(EmailMessage::count())->toBe(1);
});

test('cleanup command handles invalid type', function () {
    $this->artisan('local-mail:cleanup', ['--type' => 'invalid'])
         ->assertExitCode(1);
});