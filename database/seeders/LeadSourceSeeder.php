<?php

namespace Database\Seeders;

use App\Enums\LeadSource;
use App\Models\LeadSource as LeadSourceModel;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LeadSourceSeeder extends Seeder
{
    public function run(): void
    {
        foreach (LeadSource::cases() as $i => $case) {
            LeadSourceModel::updateOrCreate(
                ['key' => $case->value],
                [
                    'name_en'   => __('enums.lead_source.' . $case->value, [], 'en'),
                    'name_ar'   => __('enums.lead_source.' . $case->value, [], 'ar'),
                    'sort_order' => $i,
                    'is_active' => true,
                ]
            );
        }

        // Backfill: نربط كل lead قديم بالـ source_id المناسب
        DB::table('leads')->whereNull('source_id')->orderBy('id')
            ->chunkById(500, function ($leads) {
                foreach ($leads as $lead) {
                    if (!$lead->source) {
                        continue;
                    }
                    $sourceId = DB::table('lead_sources')->where('key', $lead->source)->value('id');
                    if ($sourceId) {
                        DB::table('leads')->where('id', $lead->id)->update(['source_id' => $sourceId]);
                    }
                }
            });
    }
}