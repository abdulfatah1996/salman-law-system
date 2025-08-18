<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class ReceiptVouchersSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create('ar_SA');

        // تعطيل التحقق من المفاتيح الأجنبية مؤقتاً عشان نفرغ الجدول
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('receipt_vouchers')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        $descriptions = [
            'تم استلام المبلغ كاملاً وتسوية كافة المستحقات المالية الخاصة بالقضية.',
            'دفع الدفعة الأولى من المبلغ المتفق عليه حسب عقد الاتفاق.',
            'تحويل مبلغ مستحق عبر الحساب البنكي وتمت الموافقة عليه.',
            'استلام شيك بنكي بمبلغ القضية مع التزام بالسداد في الوقت المحدد.',
            'إيداع نقدي للمبلغ المتبقي ضمن تسوية الحسابات المالية.',
            'تسديد كامل الرسوم القضائية والمالية المتعلقة بالقضية.',
            'تسوية مالية نهائية وتم إصدار سند قبض رسمي بالمبلغ المسدد.',
            'تم دفع جزء من المبلغ المتفق عليه وفقًا للبنود المتفق عليها.',
            'إيداع دفعة إضافية لتعزيز الرصيد وتسوية المستحقات المالية.',
            'دفع الرسوم الإدارية والمصاريف القانونية المرتبطة بالقضية.',
            'استلام مبلغ نقدي مقابل الخدمات القانونية المقدمة وفق الفاتورة.',
            'تحويل بنكي ناجح للمبلغ المطلوب وحفظ السندات الخاصة به.',
            'إصدار سند قبض بالدفعة المقدمة وتسوية الحسابات الأولية.',
            'تم استلام المبلغ كاملاً مع توقيع الطرفين على السند الرسمي.',
            'تسوية مالية كاملة وحفظ حقوق جميع الأطراف المعنية بالقضية.',
            'دفع دفعة جزئية من المبلغ المستحق بناءً على اتفاق الطرفين.',
            'استلام مبلغ نقدي لتغطية جزء من الرسوم القانونية.',
            'تحويل بنكي لسداد الدفعة الثانية من المبلغ المتفق عليه.',
            'إيداع شيك بنكي كدفعة مقدمة ضمن التسوية المالية.',
            'دفع الرسوم الإدارية المتعلقة بإجراءات القضية.',
            'استلام مبلغ نقدي مقابل خدمات استشارية قانونية.',
            'تحويل مبلغ مستحق عبر الحساب البنكي وتسوية الرصيد.',
            'إصدار سند قبض بالدفعة النهائية وإغلاق الحسابات.',
            'دفع جزء من المبلغ المتفق عليه وفق جدول السداد.',
            'استلام شيك بنكي لتسوية جزء من المستحقات المالية.',
            'إيداع نقدي لتغطية المصاريف القانونية الإضافية.',
            'تحويل بنكي لسداد الرسوم القضائية المستحقة.',
            'دفع دفعة إضافية لتعزيز الرصيد المالي للقضية.',
            'استلام مبلغ نقدي مقابل الخدمات القانونية المقدمة.',
            'تحويل بنكي ناجح للمبلغ المطلوب وتسوية الحسابات.',
            'إصدار سند قبض بالدفعة المقدمة وتوثيق العملية.',
            'دفع الرسوم الإدارية والمصاريف القانونية المرتبطة.',
            'استلام مبلغ نقدي لتسوية جزء من المستحقات المالية.',
            'تحويل بنكي لسداد الدفعة الأخيرة من المبلغ المتفق عليه.',
            'إيداع شيك بنكي كدفعة نهائية ضمن التسوية المالية.',
        ];


        $paymentMethods = [
            'cash' => 'نقدي',
            'cheque' => 'شيك',
            'bank_transfer' => 'تحويل بنكي',
        ];

        // جلب جميع معرفات المستخدمين الفعلية
        $userIds = DB::table('users')->pluck('id')->toArray();

        // جلب جميع معرفات القضايا الفعلية
        $caseIds = DB::table('legal_cases')->pluck('id')->toArray();

        for ($i = 1; $i <= 20; $i++) {
            // اختيار طريقة الدفع عشوائياً
            $paymentMethodKey = $faker->randomElement(array_keys($paymentMethods));

            $bankName = null;
            $chequeNumber = null;

            if ($paymentMethodKey === 'cheque') {
                $bankName = $faker->company;
                $chequeNumber = $faker->numerify('CHQ#######');
            } elseif ($paymentMethodKey === 'bank_transfer') {
                $bankName = $faker->company;
            }

            DB::table('receipt_vouchers')->insert([
                'receipt_number' => 'قبض.قيد-' . $faker->unique()->numberBetween(1000, 9999),
                'receipt_date' => $faker->dateTimeBetween('-1 years', 'now')->format('Y-m-d'),
                'legal_case_id' => $faker->randomElement($caseIds),
                'amount' => $faker->randomFloat(2, 1000, 50000),
                'payment_method' => $paymentMethodKey,
                'description' => $faker->randomElement($descriptions),
                'bank_name' => $bankName,
                'cheque_number' => $chequeNumber,
                'attachment' => null,
                'created_by' => $faker->randomElement($userIds),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
