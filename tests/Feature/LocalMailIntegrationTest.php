<?php

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Config;
use App\Mail\TestMail;
use Rajentrivedi\LocalMail\Models\EmailMessage;

test('mail is captured when using localmail driver', function () {
    // Configure to use localmail driver
    Config::set('mail.default', 'localmail');
    
    // Send a test email
    Mail::to('test@example.com')->send(new TestMail(['subject' => 'Integration Test']));
    
    // Check that email was captured
    $this->assertDatabaseHas('email_messages', [
        'subject' => 'Integration Test',
    ]);
    
    $email = EmailMessage::first();
    expect($email->to)->toContain('test@example.com');
});

test('mail with attachments is captured correctly', function () {
    Config::set('mail.default', 'localmail');
    
    // Ensure test files exist
    $this->assertTrue(file_exists(public_path('test.pdf')));
    $this->assertTrue(file_exists(public_path('test.jpg')));
    
    Mail::to('test@example.com')->send(new TestMail());
    
    $email = EmailMessage::first();
    expect($email->attachments)->toBeArray();
    expect($email->attachments)->toHaveCount(2);
    
    $attachmentNames = collect($email->attachments)->pluck('filename');
    expect($attachmentNames)->toContain('sample.pdf', 'sample.jpg');
});

test('automatic truncation works when enabled', function () {
    Config::set('mail.default', 'localmail');
    Config::set('local-mail.truncate.enabled', true);
    Config::set('local-mail.truncate.max_records', 2);
    Config::set('local-mail.truncate.on_new_email', true);
    
    // Send 3 emails
    collect(range(1, 3))->each(function ($i) {
        Mail::to("test{$i}@example.com")->send(new TestMail(['subject' => "Email {$i}"]));
    });
    
    // Should only have 2 emails due to truncation
    expect(EmailMessage::count())->toBe(2);
});