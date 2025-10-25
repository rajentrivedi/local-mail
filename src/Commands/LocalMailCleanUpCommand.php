<?php

namespace Rajentrivedi\LocalMail\Commands;

use Illuminate\Console\Command;
use Rajentrivedi\LocalMail\Models\EmailMessage;

class LocalMailCleanUpCommand extends Command
{
    public $signature = 'local-mail:cleanup {--type=all : Type of cleanup (all, old, limit) } {--force : Force deletion without confirmation}';

    public $description = 'Clean up local email messages from the database';

    public function handle(): int
    {
        $type = $this->option('type');
        $force = $this->option('force');

        switch ($type) {
            case 'all':
                return $this->truncateAll($force);
            case 'old':
                return $this->cleanupOld($force);
            case 'limit':
                return $this->enforceLimit($force);
            default:
                $this->error('Invalid cleanup type. Use: all, old, or limit');
                return self::FAILURE;
        }
    }
    
    private function truncateAll(bool $force): int
    {
        if (!$force && !$this->confirm('This will delete ALL email messages. Continue?')) {
            $this->info('Operation cancelled.');
            return self::SUCCESS;
        }
        
        $count = EmailMessage::truncateAll();
        $this->info("Deleted {$count} email messages.");
        
        return self::SUCCESS;
    }
    
    private function cleanupOld(bool $force): int
    {
        $days = config('local-mail.truncate.cleanup_days', 30);
        
        if (!$force) {
            $this->info("This will delete email messages older than {$days} days.");
            if (!$this->confirm('Continue?')) {
                $this->info('Operation cancelled.');
                return self::SUCCESS;
            }
        }
        
        $count = EmailMessage::cleanupOldEmails();
        $this->info("Deleted {$count} old email messages.");
        
        return self::SUCCESS;
    }
    
    private function enforceLimit(bool $force): int
    {
        $maxRecords = config('local-mail.truncate.max_records', 1000);
        $currentCount = EmailMessage::count();
        
        if ($currentCount <= $maxRecords) {
            $this->info("Current email count ({$currentCount}) is within the limit ({$maxRecords}).");
            return self::SUCCESS;
        }
        
        $toDelete = $currentCount - $maxRecords;
        
        if (!$force) {
            $this->info("This will delete {$toDelete} oldest email messages to maintain the limit of {$maxRecords}.");
            if (!$this->confirm('Continue?')) {
                $this->info('Operation cancelled.');
                return self::SUCCESS;
            }
        }
        
        $count = EmailMessage::truncateIfNecessary();
        $this->info("Deleted {$count} email messages to enforce the limit.");
        
        return self::SUCCESS;
    }
}
