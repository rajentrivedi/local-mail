<?php

namespace Rajentrivedi\LocalMail\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class EmailMessage extends Model
{
    /**
     * Get table name from config
     *
     * @return string
     */
    public function getTable()
    {
        return config('local-mail.table_name') ?? 'email_messages';
    }
    
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'message_id','subject', 'to', 'from', 'cc', 'bcc', 'body', 'headers', 'attachments', 'first_email',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'to' => 'json',
        'from' => 'json',
        'cc' => 'json',
        'bcc' => 'json',
        'attachments' => 'json',
    ];
    
    /**
     * Boot the model and add truncation logic if enabled
     */
    protected static function booted()
    {
        static::created(function ($emailMessage) {
            if (config('local-mail.truncate.on_new_email', false)) {
                self::truncateIfNecessary();
            }
            if (config('local-mail.truncate.on_new_email', false)) {
                self::cleanupOldEmails();
            }
        });
    }
    
    /**
     * Truncate emails if they exceed the configured limit
     *
     * @return int Number of records deleted
     */
    public static function truncateIfNecessary(): int
    {
        if (!config('local-mail.truncate.enabled', false)) {
            return 0;
        }
        
        $maxRecords = config('local-mail.truncate.max_records', 1000);
        $currentCount = self::count();
        
        if ($currentCount <= $maxRecords) {
            return 0;
        }
        
        // Calculate how many records to delete
        $recordsToDelete = $currentCount - $maxRecords;
        
        // Delete oldest records
        $deleted = self::orderBy('created_at', 'asc')
            ->limit($recordsToDelete)
            ->delete();
            
        Log::info("Local Mail: Deleted {$deleted} old email records to maintain limit of {$maxRecords}");
        
        return $deleted;
    }
    
    /**
     * Clean up emails older than configured days
     *
     * @return int Number of records deleted
     */
    public static function cleanupOldEmails(): int
    {
        if (!config('local-mail.truncate.enabled', false)) {
            return 0;
        }
        
        $cleanupDays = config('local-mail.truncate.cleanup_days', 30);
        $cutoffDate = now()->subDays($cleanupDays);
        
        $deleted = self::where('created_at', '<', $cutoffDate)->delete();
        
        if ($deleted > 0) {
            Log::info("Local Mail: Deleted {$deleted} email records older than {$cleanupDays} days");
        }
        
        return $deleted;
    }
    
    /**
     * Manual truncate method
     *
     * @return int Number of records deleted
     */
    public static function truncateAll(): int
    {
        $count = self::count();
        self::truncate();
        
        Log::info("Local Mail: Truncated all {$count} email records");
        
        return $count;
    }
    
    /**
     * Get formatted from address
     *
     * @return string
     */
    public function getFormattedFromAttribute()
    {
        if (is_string($this->from)) {
            $fromArray = json_decode($this->from, true);
        } else {
            $fromArray = $this->from;
        }
        
        if (is_array($fromArray) && !empty($fromArray)) {
            if (is_array($fromArray[0])) {
                return $fromArray[0][0] ?? (is_string($fromArray[0]) ? $fromArray[0] : '');
            }
            return $fromArray[0];
        }
        
        return '';
    }
    
    /**
     * Get formatted to addresses
     *
     * @return array
     */
    public function getFormattedToAttribute()
    {
        if (is_string($this->to)) {
            $toArray = json_decode($this->to, true);
        } else {
            $toArray = $this->to;
        }
        
        if (is_array($toArray) && !empty($toArray)) {
            return array_map(function($recipient) {
                if (is_array($recipient)) {
                    return $recipient[0] ?? (is_string($recipient) ? $recipient : '');
                }
                return $recipient;
            }, $toArray);
        }
        
        return [];
    }
    
    /**
     * Get formatted cc addresses
     *
     * @return array
     */
    public function getFormattedCcAttribute()
    {
        if (is_string($this->cc)) {
            $ccArray = json_decode($this->cc, true);
        } else {
            $ccArray = $this->cc;
        }
        
        if (is_array($ccArray) && !empty($ccArray)) {
            return array_map(function($recipient) {
                if (is_array($recipient)) {
                    return $recipient[0] ?? (is_string($recipient) ? $recipient : '');
                }
                return $recipient;
            }, $ccArray);
        }
        
        return [];
    }
    
    /**
     * Get formatted bcc addresses
     *
     * @return array
     */
    public function getFormattedBccAttribute()
    {
        if (is_string($this->bcc)) {
            $bccArray = json_decode($this->bcc, true);
        } else {
            $bccArray = $this->bcc;
        }
        
        if (is_array($bccArray) && !empty($bccArray)) {
            return array_map(function($recipient) {
                if (is_array($recipient)) {
                    return $recipient[0] ?? (is_string($recipient) ? $recipient : '');
                }
                return $recipient;
            }, $bccArray);
        }
        
        return [];
    }
}
