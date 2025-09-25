<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\EmailTemplate;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\EmailTemplate>
 */
class EmailTemplateFactory extends Factory
{

    protected $model = EmailTemplate::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $templateTypes = [
            'welcome' => [
                'name' => 'Welcome Email',
                'subject' => 'Welcome to {{app_name}}!',
                'body' => 'Dear {{name}},\n\nWelcome to our platform! We\'re excited to have you on board.\n\nBest regards,\nThe Team'
            ],
            'notification' => [
                'name' => 'System Notification',
                'subject' => 'Important Update - {{subject}}',
                'body' => 'Hello {{name}},\n\nWe wanted to inform you about an important update to our system.\n\n{{content}}\n\nThank you for your attention.\n\nBest regards,\nSupport Team'
            ],
            'newsletter' => [
                'name' => 'Monthly Newsletter',
                'subject' => '{{app_name}} Newsletter - {{month}} {{year}}',
                'body' => 'Hello {{name}},\n\nHere\'s what\'s new this month:\n\n{{newsletter_content}}\n\nStay tuned for more updates!\n\nBest regards,\nThe {{app_name}} Team'
            ],
            'reminder' => [
                'name' => 'Friendly Reminder',
                'subject' => 'Reminder: {{reminder_subject}}',
                'body' => 'Hi {{name}},\n\nThis is a friendly reminder about {{reminder_content}}.\n\nPlease take action at your earliest convenience.\n\nThanks!\nThe Team'
            ],
        ];

        $type = $this->faker->randomElement($templateTypes);

        return [
            'name' => $type['name'] . ' - ' . $this->faker->word(),
            'subject' => $type['subject'],
            'body' => $type['body'],
            'is_active' => $this->faker->boolean(85), // 85% chance of being active
            'created_by' => User::factory(),
            'updated_by' => User::factory(),
        ];
    }

    /**
     * State for active templates
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => true,
        ]);
    }

    /**
     * State for inactive templates
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }

    /**
     * State for welcome email template
     */
    public function welcome(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => 'Welcome Email Template',
            'subject' => 'Welcome to {{app_name}}!',
            'body' => 'Dear {{name}},\n\nWelcome to our platform! We\'re excited to have you join our community.\n\nHere\'s what you can do next:\n- Complete your profile\n- Explore our features\n- Contact support if you need help\n\nBest regards,\nThe {{app_name}} Team',
        ]);
    }

    /**
     * State for notification template
     */
    public function notification(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => 'System Notification Template',
            'subject' => 'Important Update - {{title}}',
            'body' => 'Hello {{name}},\n\nWe have an important update to share with you:\n\n{{content}}\n\nIf you have any questions, please don\'t hesitate to contact our support team.\n\nBest regards,\nSupport Team',
        ]);
    }
}
