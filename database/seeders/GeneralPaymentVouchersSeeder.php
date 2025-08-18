<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class GeneralPaymentVouchersSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create('ar_SA');

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('general_payment_vouchers')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $paymentMethods = [
            'cash' => 'نقدًا',
            'cheque' => 'شيك',
            'bank_transfer' => 'تحويل بنكي',
        ];

        $payees = [
            'مؤسسة الراشد للخدمات القانونية',
            'شركة اليوسف للمقاولات',
            'مكتب المحامي محمد القحطاني',
            'شركة النجم الذهبي للاستشارات',
            'مركز الخليج للدراسات القانونية',
            'شركة السعد المالية',
            'مؤسسة الفارس لتطوير الأعمال',
            'شركة البدر للتجارة العامة',
            'مكتب المحامي عبدالعزيز الشهري',
            'مؤسسة الهدى للخدمات القانونية',
            'شركة النور للاستشارات القانونية',
            'مكتب المحامي خالد السبيعي',
            'شركة الريان للتطوير المالي',
            'مؤسسة السامي للمحاماة',
            'شركة الوفاق للخدمات التجارية',
            'مكتب المحامي فهد الدوسري',
            'شركة الأفق الذهبي للاستشارات',
            'مؤسسة الرائد للخدمات المالية',
            'شركة السعدون للمقاولات',
            'مكتب المحامي عبدالله العتيبي',
            'شركة النخبة للاستشارات القانونية',
            'مؤسسة الفجر لتطوير الأعمال',
            'شركة اليسر للتجارة العامة',
            'مكتب المحامي سعد القحطاني',
            'شركة المدى للاستشارات المالية',
            'مؤسسة النجاح للخدمات القانونية',
            'شركة الصفوة للمقاولات',
            'مكتب المحامي ناصر الحربي',
            'شركة الأمانة للاستشارات',
        ];

        $descriptions = [
            'دفع مستحقات خدمات قانونية.',
            'استلام مبلغ تسوية نهائية.',
            'تحويل مبلغ رسوم محكمة.',
            'استلام شيك ضمان.',
            'دفع رسوم متابعة القضية.',
            'تسوية دفعة متأخرة.',
            'دفع رسوم إعداد ملف القضية.',
            'استلام دفعة نقدية من العميل.',
            'دفع رسوم خدمات إضافية.',
            'تحويل مبلغ تسوية مالية.',
            'دفع رسوم استشارة قانونية.',
            'استلام دفعة من العميل مقابل خدمات قانونية.',
            'دفع رسوم تسجيل قضية جديدة.',
            'تحويل مبلغ رسوم استئناف.',
            'دفع رسوم توكيل محامي.',
            'استلام مبلغ تسوية ودية.',
            'دفع رسوم إعداد عقود قانونية.',
            'استلام دفعة مقابل خدمات استشارية.',
            'دفع رسوم متابعة جلسات المحكمة.',
            'تحويل مبلغ رسوم تنفيذ حكم.',
            'دفع رسوم مراجعة مستندات قانونية.',
            'استلام دفعة مقابل خدمات تحكيم.',
            'دفع رسوم إعداد مذكرة قانونية.',
            'تحويل مبلغ رسوم استشارة مالية.',
            'دفع رسوم حضور جلسة محكمة.',
            'استلام دفعة مقابل خدمات وساطة.',
            'دفع رسوم إعداد تقرير قانوني.',
            'تحويل مبلغ رسوم إنهاء قضية.',
            'دفع رسوم خدمات قانونية إضافية.',
        ];

        for ($i = 1; $i <= 150; $i++) {
            $paymentMethodKey = $faker->randomElement(array_keys($paymentMethods));

            $bankName = null;
            $chequeNumber = null;

            if ($paymentMethodKey === 'cheque') {
                $bankName = $faker->company;
                $chequeNumber = $faker->numerify('CHQ#######');
            } elseif ($paymentMethodKey === 'bank_transfer') {
                $bankName = $faker->company;
            }

            DB::table('general_payment_vouchers')->insert([
                'payment_number' => 'صرف.عام-' . $faker->unique()->numberBetween(10000, 99999),
                'payment_date' => $faker->dateTimeBetween('-1 years', 'now')->format('Y-m-d'),
                'to' => $faker->randomElement($payees),
                'amount' => $faker->randomFloat(2, 500, 100000),
                'payment_method' => $paymentMethodKey,
                'bank_name' => $bankName,
                'cheque_number' => $chequeNumber,
                'description' => $faker->randomElement($descriptions),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
