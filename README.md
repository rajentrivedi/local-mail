# email testing for local development in laravel

[![Latest Version on Packagist](https://img.shields.io/packagist/v/rajen-trivedi/local-mail.svg?style=flat-square)](https://packagist.org/packages/rajen-trivedi/local-mail)
[![GitHub Tests Action Status](https://img.shields.io/github/actions/workflow/status/rajen-trivedi/local-mail/run-tests.yml?branch=main&label=tests&style=flat-square)](https://github.com/rajen-trivedi/local-mail/actions?query=workflow%3Arun-tests+branch%3Amain)
[![GitHub Code Style Action Status](https://img.shields.io/github/actions/workflow/status/rajen-trivedi/local-mail/fix-php-code-style-issues.yml?branch=main&label=code%20style&style=flat-square)](https://github.com/rajen-trivedi/local-mail/actions?query=workflow%3A"Fix+PHP+code+style+issues"+branch%3Amain)
[![Total Downloads](https://img.shields.io/packagist/dt/rajen-trivedi/local-mail.svg?style=flat-square)](https://packagist.org/packages/rajen-trivedi/local-mail)

This is where your description should go. Limit it to a paragraph or two. Consider adding a small example.

## Support us

[<img src="https://github-ads.s3.eu-central-1.amazonaws.com/local-mail.jpg?t=1" width="419px" />](https://spatie.be/github-ad-click/local-mail)

We invest a lot of resources into creating [best in class open source packages](https://spatie.be/open-source). You can support us by [buying one of our paid products](https://spatie.be/open-source/support-us).

We highly appreciate you sending us a postcard from your hometown, mentioning which of our package(s) you are using. You'll find our address on [our contact page](https://spatie.be/about-us). We publish all received postcards on [our virtual postcard wall](https://spatie.be/open-source/postcards).

## Installation

You can install the package via composer:

```bash
composer require rajentrivedi/local-mail
```

After installation, you need to set up the local mail configuration. You have two options:

**Option 1: Use the installation command (recommended)**
```bash
php artisan local-mail:install
```

This command will automatically:
- Add the 'localmail' mailer to your `config/mail.php` file
- Set `MAIL_MAILER=localmail` in your `.env` file for local environment

**Option 2: Manual setup**
If you prefer to set up manually, you can publish and run the migrations with:

```bash
php artisan vendor:publish --tag="local-mail-migrations"
php artisan migrate
```

You can publish the config file with:

```bash
php artisan vendor:publish --tag="local-mail-config"
```

This is the contents of the published config file:

```php
return [
];
```

Optionally, you can publish the views using

```bash
php artisan vendor:publish --tag="local-mail-views"
```


## Usage

```php
$localMail = new Rajentrivedi\LocalMail();
echo $localMail->echoPhrase('Hello, Rajentrivedi!');
```

## Testing

```bash
composer test
```

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

## Contributing

Please see [CONTRIBUTING](CONTRIBUTING.md) for details.

## Security Vulnerabilities

Please review [our security policy](../../security/policy) on how to report security vulnerabilities.

## Credits

- [Rajen Trivedi](https://github.com/Rajen Trivedi)
- [All Contributors](../../contributors)

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
