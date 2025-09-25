<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CustomEmail extends Model
{
    use HasFactory;

    protected $fillable = [
        'sender_id',
        'subject',
        'body',
        'priority',
        'recipient_type',
        'recipient_count',
        'attachments',
        'scheduled_at',
        'sent_at',
        'status',
        'send_copy_to_sender',
        'error_message',
    ];

    protected $casts = [
        'attachments' => 'array',
        'scheduled_at' => 'datetime',
        'sent_at' => 'datetime',
        'send_copy_to_sender' => 'boolean',
    ];

    /**
     * Get the sender of the email
     */
    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    /**
     * Get the recipients of the email
     */
    public function recipients(): HasMany
    {
        return $this->hasMany(CustomEmailRecipient::class);
    }

    /**
     * Scope for scheduled emails
     */
    public function scopeScheduled($query)
    {
        return $query->where('status', 'scheduled');
    }

    /**
     * Scope for sent emails
     */
    public function scopeSent($query)
    {
        return $query->where('status', 'sent');
    }

    /**
     * Scope for failed emails
     */
    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }

    /**
     * Get emails ready to be sent
     */
    public function scopeReadyToSend($query)
    {
        return $query->where('status', 'scheduled')
                    ->where('scheduled_at', '<=', now());
    }

    /**
     * Mark email as sent
     */
    public function markAsSent()
    {
        $this->update([
            'status' => 'sent',
            'sent_at' => now(),
        ]);
    }

    /**
     * Mark email as failed
     */
    public function markAsFailed($errorMessage = null)
    {
        $this->update([
            'status' => 'failed',
            'error_message' => $errorMessage,
        ]);
    }

    /**
     * Mark email as sending
     */
    public function markAsSending()
    {
        $this->update(['status' => 'sending']);
    }

    /**
     * Get attachment files
     */
    public function getAttachmentFilesAttribute()
    {
        $attachments = $this->attachments;

        // Handle null or empty cases
        if (empty($attachments)) {
            return [];
        }

        // If it's a string, decode it first
        if (is_string($attachments)) {
            $attachments = json_decode($attachments, true);
            
            // If decoding failed, return empty array
            if (!is_array($attachments)) {
                return [];
            }
        }

        // Ensure we have an array
        if (!is_array($attachments)) {
            return [];
        }

        return collect($attachments)->map(function ($attachment) {
            // Ensure each attachment is an array
            if (!is_array($attachment)) {
                return null; // Skip invalid entries
            }

            return [
                'path' => storage_path('app/private/' . ($attachment['path'] ?? '')),
                'name' => $attachment['name'] ?? null,
                'mime' => $attachment['mime'] ?? null,
            ];
        })->filter()->toArray(); // filter() removes null entries
    }
}
