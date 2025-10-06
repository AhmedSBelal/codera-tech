<?php

namespace Database\Factories;

use App\Models\Branch;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Branch>
 */
class BranchFactory extends Factory
{
    protected $model = Branch::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $branchNames = [
            'المعادي',
            'المهندسين',
            'مدينة نصر',
            'الزمالك',
            'الشيخ زايد',
            'التجمع الخامس',
            'الإسكندرية',
            'مصر الجديدة',
            'الدقي',
            'العبور',
        ];

        $name = fake()->unique()->randomElement($branchNames);

        return [
            'slug' => Str::slug($name),
            'phone' => fake()->phoneNumber(),
            'email' => fake()->unique()->companyEmail(),
            'is_active' => fake()->boolean(85), // 85% chance of being active
            'created_by' => User::inRandomOrder()->first()?->id,
            'updated_by' => null,
            'created_at' => fake()->dateTimeBetween('-1 year', 'now'),
        ];
    }

    /**
     * Configure the model factory.
     */
    public function configure(): self
    {
        return $this->afterCreating(function (Branch $branch) {
            // Create Arabic translation for name
            $branch->setTranslation('name', $this->getArabicName($branch->slug), 'ar');
            
            // Create English translation for name
            $branch->setTranslation('name', $this->getEnglishName($branch->slug), 'en');
            
            // Create Arabic address
            $branch->setTranslation('address', $this->getArabicAddress(), 'ar');
            
            // Create English address
            $branch->setTranslation('address', $this->getEnglishAddress(), 'en');
        });
    }

    /**
     * Get Arabic name based on slug
     */
    private function getArabicName(string $slug): string
    {
        $names = [
            'almadi' => 'فرع المعادي',
            'almohandsin' => 'فرع المهندسين',
            'mdinh-nsr' => 'فرع مدينة نصر',
            'alzamalk' => 'فرع الزمالك',
            'alshikh-zaid' => 'فرع الشيخ زايد',
            'altgma-alkhams' => 'فرع التجمع الخامس',
            'aliskndriه' => 'فرع الإسكندرية',
            'msr-algdidh' => 'فرع مصر الجديدة',
            'aldqi' => 'فرع الدقي',
            'alobor' => 'فرع العبور',
        ];

        return $names[$slug] ?? 'فرع ' . $slug;
    }

    /**
     * Get English name based on slug
     */
    private function getEnglishName(string $slug): string
    {
        $names = [
            'almadi' => 'Maadi Branch',
            'almohandsin' => 'Mohandiseen Branch',
            'mdinh-nsr' => 'Nasr City Branch',
            'alzamalk' => 'Zamalek Branch',
            'alshikh-zaid' => 'Sheikh Zayed Branch',
            'altgma-alkhams' => 'Fifth Settlement Branch',
            'aliskndriه' => 'Alexandria Branch',
            'msr-algdidh' => 'Heliopolis Branch',
            'aldqi' => 'Dokki Branch',
            'alobor' => 'Obour Branch',
        ];

        return $names[$slug] ?? ucfirst($slug) . ' Branch';
    }

    /**
     * Generate Arabic address
     */
    private function getArabicAddress(): string
    {
        $streets = [
            'شارع النيل',
            'شارع الهرم',
            'شارع التحرير',
            'شارع الجامعة',
            'شارع المدينة',
            'شارع البحر',
        ];

        $buildings = [
            'عمارة النور',
            'برج الأمل',
            'مبنى السلام',
            'عمارة الفتح',
        ];

        return sprintf(
            '%s، %s، الدور %d، شقة %d',
            fake()->randomElement($streets),
            fake()->randomElement($buildings),
            fake()->numberBetween(1, 10),
            fake()->numberBetween(1, 15)
        );
    }

    /**
     * Generate English address
     */
    private function getEnglishAddress(): string
    {
        $streets = [
            'Nile Street',
            'Pyramids Street',
            'Tahrir Street',
            'University Street',
            'City Street',
            'Sea Street',
        ];

        $buildings = [
            'Al Nour Building',
            'Al Amal Tower',
            'Al Salam Building',
            'Al Fateh Tower',
        ];

        return sprintf(
            '%s, %s, Floor %d, Apartment %d',
            fake()->randomElement($streets),
            fake()->randomElement($buildings),
            fake()->numberBetween(1, 10),
            fake()->numberBetween(1, 15)
        );
    }

    /**
     * Indicate that the branch is active.
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => true,
        ]);
    }

    /**
     * Indicate that the branch is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}