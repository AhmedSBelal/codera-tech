<?php

namespace App\Console\Commands;

use App\Models\CustomEmail;
use Illuminate\Console\Command;
use App\Jobs\SendCustomEmailJob;
use Illuminate\Support\Facades\Log;

class ProcessScheduledEmails extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'emails:process-scheduled';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Process scheduled emails that are ready to be sent';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Processing scheduled emails...');

        // Get emails ready to be sent
        $scheduledEmails = CustomEmail::readyToSend()->get();

        if ($scheduledEmails->isEmpty()) {
            $this->info('No scheduled emails ready to be sent.');
            return;
        }

        $processedCount = 0;

        foreach ($scheduledEmails as $email) {
            try {
                // Dispatch the job immediately
                dispatch(new SendCustomEmailJob($email));
                $processedCount++;
                
                $this->line("Queued email ID: {$email->id} - {$email->subject}");
                
            } catch (\Exception $e) {
                $this->error("Failed to queue email ID: {$email->id} - " . $e->getMessage());
                
                // Mark as failed
                $email->markAsFailed($e->getMessage());
                
                Log::error('Failed to process scheduled email', [
                    'email_id' => $email->id,
                    'error' => $e->getMessage()
                ]);
            }
        }

        $this->info("Successfully processed {$processedCount} scheduled emails.");
    }
}
