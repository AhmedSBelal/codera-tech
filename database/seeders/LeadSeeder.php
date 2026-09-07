<?php

namespace Database\Seeders;

use App\Models\Lead;
use Illuminate\Database\Seeder;

class LeadSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // To ensure we have data in the related tables, we call their seeders first.
        // This is a safe way to handle dependencies between seeders.
        // Make sure you have these seeders created!
        // $this->call([
        //     UserSeeder::class,
        //     BranchSeeder::class,
        //     CourseSeeder::class,
        //     StudentSeeder::class,
        // ]);

        // Create 100 leads using the LeadFactory
        Lead::factory()->count(100)->create();
    }
}
