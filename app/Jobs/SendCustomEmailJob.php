<?php

namespace App\Jobs;

use App\Models\CustomEmail;
use App\Mail\CustomEmailMailable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class SendCustomEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;
    public $timeout = 300; // 5 minutes

    /**
     * Create a new job instance.
     */
    public function __construct(public CustomEmail $customEmail)
    {
        // Constructor property promotion
    }

    /**
     * Execute the job.
     */
    public function handle()
    {
        try {
            // FIRST: Check if email was cancelled before processing
            $this->customEmail->refresh(); // Reload from database
            
            if ($this->customEmail->status === 'cancelled') {
                return; // Exit without sending
            }

            // Mark as sending
            $this->customEmail->markAsSending();

            $successCount = 0;
            $failureCount = 0;

            // Send to each recipient
            foreach ($this->customEmail->recipients as $recipient) {
                try {
                    // Create and send mailable (attachments handled in mailable class)
                    $mailable = new CustomEmailMailable($this->customEmail, $recipient);
                    
                    // Set priority if specified
                    if ($this->customEmail->priority === 'high') {
                        $mailable->priority(1);
                    } elseif ($this->customEmail->priority === 'low') {
                        $mailable->priority(5);
                    }

                    Mail::to($recipient->email, $recipient->name)->send($mailable);
                    
                    // Mark recipient as sent
                    $recipient->markAsSent();
                    $successCount++;

                } catch (\Exception $e) {
                    // Mark recipient as failed
                    $recipient->markAsFailed($e->getMessage());
                    $failureCount++;
                    
                    Log::error('Failed to send email to recipient: ' . $recipient->email, [
                        'email_id' => $this->customEmail->id,
                        'recipient_id' => $recipient->id,
                        'error' => $e->getMessage()
                    ]);
                }
            }

            // Send copy to sender if requested
            if ($this->customEmail->send_copy_to_sender) {
                try {
                    $senderMailable = new CustomEmailMailable($this->customEmail, null, true);
                    Mail::to($this->customEmail->sender->email, $this->customEmail->sender->name)
                        ->send($senderMailable);
                } catch (\Exception $e) {
                    Log::error('Failed to send copy to sender', [
                        'email_id' => $this->customEmail->id,
                        'sender_id' => $this->customEmail->sender_id,
                        'error' => $e->getMessage()
                    ]);
                }
            }

            // Update email status based on results
            if ($successCount > 0 && $failureCount === 0) {
                $this->customEmail->markAsSent();
            } elseif ($successCount === 0) {
                $this->customEmail->markAsFailed('All recipients failed');
            } else {
                // Partial success
                $this->customEmail->markAsSent();
            }

            Log::info('Custom email job completed', [
                'email_id' => $this->customEmail->id,
                'success_count' => $successCount,
                'failure_count' => $failureCount
            ]);

        } catch (\Exception $e) {
            $this->customEmail->markAsFailed($e->getMessage());
            
            Log::error('Custom email job failed completely', [
                'email_id' => $this->customEmail->id,
                'error' => $e->getMessage()
            ]);
            
            throw $e;
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception)
    {
        $this->customEmail->markAsFailed($exception->getMessage());
        
        Log::error('Custom email job failed after all retries', [
            'email_id' => $this->customEmail->id,
            'error' => $exception->getMessage()
        ]);
    }
}