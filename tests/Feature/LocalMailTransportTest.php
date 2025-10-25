<?php

use Rajentrivedi\LocalMail\Driver\LocalMailTransport;
use Rajentrivedi\LocalMail\Models\EmailMessage;
use Illuminate\Support\Facades\Mail;
use App\Mail\TestMail;
use Symfony\Component\Mime\Email;

test('transport implements required interface', function () {
    $transport = new LocalMailTransport();
    
    expect($transport)->toBeInstanceOf(\Symfony\Component\Mailer\Transport\TransportInterface::class);
});

test('transport saves email to database', function () {
    $transport = new LocalMailTransport();
    
    $email = new Email();
    $email->subject('Test Subject')
          ->to('test@example.com')
          ->from('sender@example.com')
          ->text('This is the email body');
    
    $transport->send($email);
    
    $this->assertDatabaseHas('email_messages', [
        'subject' => 'Test Subject',
        'body' => 'This is the email body',
    ]);
});

test('transport handles html email', function () {
    $transport = new LocalMailTransport();
    
    $email = new Email();
    $email->subject('HTML Test')
          ->to('test@example.com')
          ->from('sender@example.com')
          ->html('<p><strong>HTML</strong> content</p>');
    
    $transport->send($email);
    
    $this->assertDatabaseHas('email_messages', [
        'subject' => 'HTML Test',
        'body' => '<p><strong>HTML</strong> content</p>',
    ]);
});

test('transport handles cc and bcc recipients', function () {
    $transport = new LocalMailTransport();
    
    $email = new Email();
    $email->subject('Recipients Test')
          ->to('to@example.com')
          ->cc('cc@example.com')
          ->bcc('bcc@example.com')
          ->from('sender@example.com')
          ->text('Test body');
    
    $transport->send($email);
    
    $this->assertDatabaseHas('email_messages', [
        'subject' => 'Recipients Test',
    ]);
    
    $savedEmail = EmailMessage::first();
    expect($savedEmail->to)->toContain('to@example.com');
    expect($savedEmail->cc)->toContain('cc@example.com');
    expect($savedEmail->bcc)->toContain('bcc@example.com');
});

test('transport handles multiple recipients', function () {
    $transport = new LocalMailTransport();
    
    $email = new Email();
    $email->subject('Multiple Recipients')
          ->to('to1@example.com', 'to2@example.com')
          ->from('sender@example.com')
          ->text('Test body');
    
    $transport->send($email);
    
    $savedEmail = EmailMessage::first();
    expect($savedEmail->to)->toHaveCount(2);
    expect($savedEmail->to)->toContain('to1@example.com', 'to2@example.com');
});