<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PriceOffer;
use App\Models\PriceOfferItem;
use App\Models\LegalCase;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PriceOffersSeeder extends Seeder
{
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        PriceOfferItem::truncate();
        PriceOffer::truncate();

        $cases = LegalCase::all();

        $itemsCatalog = [
            ['description' => 'تصميم موقع إلكتروني', 'unit_price' => 1500],
            ['description' => 'تطوير تطبيق جوال', 'unit_price' => 3000],
            ['description' => 'خدمة استضافة لمدة سنة', 'unit_price' => 500],
            ['description' => 'دعم فني شهري', 'unit_price' => 200],
            ['description' => 'تحسين SEO', 'unit_price' => 800],
        ];

        $count = 0;

        foreach ($cases as $case) {
            if (!$case->client_name) {
                continue; // نتخطى القضايا بدون اسم عميل
            }

            $count++;
            $priceOffer = PriceOffer::create([
                'offer_number' => 'ع.س-' . str_pad($count, 4, '0', STR_PAD_LEFT),
                'offer_date' => Carbon::now()->subDays(rand(1, 365))->format('Y-m-d'),
                'client_name' => $case->client_name,
                'phone' => $case->client_phone ?? null,
                'status' => 'جديد',
                'total_value' => 0, // سيُحسب لاحقًا
                'discount_value' => 0,
                'net_value' => 0,
                'notes' => 'عرض سعر مرتبط بالقضية رقم ' . $case->case_number,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $totalValue = 0;
            $discountValue = rand(0, 10) * 10; // خصم عشوائي بين 0 و 100

            // إنشاء عدد عشوائي من العناصر لكل عرض سعر (1 إلى 4)
            $numItems = rand(1, 4);

            for ($j = 0; $j < $numItems; $j++) {
                $item = $itemsCatalog[array_rand($itemsCatalog)];
                $quantity = rand(1, 5);
                $total = $quantity * $item['unit_price'];

                PriceOfferItem::create([
                    'price_offer_id' => $priceOffer->id,
                    'description' => $item['description'],
                    'quantity' => $quantity,
                    'unit_price' => $item['unit_price'],
                    'total' => $total,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $totalValue += $total;
            }

            // تحديث القيم المالية بعد الحساب
            $priceOffer->update([
                'total_value' => $totalValue,
                'discount_value' => $discountValue,
                'net_value' => $totalValue - $discountValue,
            ]);
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}
