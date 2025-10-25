<?php

namespace Rajentrivedi\LocalMail\Commands;

use Illuminate\Support\Str;
use function Pest\Laravel\json;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use function Laravel\Prompts\confirm;
use function Laravel\Prompts\info;

class InstallLocalMailCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'local-mail:install';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $env = app()->environment();
        $userPermission = false;
        if($env !== 'local') {
            $userPermission = confirm("You are not in local environment. Do you want to continue?");
            if(!$userPermission) {
                $this->info('Installation cancelled.');
                return 0;
            }
        }
        $this->addConfigToMail();
        $this->addLocalMailEnv();
        info("✅ Installation successfully completed !");
        return 0;
    }

    protected function addConfigToMail()
    {
        $file = File::get(config_path('mail.php'));
        if (Str::contains($file, "'localmail'")) {
            info("⚠️  'localmail' mailer already exists in config/mail.php");
            return 0;
        } else {
            $pattern = "/('mailers'\s*=>\s*\[)/";

                $insert = <<<PHP

                    'localmail' => [
                        'transport' => 'localmail',
                    ],
            PHP;
                $file = preg_replace($pattern, '$1' . $insert, $file);
                File::put(config_path('mail.php'), $file);
                info("✅ 'localmail' mailer added to config/mail.php");
                return 0;
        }
    }

    protected function addLocalMailEnv()
    {
        $envPath = base_path('.env');

        if (!File::exists($envPath)) {
            $this->error('.env file not found!');
            return;
        }

        $envContent = File::get($envPath);
        $key = 'MAIL_MAILER';
        $value = 'localmail';

        $pattern = "/^{$key}=.*/m";

        if (preg_match($pattern, $envContent)) {
            // Replace existing key
            $envContent = preg_replace($pattern, "{$key}={$value}", $envContent);
        } else {
            // Add new key
            $envContent .= "\n{$key}={$value}";
        }

        File::put($envPath, trim($envContent) . "\n");

        info("✅ Added/Updated {$key}={$value} in .env for local environment");
    }
}
