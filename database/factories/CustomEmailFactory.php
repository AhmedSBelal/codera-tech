<?php

namespace Database\Factories;

use App\Models\User;
use App\Enums\EmailStatus;
use App\Models\CustomEmail;
use App\Enums\EmailPriority;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\CustomEmail>
 */
class CustomEmailFactory extends Factory
{

    protected $model = CustomEmail::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $recipientTypes = ['single', 'multiple', 'all'];
        $recipientType = $this->faker->randomElement($recipientTypes);
        
        // Set recipient count based on type
        $recipientCount = match($recipientType) {
            'single' => 1,
            'multiple' => $this->faker->numberBetween(2, 10),
            'all' => $this->faker->numberBetween(20, 100),
        };

        return [
            'sender_id' => User::factory(),
            'subject' => $this->faker->sentence(6),
            'body' => $this->faker->paragraphs(3, true),
            'priority' => $this->faker->randomElement(EmailPriority::getValues()),
            'recipient_type' => $recipientType,
            'recipient_count' => $recipientCount,
            'attachments' => $this->faker->optional(0.3)->passthrough($this->generateAttachments()),
            'scheduled_at' => $this->faker->optional(0.2)->dateTimeBetween('now', '+1 month'),
            'sent_at' => $this->faker->optional(0.6)->dateTimeBetween('-1 month', 'now'),
            'status' => $this->faker->randomElement(EmailStatus::getValues()),
            'send_copy_to_sender' => $this->faker->boolean(30), // 30% chance
            'error_message' => $this->faker->optional(0.1)->sentence(),
        ];
    }

    /**
     * Generate fake attachments
     */
    private function generateAttachments(): array
    {
        $attachmentCount = $this->faker->numberBetween(1, 3);
        $attachments = [];

        for ($i = 0; $i < $attachmentCount; $i++) {
            $extensions = ['pdf', 'doc', 'docx', 'txt', 'jpg', 'png'];
            $extension = $this->faker->randomElement($extensions);
            $filename = $this->faker->word() . '.' . $extension;
            
            $mimeTypes = [
                'pdf' => 'application/pdf',
                'doc' => 'application/msword',
                'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'txt' => 'text/plain',
                'jpg' => 'image/jpeg',
                'png' => 'image/png',
            ];

            $attachments[] = [
                'path' => 'emails/attachments/' . $this->faker->uuid() . '/' . $filename,
                'name' => $filename,
                'mime' => $mimeTypes[$extension],
                'size' => $this->faker->numberBetween(1024, 5242880), // 1KB to 5MB
            ];
        }

        return $attachments;
    }

    /**
     * State for pending emails
     */
    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => EmailStatus::Pending->value,
            'sent_at' => null,
            'scheduled_at' => null,
        ]);
    }

    /**
     * State for scheduled emails
     */
    public function scheduled(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => EmailStatus::Scheduled->value,
            'scheduled_at' => $this->faker->dateTimeBetween('now', '+1 week'),
            'sent_at' => null,
        ]);
    }

    /**
     * State for sent emails
     */
    public function sent(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => EmailStatus::Sent->value,
            'sent_at' => $this->faker->dateTimeBetween('-1 month', 'now'),
            'scheduled_at' => null,
        ]);
    }

    /**
     * State for failed emails
     */
    public function failed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => EmailStatus::Failed->value,
            'error_message' => $this->faker->sentence(),
            'sent_at' => null,
        ]);
    }

    /**
     * State for high priority emails
     */
    public function highPriority(): static
    {
        return $this->state(fn (array $attributes) => [
            'priority' => EmailPriority::High->value,
        ]);
    }

    /**
     * State for emails with attachments
     */
    public function withAttachments(): static
    {
        return $this->state(fn (array $attributes) => [
            'attachments' => $this->generateAttachments(),
        ]);
    }

    /**
     * State for emails without attachments
     */
    public function withoutAttachments(): static
    {
        return $this->state(fn (array $attributes) => [
            'attachments' => null,
        ]);
    }
    
}
