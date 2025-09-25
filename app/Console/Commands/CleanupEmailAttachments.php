<?php

namespace App\Console\Commands;

use App\Models\CustomEmail;
use Illuminate\Console\Command;

class CleanupEmailAttachments extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'email:cleanup-attachments';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clean up corrupted attachment data in custom emails';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $emails = CustomEmail::whereNotNull('attachments')->get();
        $fixed = 0;

        foreach ($emails as $email) {
            $attachments = $email->getRawOriginal('attachments');
            
            // If it's a string, try to decode it
            if (is_string($attachments)) {
                $decoded = json_decode($attachments, true);
                
                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                    // It's valid JSON, update with proper array
                    $email->update(['attachments' => $decoded]);
                    $fixed++;
                    $this->info("Fixed email ID: {$email->id}");
                } else {
                    // Invalid JSON, set to empty array
                    $email->update(['attachments' => []]);
                    $fixed++;
                    $this->warn("Reset corrupted attachments for email ID: {$email->id}");
                }
            }
        }

        $this->info("Fixed {$fixed} email records.");
    }
}
