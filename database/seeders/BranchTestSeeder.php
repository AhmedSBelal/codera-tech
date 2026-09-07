<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\User;
use Illuminate\Database\Seeder;

class BranchTestSeeder extends Seeder
{
    /**
     * Run the database seeds for testing purposes.
     * This seeder creates a variety of branches with different states for testing.
     */
    public function run(): void
    {
        $this->command->info('Creating test branches...');

        // Get or create a test user
        $creator = User::first();

        // 1. Create active branches
        $this->command->info('Creating active branches...');
        Branch::factory()
            ->count(10)
            ->active()
            ->create($creator ? ['created_by' => $creator->id] : []);

        // 2. Create inactive branches
        $this->command->info('Creating inactive branches...');
        Branch::factory()
            ->count(3)
            ->inactive()
            ->create($creator ? ['created_by' => $creator->id] : []);

        // 3. Create branches with specific characteristics for edge case testing
        $this->command->info('Creating edge case branches...');

        // Branch with minimal data
        $minimalBranch = Branch::create([
            'slug' => 'minimal-branch',
            'phone' => null,
            'email' => null,
            'is_active' => true,
            'created_by' => $creator?->id,
        ]);
        $minimalBranch->setTranslation('name', 'فرع اختبار بسيط', 'ar');
        $minimalBranch->setTranslation('name', 'Minimal Test Branch', 'en');

        // Branch with complete data
        $completeBranch = Branch::create([
            'slug' => 'complete-branch',
            'phone' => '+20 123 456 7890',
            'email' => 'complete@test.com',
            'is_active' => true,
            'created_by' => $creator?->id,
        ]);
        $completeBranch->setTranslation('name', 'فرع اختبار كامل البيانات', 'ar');
        $completeBranch->setTranslation('name', 'Complete Test Branch', 'en');
        $completeBranch->setTranslation('address', 'شارع الاختبار، عمارة رقم 1، الدور الأول', 'ar');
        $completeBranch->setTranslation('address', 'Test Street, Building 1, First Floor', 'en');

        // Branch with long text for UI testing
        $longTextBranch = Branch::create([
            'slug' => 'long-text-branch',
            'phone' => '+20 111 222 3333',
            'email' => 'longtext@test.com',
            'is_active' => true,
            'created_by' => $creator?->id,
        ]);
        $longTextBranch->setTranslation('name', 'فرع اختبار النصوص الطويلة للتأكد من عرض البيانات بشكل صحيح', 'ar');
        $longTextBranch->setTranslation('name', 'Long Text Test Branch To Verify Proper Data Display', 'en');
        $longTextBranch->setTranslation('address', 'شارع النصوص الطويلة، عمارة الاختبار الكبيرة، الدور الخامس عشر، شقة رقم 150، بجوار مركز التسوق الكبير، أمام البنك الوطني، القاهرة، مصر', 'ar');
        $longTextBranch->setTranslation('address', 'Long Text Street, Large Test Building, Fifteenth Floor, Apartment 150, Next to Large Shopping Center, In front of National Bank, Cairo, Egypt', 'en');

        // Branch with special characters
        $specialCharBranch = Branch::create([
            'slug' => 'special-char-branch',
            'phone' => '+20 (012) 345-6789',
            'email' => 'special.chars+test@academy.com',
            'is_active' => true,
            'created_by' => $creator?->id,
        ]);
        $specialCharBranch->setTranslation('name', 'فرع الأحرف الخاصة & النصوص', 'ar');
        $specialCharBranch->setTranslation('name', 'Special Characters & Text Branch', 'en');

        // Recently created branch (for testing sorting)
        $recentBranch = Branch::create([
            'slug' => 'recent-branch',
            'phone' => '+20 100 200 3000',
            'email' => 'recent@test.com',
            'is_active' => true,
            'created_by' => $creator?->id,
            'created_at' => now(),
        ]);
        $recentBranch->setTranslation('name', 'فرع حديث', 'ar');
        $recentBranch->setTranslation('name', 'Recent Branch', 'en');

        // Old branch (for testing sorting)
        $oldBranch = Branch::create([
            'slug' => 'old-branch',
            'phone' => '+20 100 300 4000',
            'email' => 'old@test.com',
            'is_active' => true,
            'created_by' => $creator?->id,
            'created_at' => now()->subYear(),
        ]);
        $oldBranch->setTranslation('name', 'فرع قديم', 'ar');
        $oldBranch->setTranslation('name', 'Old Branch', 'en');

        $totalBranches = Branch::count();
        $activeBranches = Branch::where('is_active', true)->count();
        $inactiveBranches = Branch::where('is_active', false)->count();

        $this->command->info('Test seeding completed!');
        $this->command->info("Total branches created: {$totalBranches}");
        $this->command->info("Active branches: {$activeBranches}");
        $this->command->info("Inactive branches: {$inactiveBranches}");
    }
}
