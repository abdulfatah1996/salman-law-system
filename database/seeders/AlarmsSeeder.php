<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Alarm;
use App\Models\LegalCase;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AlarmsSeeder extends Seeder
{
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Alarm::truncate();

        $cases = LegalCase::all();

        foreach ($cases as $case) {
            // لكل قضية ننشئ من 1 إلى 3 تنبيهات
            $numAlarms = rand(1, 3);

            for ($i = 1; $i <= $numAlarms; $i++) {
                Alarm::create([
                    'title' => "متابعة جلسة رقم $i لقضية رقم {$case->case_number}",
                    'description' => "تنبيه لمتابعة جلسة رقم $i في القضية: {$case->case_name}",
                    'due_date' => Carbon::now()->addDays(rand(1, 30))->format('Y-m-d'),
                    'days_before' => rand(1, 5),
                    'is_done' => false,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}
