<?php

namespace Rajentrivedi\LocalMail;

use Illuminate\Mail\MailManager;
use Rajentrivedi\LocalMail\Commands\InstallLocalMailCommand;
use Rajentrivedi\LocalMail\Commands\LocalMailCleanUpCommand;
use Spatie\LaravelPackageTools\Package;
use Rajentrivedi\LocalMail\Commands\LocalMailCommand;
use Rajentrivedi\LocalMail\Driver\LocalMailTransport;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class LocalMailServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        /*
         * This class is a Package Service Provider
         *
         * More info: https://github.com/spatie/laravel-package-tools
         */
        $package
            ->name('local-mail')
            ->hasConfigFile()
            ->hasViews('local-emails')
            ->hasRoutes('web')
            ->hasMigration('create_email_messages_table')
            ->hasCommands([
                LocalMailCommand::class,
                LocalMailCleanUpCommand::class,
                InstallLocalMailCommand::class
            ]);
    }

    public function packageBooted(): void
    {
        $this->app->make(MailManager::class)->extend('localmail', function ($app, array $config = []) {
            return new LocalMailTransport();
        });
    }
}
