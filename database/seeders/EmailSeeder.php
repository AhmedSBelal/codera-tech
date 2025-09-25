<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\CustomEmail;
use App\Models\EmailTemplate;
use Illuminate\Database\Seeder;
use App\Models\CustomEmailRecipient;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class EmailSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Seeding Email Templates...');
        $this->seedEmailTemplates();

        $this->command->info('Seeding Custom Emails...');
        $this->seedCustomEmails();

        $this->command->info('Email seeding completed!');
    }

    private function seedEmailTemplates(): void
    {
        // Create some default email templates
        $templates = [
            [
                'name' => 'Welcome Email',
                'subject' => 'Welcome to {{app_name}}!',
                'body' => "Dear {{name}},\n\nWelcome to our platform! We're excited to have you join our community.\n\nHere's what you can do next:\n• Complete your profile\n• Explore our features\n• Contact support if you need help\n\nBest regards,\nThe {{app_name}} Team",
                'is_active' => true,
            ],
            [
                'name' => 'System Notification',
                'subject' => 'Important System Update',
                'body' => "Hello {{name}},\n\nWe wanted to inform you about an important system update that will improve your experience.\n\n{{update_details}}\n\nIf you have any questions, please contact our support team.\n\nBest regards,\nSupport Team",
                'is_active' => true,
            ],
            [
                'name' => 'Monthly Newsletter',
                'subject' => '{{app_name}} Newsletter - {{month}} Edition',
                'body' => "Hello {{name}},\n\nHere's what's new this month:\n\n{{newsletter_content}}\n\n• New features and improvements\n• Community highlights\n• Upcoming events\n\nStay tuned for more updates!\n\nBest regards,\nThe {{app_name}} Team",
                'is_active' => true,
            ],
            [
                'name' => 'Account Reminder',
                'subject' => 'Friendly Reminder - {{subject}}',
                'body' => "Hi {{name}},\n\nThis is a friendly reminder about {{reminder_content}}.\n\nPlease take action at your earliest convenience to ensure uninterrupted service.\n\nIf you have any questions, we're here to help!\n\nThanks,\nThe Support Team",
                'is_active' => true,
            ],
            [
                'name' => 'Event Invitation',
                'subject' => 'You\'re Invited: {{event_name}}',
                'body' => "Dear {{name}},\n\nYou're cordially invited to attend {{event_name}}.\n\nEvent Details:\n• Date: {{event_date}}\n• Time: {{event_time}}\n• Location: {{event_location}}\n\nWe hope to see you there!\n\nBest regards,\nEvent Team",
                'is_active' => true,
            ],
            [
                'name' => 'Password Reset',
                'subject' => 'Reset Your Password',
                'body' => "Hello {{name}},\n\nWe received a request to reset your password. If you made this request, please click the link below:\n\n{{reset_link}}\n\nThis link will expire in 24 hours for security reasons.\n\nIf you didn't request this password reset, please ignore this email.\n\nBest regards,\nSecurity Team",
                'is_active' => true,
            ],
        ];

        // Get random users for created_by and updated_by
        $users = User::inRandomOrder()->limit(3)->get();
        if ($users->isEmpty()) {
            $users = User::factory(3)->create();
        }

        foreach ($templates as $template) {
            $user = $users->random();
            EmailTemplate::factory()->create(array_merge($template, [
                'created_by' => $user->id,
                'updated_by' => $user->id,
            ]));
        }

        // Create additional random templates
        EmailTemplate::factory(10)->create();
        
        // Create some inactive templates
        EmailTemplate::factory(5)->inactive()->create();
    }

    private function seedCustomEmails(): void
    {
        // Get or create users
        $users = User::limit(10)->get();
        if ($users->count() < 5) {
            User::factory(10)->create();
            $users = User::limit(10)->get();
        }

        // Create various types of emails
        
        // 1. Recently sent emails
        $sentEmails = CustomEmail::factory(15)
            ->sent()
            ->create([
                'sender_id' => $users->random()->id,
            ]);

        // 2. Scheduled emails
        $scheduledEmails = CustomEmail::factory(5)
            ->scheduled()
            ->create([
                'sender_id' => $users->random()->id,
            ]);

        // 3. Failed emails
        $failedEmails = CustomEmail::factory(3)
            ->failed()
            ->create([
                'sender_id' => $users->random()->id,
            ]);

        // 4. Pending emails
        $pendingEmails = CustomEmail::factory(7)
            ->pending()
            ->create([
                'sender_id' => $users->random()->id,
            ]);

        // 5. High priority emails
        CustomEmail::factory(5)
            ->highPriority()
            ->withAttachments()
            ->create([
                'sender_id' => $users->random()->id,
            ]);

        // Create recipients for all emails
        $allEmails = CustomEmail::all();
        
        foreach ($allEmails as $email) {
            // Determine number of recipients based on recipient_type
            $recipientCount = match($email->recipient_type) {
                'single' => 1,
                'multiple' => rand(2, 8),
                'all' => rand(10, 20),
            };

            // Create recipients
            for ($i = 0; $i < $recipientCount; $i++) {
                $recipient = CustomEmailRecipient::factory()->create([
                    'custom_email_id' => $email->id,
                ]);

                // Adjust recipient status based on email status
                if ($email->status === 'sent') {
                    $recipient->update([
                        'status' => rand(1, 10) > 8 ? 'failed' : 'sent', // 20% failure rate
                        'sent_at' => $email->sent_at,
                    ]);
                } elseif ($email->status === 'failed') {
                    $recipient->update([
                        'status' => 'failed',
                        'error_message' => 'Email delivery failed',
                    ]);
                }
            }

            // Update email recipient_count
            $email->update([
                'recipient_count' => $email->recipients()->count(),
            ]);
        }
    }

}
