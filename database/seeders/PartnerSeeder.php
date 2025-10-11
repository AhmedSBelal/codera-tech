<?php

namespace Database\Seeders;

use App\Models\Partner;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PartnerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // To ensure we have users to assign to 'created_by', we call the UserSeeder first.
        // This is a safe way to handle dependencies between seeders.
        // $this->call([
        //     UserSeeder::class, // Make sure you have a UserSeeder!
        // ]);

        // Create 50 partners using the PartnerFactory
        Partner::factory()->count(50)->create();
    }
}