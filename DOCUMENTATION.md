# Local Mail - Laravel Email Testing Package

## Table of Contents
- [Introduction](#introduction)
- [Features](#features)
- [Installation](#installation)
- [Configuration](#configuration)
- [Usage](#usage)
- [Web Interface](#web-interface)
- [Commands](#commands)
- [Cleanup and Maintenance](#cleanup-and-maintenance)
- [Security](#security)
- [Troubleshooting](#troubleshooting)
- [FAQ](#faq)

## Introduction

Local Mail is a Laravel package that provides a local email testing solution for development environments. Instead of sending emails to actual recipients, this package captures all outgoing emails and stores them in your local database, allowing you to inspect, debug, and test email functionality without affecting real users.

This package serves as an alternative to temporary email services like YOPmail, providing a more integrated and controlled testing environment for your Laravel application's email functionality.

## Features

- **Email Capture**: Intercepts all outgoing emails in your Laravel application
- **Database Storage**: Stores email content, recipients, attachments, and metadata
- **Web Interface**: Provides a clean web interface to view captured emails
- **Attachment Support**: Handles and stores email attachments
- **Flexible Configuration**: Configurable cleanup and storage limits
- **Command Line Tools**: Artisan commands for maintenance and cleanup
- **JSON Data Storage**: Efficient storage of email data using JSON columns

## Installation

### Requirements
- Laravel 8.0 or higher
- PHP 8.0 or higher
- Database that supports JSON columns (MySQL 5.7+, PostgreSQL, SQLite)

### Step 1: Install the Package

```bash
composer require rajentrivedi/local-mail
```

### Step 2: Publish and Run Migrations

```bash
php artisan vendor:publish --tag="local-mail-migrations"
php artisan migrate
```

This will create the `email_messages` table to store captured emails.

### Step 3: Configure Email Transport

To use the Local Mail transport, update your `.env` file:

```env
MAIL_MAILER=localmail
```

Or in your `config/mail.php`:

```php
'mailers' => [
    // ... other mailers
    'localmail' => [
        'transport' => 'localmail',
    ],
],
```

### Step 4: Publish Configuration (Optional)

```bash
php artisan vendor:publish --tag="local-mail-config"
```

## Configuration

After publishing the configuration file, you can customize the following options in `config/local-mail.php`:

```php
return [
    // Name of the database table to store emails
    'table_name' => env('LOCAL_MAIL_TABLE_NAME', 'email_messages'),

    // Middleware to apply to the email viewing routes
    'route_middlewares' => [
        'web',
    ],

    // Route prefix for the web interface
    'route_prefix' => env('LOCAL_MAIL_ROUTE_PREFIX', 'emails'),
    
    // Truncation settings for automatic cleanup
    'truncate' => [
        'enabled' => env('LOCAL_MAIL_TRUNCATE_ENABLED', false),
        'max_records' => env('LOCAL_MAIL_MAX_RECORDS', 1000),
        'cleanup_days' => env('LOCAL_MAIL_CLEANUP_DAYS', 30),
        'on_new_email' => env('LOCAL_MAIL_TRUNCATE_ON_NEW_EMAIL', false),
    ],
];
```

### Environment Variables

Add these to your `.env` file to customize behavior:

```env
# Table name for storing emails
LOCAL_MAIL_TABLE_NAME=email_messages

# Route prefix for the web interface
LOCAL_MAIL_ROUTE_PREFIX=emails

# Enable automatic truncation
LOCAL_MAIL_TRUNCATE_ENABLED=true

# Maximum number of emails to keep
LOCAL_MAIL_MAX_RECORDS=1000

# Days after which emails are considered old
LOCAL_MAIL_CLEANUP_DAYS=30

# Whether to cleanup on each new email
LOCAL_MAIL_TRUNCATE_ON_NEW_EMAIL=false
```

## Usage

### Basic Usage

Once configured, all emails sent through Laravel's mail system will be captured automatically. No additional code changes are required in your application.

```php
// Your existing email code continues to work unchanged
Mail::to('test@example.com')->send(new WelcomeEmail($user));

// The email will be captured and stored in the database instead of being sent
```

### Viewing Captured Emails

The package provides a web interface to view captured emails. By default, you can access it at:

```
http://your-app.test/emails
```

The route prefix can be customized in the configuration file.

### Email Model Access

You can also access captured emails programmatically through the `EmailMessage` model:

```php
use Rajentrivedi\LocalMail\Models\EmailMessage;

// Get all captured emails
$emails = EmailMessage::all();

// Get emails for a specific recipient
$emails = EmailMessage::whereJsonContains('to', 'test@example.com')->get();

// Get emails with specific subject
$emails = EmailMessage::where('subject', 'like', '%Welcome%')->get();
```

## Web Interface

The package provides a user-friendly web interface to view captured emails:

### Main Dashboard
- Lists all captured emails
- Shows subject, recipients, and timestamps
- Provides quick access to individual emails

### Email Details
- Full email content (HTML/text)
- Recipients (To, CC, BCC)
- Subject line
- Attachments with download links
- Metadata and timestamps

### Search and Filter
- Search by recipient email address
- Filter by date ranges
- View emails by specific recipients

## Commands

The package includes several Artisan commands for maintenance:

### Cleanup Command

```bash
# Clean up all emails
php artisan local-mail:cleanup --type=all --force

# Clean up old emails (older than configured days)
php artisan local-mail:cleanup --type=old --force

# Enforce record limit
php artisan local-mail:cleanup --type=limit --force

# Interactive mode (without --force)
php artisan local-mail:cleanup --type=all
```

### Other Commands

The package also provides:
- `InstallLocalMailCommand` - For installation tasks
- `LocalMailCommand` - General package commands

## Cleanup and Maintenance

### Automatic Cleanup

You can configure automatic cleanup by setting the following environment variables:

```env
LOCAL_MAIL_TRUNCATE_ENABLED=true
LOCAL_MAIL_TRUNCATE_ON_NEW_EMAIL=true
LOCAL_MAIL_MAX_RECORDS=1000
LOCAL_MAIL_CLEANUP_DAYS=30
```

This will automatically remove old emails when new ones are captured, keeping your database size manageable.

### Manual Cleanup

Use the cleanup command for manual maintenance:

```bash
# Remove all emails
php artisan local-mail:cleanup --type=all --force

# Remove emails older than 30 days
php artisan local-mail:cleanup --type=old --force

# Remove excess emails beyond the limit
php artisan local-mail:cleanup --type=limit --force
```

### Scheduled Cleanup

You can set up automatic cleanup using Laravel's task scheduling:

```php
// In app/Console/Kernel.php
protected function schedule(Schedule $schedule)
{
    // Clean up old emails daily
    $schedule->command('local-mail:cleanup --type=old')->daily();
    
    // Enforce limits weekly
    $schedule->command('local-mail:cleanup --type=limit')->weekly();
}
```

## Security

### Access Control

By default, the email viewing interface is protected by the 'web' middleware. For additional security in production:

1. **Disable in Production**: Make sure the package is not installed in production environments
2. **Environment Check**: Add environment checks to routes
3. **Authentication**: Add additional authentication layers if needed

### Data Protection

- Email content is stored in your local database
- No external services are used
- All data remains within your control
- Attachments are stored locally in the public directory

### Environment Detection

Consider adding environment checks to prevent accidental installation in production:

```php
// In your AppServiceProvider
public function register()
{
    if ($this->app->environment('production')) {
        // Don't register the package in production
        return;
    }
    
    $this->app->register(\Rajentrivedi\LocalMail\LocalMailServiceProvider::class);
}
```

## Troubleshooting

### Emails Not Being Captured

1. Check that `MAIL_MAILER=localmail` is set in your `.env` file
2. Verify that the package is properly installed
3. Ensure the database migrations have been run
4. Check that the LocalMail transport is properly registered

### Web Interface Not Accessible

1. Verify the route prefix in your configuration
2. Check that the 'web' middleware is available
3. Ensure you're accessing the correct URL
4. Clear route cache: `php artisan route:clear`

### Database Issues

1. Make sure your database supports JSON columns
2. Verify that migrations have been run successfully
3. Check database permissions

### Attachments Not Working

1. Verify that the `public/local-emails` directory is writable
2. Check that file permissions are correct
3. Ensure the web server can serve files from the public directory

## FAQ

### Q: Can I use this in production?
A: No, this package is designed specifically for local development and testing. It should not be used in production environments.

### Q: How are attachments handled?
A: Attachments are saved to the `public/local-emails` directory and can be downloaded through the web interface.

### Q: Can I customize the database table name?
A: Yes, you can customize the table name using the `LOCAL_MAIL_TABLE_NAME` environment variable or the `table_name` configuration option.

### Q: Is there a limit to how many emails can be stored?
A: By default, there's no hard limit, but you can configure automatic cleanup to maintain a maximum number of records.

### Q: Can I search through captured emails?
A: Yes, the web interface provides search functionality, and you can also query the EmailMessage model directly.

### Q: How do I access emails programmatically?
A: Use the `Rajentrivedi\LocalMail\Models\EmailMessage` model to query captured emails directly.

### Q: What happens to the original emails?
A: Original emails are not sent when using the localmail transport. They are captured and stored instead.

### Q: Can I export emails?
A: The package doesn't include export functionality, but you can access the EmailMessage model to build custom export features.

## Support

For support, please check the GitHub repository or create an issue if you encounter problems. Make sure to include:
- Laravel version
- Package version
- Steps to reproduce the issue
- Error messages or logs

## Contributing

Contributions are welcome! Please see the CONTRIBUTING.md file for details on how to contribute to this package.

## License

This package is open-sourced software licensed under the MIT license.