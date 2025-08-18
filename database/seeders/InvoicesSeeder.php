<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Invoice;
use App\Models\LegalCase;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class InvoicesSeeder extends Seeder
{
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Invoice::truncate();

        $cases = LegalCase::all();

        foreach ($cases as $case) {
            if (!$case->client_name) {
                continue; // تخطي القضايا بدون اسم عميل
            }

            Invoice::create([
                'legal_case_id' => $case->id,
                'invoice_number' => 'ف.ر-' . strtoupper(uniqid()),
                'invoice_date' => Carbon::now()->subDays(rand(1, 365))->format('Y-m-d'),
                'status' => rand(0, 1) ? 'بانتظار السداد' : 'مدفوعة',
                'client_name' => $case->client_name,
                'client_phone' => $case->client_phone ?? null,
                'discount' => rand(0, 10) * 10,
                'total' => rand(1000, 50000),
                'net_total' => 0, // سنحسبها بعد
                'notes' => 'فاتورة مرتبطة بالقضية رقم ' . $case->case_number,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // تحديث صافي المجموع بعد الخصم
        foreach (Invoice::all() as $invoice) {
            $netTotal = max($invoice->total - $invoice->discount, 0);
            $invoice->update(['net_total' => $netTotal]);
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}
