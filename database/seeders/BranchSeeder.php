<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BranchSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get a user to assign as creator (or create one if none exists)
        $creator = User::first();

        // Create specific branches for main locations
        $branches = [
            [
                'slug' => 'maadi-branch',
                'phone' => '+20 2 2345 6789',
                'email' => 'maadi@academy.com',
                'is_active' => true,
                'translations' => [
                    'name' => [
                        'ar' => 'فرع المعادي',
                        'en' => 'Maadi Branch',
                    ],
                    'address' => [
                        'ar' => 'شارع النصر، برج الأمل، الدور الثالث، شقة 12، المعادي، القاهرة',
                        'en' => 'Al Nasr Street, Al Amal Tower, 3rd Floor, Apartment 12, Maadi, Cairo',
                    ],
                ],
            ],
            [
                'slug' => 'mohandiseen-branch',
                'phone' => '+20 2 3456 7890',
                'email' => 'mohandiseen@academy.com',
                'is_active' => true,
                'translations' => [
                    'name' => [
                        'ar' => 'فرع المهندسين',
                        'en' => 'Mohandiseen Branch',
                    ],
                    'address' => [
                        'ar' => 'شارع جامعة الدول العربية، عمارة النور، الدور الخامس، المهندسين، الجيزة',
                        'en' => 'Arab League Street, Al Nour Building, 5th Floor, Mohandiseen, Giza',
                    ],
                ],
            ],
            [
                'slug' => 'nasr-city-branch',
                'phone' => '+20 2 2234 5678',
                'email' => 'nasrcity@academy.com',
                'is_active' => true,
                'translations' => [
                    'name' => [
                        'ar' => 'فرع مدينة نصر',
                        'en' => 'Nasr City Branch',
                    ],
                    'address' => [
                        'ar' => 'شارع مصطفى النحاس، برج السلام، الدور الثاني، مدينة نصر، القاهرة',
                        'en' => 'Mostafa El-Nahas Street, Al Salam Tower, 2nd Floor, Nasr City, Cairo',
                    ],
                ],
            ],
            [
                'slug' => 'sheikh-zayed-branch',
                'phone' => '+20 2 3567 8901',
                'email' => 'sheikhzayed@academy.com',
                'is_active' => true,
                'translations' => [
                    'name' => [
                        'ar' => 'فرع الشيخ زايد',
                        'en' => 'Sheikh Zayed Branch',
                    ],
                    'address' => [
                        'ar' => 'الحي السابع، مول داون تاون، المحل رقم 45، الشيخ زايد، الجيزة',
                        'en' => '7th District, Downtown Mall, Shop 45, Sheikh Zayed, Giza',
                    ],
                ],
            ],
            [
                'slug' => 'fifth-settlement-branch',
                'phone' => '+20 2 2789 0123',
                'email' => 'fifthsettlement@academy.com',
                'is_active' => true,
                'translations' => [
                    'name' => [
                        'ar' => 'فرع التجمع الخامس',
                        'en' => 'Fifth Settlement Branch',
                    ],
                    'address' => [
                        'ar' => 'الحي الأول، مبنى البنفسج، الدور الأرضي، التجمع الخامس، القاهرة الجديدة',
                        'en' => '1st District, Banafseg Building, Ground Floor, Fifth Settlement, New Cairo',
                    ],
                ],
            ],
            [
                'slug' => 'alexandria-branch',
                'phone' => '+20 3 4567 8901',
                'email' => 'alexandria@academy.com',
                'is_active' => true,
                'translations' => [
                    'name' => [
                        'ar' => 'فرع الإسكندرية',
                        'en' => 'Alexandria Branch',
                    ],
                    'address' => [
                        'ar' => 'شارع الشهداء، برج المنتزه، الدور الرابع، سموحة، الإسكندرية',
                        'en' => 'Shohada Street, Al Montazah Tower, 4th Floor, Smouha, Alexandria',
                    ],
                ],
            ],
            [
                'slug' => 'heliopolis-branch',
                'phone' => '+20 2 2456 7890',
                'email' => 'heliopolis@academy.com',
                'is_active' => true,
                'translations' => [
                    'name' => [
                        'ar' => 'فرع مصر الجديدة',
                        'en' => 'Heliopolis Branch',
                    ],
                    'address' => [
                        'ar' => 'شارع الحجاز، عمارة الفردوس، الدور السادس، مصر الجديدة، القاهرة',
                        'en' => 'Al Hegaz Street, Al Ferdous Building, 6th Floor, Heliopolis, Cairo',
                    ],
                ],
            ],
            [
                'slug' => 'dokki-branch',
                'phone' => '+20 2 3345 6789',
                'email' => 'dokki@academy.com',
                'is_active' => false, // One inactive branch for testing
                'translations' => [
                    'name' => [
                        'ar' => 'فرع الدقي',
                        'en' => 'Dokki Branch',
                    ],
                    'address' => [
                        'ar' => 'شارع التحرير، برج الياسمين، الدور الأول، الدقي، الجيزة',
                        'en' => 'Tahrir Street, Al Yasmin Tower, 1st Floor, Dokki, Giza',
                    ],
                ],
            ],
        ];

        foreach ($branches as $branchData) {
            $translations = $branchData['translations'];
            unset($branchData['translations']);

            // Add creator if exists
            if ($creator) {
                $branchData['created_by'] = $creator->id;
            }

            // Create the branch
            $branch = Branch::create($branchData);

            // Add translations
            foreach ($translations as $field => $languages) {
                foreach ($languages as $language => $value) {
                    $branch->setTranslation($field, $value, $language);
                }
            }

            $this->command->info("Created branch: {$translations['name']['en']}");
        }

        // Create additional random branches using factory
        $this->command->info('Creating additional random branches...');
        Branch::factory()->count(5)->create();

        $this->command->info('Branch seeding completed successfully!');
    }
}