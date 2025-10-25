<?php

use Rajentrivedi\LocalMail\Controllers\EmailMessageController;
use Rajentrivedi\LocalMail\Models\EmailMessage;

test('index page loads correctly', function () {
    $response = $this->get('/emails');
    
    $response->assertStatus(200);
    $response->assertViewIs('local-emails::index');
});

test('showByEmail displays emails for specific recipient', function () {
    // Create test emails
    createTestEmail(['to' => ['user@example.com'], 'subject' => 'Email 1']);
    createTestEmail(['to' => ['user@example.com'], 'subject' => 'Email 2']);
    createTestEmail(['to' => ['other@example.com'], 'subject' => 'Email 3']);
    
    $response = $this->get('/emails-view?email=user@example.com');
    
    $response->assertStatus(200);
    $response->assertViewIs('local-emails::main');
    $response->assertViewHas('emails');
    $response->assertViewHas('email', 'user@example.com');
    
    $emails = $response->viewData('emails');
    expect($emails)->toHaveCount(2);
    expect($emails->pluck('subject'))->toContain('Email 1', 'Email 2');
});

test('show displays individual email', function () {
    $email = createTestEmail(['subject' => 'Test Email Subject']);
    
    $response = $this->get("/emails/{$email->id}");
    
    $response->assertStatus(200);
    $response->assertViewIs('local-emails::show');
    $response->assertViewHas('emailMessage', function ($viewEmail) use ($email) {
        return $viewEmail->id === $email->id;
    });
});

test('show returns 404 for non-existent email', function () {
    $response = $this->get('/emails/999');
    
    $response->assertStatus(404);
});

test('downloadAttachment returns 404 for invalid path', function () {
    $response = $this->get('/download-attachment/invalid/path.txt');
    
    $response->assertStatus(404);
});

test('downloadAttachment handles directory traversal', function () {
    $response = $this->get('/download-attachment/../../../etc/passwd');
    
    $response->assertStatus(404);
});