<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;
use App\Faker\SaudiLegalProvider;
use Carbon\Carbon;

class LegalCasesSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('ar_SA');
        $faker->addProvider(new SaudiLegalProvider($faker));

        // تفريغ الجدول (عدّل أو أزل تعطيل FK حسب حاجتك)
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::table('legal_cases')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        $rows = [];

        for ($i = 1; $i <= 300; $i++) {
            $caseName  = $faker->caseName();
            $courtName = $faker->saudiCourtName();
            $status    = $faker->caseStatus(); // open | closed | suspended

            // case_date: تاريخ إنشاء/قيد القضية في الماضي القريب
            $caseDate = $faker->dateTimeBetween('-180 days', 'now');

            // first_session: إذا open/suspended مستقبل، إذا closed ماضٍ
            if (in_array($status, ['open', 'suspended'], true)) {
                $sessionDateTime = $faker->dateTimeBetween('+3 days', '+120 days');
            } else {
                $sessionDateTime = $faker->dateTimeBetween('-120 days', '-3 days');
            }

            // وقت الجلسة ضمن الدوام (08:00 - 16:45) بدقائق ربع ساعة
            $hour   = $faker->numberBetween(8, 16);          // آخر ساعة 16
            $minute = $faker->randomElement([0, 15, 30, 45]); // دقائق منضبطة

            $firstSessionDate = Carbon::instance($sessionDateTime)->format('Y-m-d');
            $firstSessionTime = sprintf('%02d:%02d', $hour, $minute);

            $rows[] = [
                'case_date'         => Carbon::instance($caseDate)->format('Y-m-d'),
                'case_number'       => $faker->caseNumber($i),
                'case_name'         => $caseName,
                'client_name'       => $faker->name(),
                'client_phone'      => $faker->saudiPhone(),
                'client_address'    => $faker->saudiAddress(),
                'client_id_number'  => $faker->saudiId(),
                'court_name'        => $courtName,
                'case_status'       => $status, // open | closed | suspended
                'first_session'     => $firstSessionDate,                  // date
                'session_location'  => $faker->sessionLocation($courtName),
                'session_time'      => $firstSessionTime,                  // HH:MM
                'judicial_demand'   => $faker->judicialDemand($caseName),  // <= 255
                'notes'             => $faker->optional(0.7)->text(120),
                'documents'         => json_encode($this->fakeDocuments($faker)),
                'archived'          => $status === 'closed',
                'created_at'        => now(),
                'updated_at'        => now(),
            ];
        }

        foreach (array_chunk($rows, 100) as $chunk) {
            DB::table('legal_cases')->insert($chunk);
        }
    }

    /**
     * توليد قائمة وثائق وهمية (أسماء ملفات) كـ JSON.
     * أمثلة: ["doc-1234.pdf","doc-9988.docx"]
     */
    private function fakeDocuments($faker): array
    {
        $count = $faker->numberBetween(0, 3);
        $exts  = ['pdf', 'docx', 'jpg', 'png'];
        $names = [];

        for ($i = 0; $i < $count; $i++) {
            $names[] = $faker->bothify('doc-####') . '.' . $faker->randomElement($exts);
        }

        return $names;
    }
}
