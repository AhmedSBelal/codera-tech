<?php

namespace Database\Seeders;

use App\Enums\AttendanceStatus;
use App\Enums\LectureStatus;
use App\Models\Group;
use App\Models\Lecture;
use App\Models\LectureAttendance;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class LectureAttendanceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('🌱 Starting LectureAttendanceSeeder...');

        // ✅ نجيب كل المحاضرات
        $lectures = Lecture::with(['group.activeMembers.student'])->get();

        if ($lectures->isEmpty()) {
            $this->command->warn('⚠️ No lectures found. Please seed lectures first.');
            return;
        }

        // ✅ نجيب المستخدمين اللي عندهم صلاحية تسجيل الحضور
        $markers = User::whereHas('roles', function ($query) {
            $query->whereIn('name', ['administrator', 'admin', 'manager', 'instructor']);
        })->get();

        if ($markers->isEmpty()) {
            $this->command->warn('⚠️ No markers found (admins/managers/instructors). Using null.');
            $markers = collect([null]);
        }

        $totalCreated = 0;
        $totalSkipped = 0;
        $totalLectures = $lectures->count();
        $progressBar = $this->command->getOutput()->createProgressBar($totalLectures);
        $progressBar->start();

        foreach ($lectures as $lecture) {
            // ✅ نتجاهل المحاضرات الملغية
            if ($lecture->status === LectureStatus::Cancelled) {
                $progressBar->advance();
                continue;
            }

            // ✅ نجيب أعضاء المجموعة النشطين
            $activeMembers = $lecture->group->activeMembers;

            if ($activeMembers->isEmpty()) {
                $progressBar->advance();
                continue;
            }

            // ✅ نحدد نسبة الحضور حسب حالة المحاضرة
            $attendanceConfig = $this->getAttendanceConfig($lecture);

            foreach ($activeMembers as $member) {
                // لو مفيش طالب مرتبط، نتخطى
                if (!$member->student) {
                    $totalSkipped++;
                    continue;
                }

                // ✅ نتأكد إن السجل مش موجود بالفعل
                $exists = LectureAttendance::where('lecture_id', $lecture->id)
                    ->where('student_id', $member->student_id)
                    ->exists();

                if ($exists) {
                    $totalSkipped++;
                    continue;
                }

                // ✅ نحدد حالة الحضور
                $status = $this->determineAttendanceStatus($attendanceConfig);

                // ✅ نحدد وقت الحضور
                $checkInTime = null;
                $checkOutTime = null;
                $minutesLate = 0;

                if (in_array($status, [AttendanceStatus::Present, AttendanceStatus::Late])) {
                    $startTime = \Carbon\Carbon::parse($lecture->attributes['start_time'] ?? '10:00');
                    $endTime = \Carbon\Carbon::parse($lecture->attributes['end_time'] ?? '12:00');

                    if ($status === AttendanceStatus::Late) {
                        $minutesLate = rand(5, 30);
                        $checkInTime = $startTime->copy()->addMinutes($minutesLate)->format('H:i');
                    } else {
                        // حاضر في أول 10 دقائق
                        $checkInTime = $startTime->copy()->addMinutes(rand(0, 10))->format('H:i');
                    }

                    // وقت الانصراف (قبل نهاية المحاضرة بـ 0-10 دقائق)
                    $checkOutTime = $endTime->copy()->subMinutes(rand(0, 10))->format('H:i');
                }

                // ✅ ننشئ السجل
                LectureAttendance::create([
                    'lecture_id' => $lecture->id,
                    'student_id' => $member->student_id,
                    'group_member_id' => $member->id,
                    'status' => $status,
                    'check_in_time' => $checkInTime,
                    'check_out_time' => $checkOutTime,
                    'minutes_late' => $minutesLate,
                    'notes' => $this->generateNotes($status),
                    'marked_by' => $markers->random()->id,
                ]);

                $totalCreated++;
            }

            $progressBar->advance();
        }

        $progressBar->finish();
        $this->command->newLine(2);
        $this->command->info("✅ Attendance seeding completed!");
        $this->command->info("   📊 Total lectures: {$totalLectures}");
        $this->command->info("   ✅ Records created: {$totalCreated}");
        $this->command->info("   ⏭️  Records skipped: {$totalSkipped}");

        // ✅ عرض إحصائيات
        $this->showStatistics();
    }

    /**
     * ✅ تحديد إعدادات الحضور حسب حالة المحاضرة
     */
    private function getAttendanceConfig(Lecture $lecture): array
    {
        // المحاضرات اللي اتشرحت فعلاً: نسبة حضور عالية
        if ($lecture->status === LectureStatus::Delivered) {
            return [
                AttendanceStatus::Present->value => 70,   // 70% حاضر
                AttendanceStatus::Late->value => 15,      // 15% متأخر
                AttendanceStatus::Absent->value => 10,    // 10% غائب
                AttendanceStatus::Excused->value => 5,    // 5% غائب بعذر
            ];
        }

        // المحاضرات الجاية: معظمها لسه ما اتسجلش
        if ($lecture->status === LectureStatus::Scheduled) {
            return [
                AttendanceStatus::Absent->value => 100,   // 100% غائب (افتراضي)
            ];
        }

        // المحاضرات المؤجلة: مفيش حضور
        if ($lecture->status === LectureStatus::Postponed) {
            return [
                AttendanceStatus::Excused->value => 100,  // 100% غائب بعذر
            ];
        }

        // الافتراضي
        return [
            AttendanceStatus::Present->value => 60,
            AttendanceStatus::Late->value => 15,
            AttendanceStatus::Absent->value => 20,
            AttendanceStatus::Excused->value => 5,
        ];
    }

    /**
     * ✅ تحديد حالة الحضور بناءً على الأوزان
     */
    private function determineAttendanceStatus(array $config): AttendanceStatus
    {
        $rand = rand(1, 100);
        $cumulative = 0;

        foreach ($config as $status => $weight) {
            $cumulative += $weight;
            if ($rand <= $cumulative) {
                return AttendanceStatus::from($status);
            }
        }

        return AttendanceStatus::Present;
    }

    /**
     * ✅ توليد ملاحظات عشوائية حسب الحالة
     */
    private function generateNotes(AttendanceStatus $status): ?string
    {
        // 30% فقط من السجلات يكون فيها ملاحظات
        if (rand(1, 100) > 30) {
            return null;
        }

        return match ($status) {
            AttendanceStatus::Present => $this->randomElement([
                'حضر المحاضرة بانتظام',
                'تفاعل جيد خلال المحاضرة',
                null,
            ]),
            AttendanceStatus::Late => $this->randomElement([
                'تأخر بسبب الزحام',
                'تأخر بسبب ظروف طارئة',
                'تأخر 15 دقيقة',
                null,
            ]),
            AttendanceStatus::Absent => $this->randomElement([
                'غاب بدون عذر',
                'لم يحضر المحاضرة',
                null,
            ]),
            AttendanceStatus::Excused => $this->randomElement([
                'غائب بعذر مرضي',
                'غائب بسبب ظرف عائلي',
                'غائب بعذر رسمي',
                null,
            ]),
        };
    }

    /**
     * ✅ اختيار عنصر عشوائي من مصفوفة (مع دعم null)
     */
    private function randomElement(array $array): mixed
    {
        return $array[array_rand($array)];
    }

    /**
     * ✅ عرض إحصائيات الحضور
     */
    private function showStatistics(): void
    {
        $this->command->newLine();
        $this->command->info('📈 Attendance Statistics:');

        $stats = LectureAttendance::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status');

        $total = $stats->sum();

        foreach (AttendanceStatus::cases() as $status) {
            $count = $stats[$status->value] ?? 0;
            $percentage = $total > 0 ? round(($count / $total) * 100, 1) : 0;
            $this->command->line("   {$status->icon()} {$status->label()}: {$count} ({$percentage}%)");
        }

        $this->command->line("   📊 Total: {$total}");
    }
}