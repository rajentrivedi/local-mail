<?php

namespace Rajentrivedi\LocalMail\Commands;

use Illuminate\Console\Command;

class LocalMailCommand extends Command
{
    public $signature = 'local-mail';

    public $description = 'My command';

    public function handle(): int
    {
        $this->comment('All done');

        return self::SUCCESS;
    }
}
