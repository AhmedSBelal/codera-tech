<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\CustomEmail;
use App\Enums\EmailRecipientsStatus;
use App\Models\CustomEmailRecipient;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\CustomEmailRecipient>
 */
class CustomEmailRecipientFactory extends Factory
{

    protected $model = CustomEmailRecipient::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $isRegisteredUser = $this->faker->boolean(70); // 70% chance it's a registered user
        
        if ($isRegisteredUser) {
            $user = User::factory()->create();
            return [
                'custom_email_id' => CustomEmail::factory(),
                'user_id' => $user->id,
                'email' => $user->email,
                'name' => $user->name,
                'status' => $this->faker->randomElement(EmailRecipientsStatus::getValues()),
                'sent_at' => $this->faker->optional(0.6)->dateTimeBetween('-1 month', 'now'),
                'error_message' => $this->faker->optional(0.1)->sentence(),
            ];
        }

        // External recipient
        return [
            'custom_email_id' => CustomEmail::factory(),
            'user_id' => null,
            'email' => $this->faker->unique()->safeEmail(),
            'name' => $this->faker->name(),
            'status' => $this->faker->randomElement(EmailRecipientsStatus::getValues()),
            'sent_at' => $this->faker->optional(0.6)->dateTimeBetween('-1 month', 'now'),
            'error_message' => $this->faker->optional(0.1)->sentence(),
        ];
    }

    /**
     * State for registered users
     */
    public function registeredUser(): static
    {
        return $this->state(function (array $attributes) {
            $user = User::factory()->create();
            return [
                'user_id' => $user->id,
                'email' => $user->email,
                'name' => $user->name,
            ];
        });
    }

    /**
     * State for external recipients
     */
    public function external(): static
    {
        return $this->state(fn (array $attributes) => [
            'user_id' => null,
            'email' => $this->faker->unique()->safeEmail(),
            'name' => $this->faker->name(),
        ]);
    }

    /**
     * State for sent recipients
     */
    public function sent(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => EmailRecipientsStatus::Sent->value,
            'sent_at' => $this->faker->dateTimeBetween('-1 month', 'now'),
            'error_message' => null,
        ]);
    }

    /**
     * State for failed recipients
     */
    public function failed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => EmailRecipientsStatus::Failed->value,
            'sent_at' => null,
            'error_message' => $this->faker->sentence(),
        ]);
    }
}
