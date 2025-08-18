<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        \App\Models\User::where('email', 'admin@lawyer.com')->delete();

        \App\Models\User::create([
            'name' => 'سلمان الزهراني',
            'email' => 'admin@lawyer.com',
            'password' => bcrypt('12345678'),
            'role' => 'admin',
            'status' => true,
        ]);

        // $this->call(LegalCasesSeeder::class);
        // $this->call(ReceiptVouchersSeeder::class);
        // $this->call(GeneralReceiptVouchersSeeder::class);
        // $this->call(PaymentVouchersSeeder::class);
        // $this->call(GeneralPaymentVouchersSeeder::class);
        // $this->call(PriceOffersSeeder::class);
        // $this->call(AlarmsSeeder::class);
        // $this->call(InvoicesSeeder::class);
    }
}
