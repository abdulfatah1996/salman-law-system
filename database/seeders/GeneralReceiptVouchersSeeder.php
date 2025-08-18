<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\GeneralReceiptVoucher;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Faker\Factory as Faker;


class GeneralReceiptVouchersSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create('ar_EG');

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('general_receipt_vouchers')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $paymentMethods = [
            'cash' => 'نقدًا',
            'cheque' => 'شيك',
            'bank_transfer' => 'تحويل بنكي',
        ];

        $userIds = DB::table('users')->pluck('id')->toArray();

        // أوصاف سعودية متنوعة
        $descriptions = [
            'دفع مستحقات القضية بالكامل.',
            'تم استلام المبلغ حسب الاتفاق.',
            'تسديد دفعة أولى من المبلغ المطلوب.',
            'تحويل المبلغ عبر الحساب البنكي.',
            'استلام شيك بمبلغ القضية.',
            'دفع جزء من المبلغ المتبقي.',
            'إيداع المبلغ نقداً في الحساب.',
            'دفع رسوم المحكمة الرسمية.',
            'تسديد مبلغ إضافي على الحساب.',
            'تسوية مالية بين الطرفين.',
            'دفع رسوم الاستشارة القانونية.',
            'استلام دفعة من العميل.',
            'تسديد جزء من أتعاب المحاماة.',
            'دفع مبلغ التسوية النهائية.',
            'استلام دفعة ثانية من المبلغ.',
            'دفع رسوم استخراج مستندات رسمية.',
            'تسديد رسوم تسجيل القضية.',
            'دفع مبلغ مقابل خدمات قانونية إضافية.',
            'استلام دفعة مقدمة من العميل.',
            'دفع رسوم متابعة القضية.',
            'تسديد جزء من المبلغ المستحق.',
            'دفع رسوم حضور الجلسة القضائية.',
            'استلام مبلغ مقابل استشارة هاتفية.',
            'دفع رسوم إعداد مذكرة قانونية.',
            'تسديد دفعة ثالثة من المبلغ.',
            'دفع مبلغ مقابل خدمات التحكيم.',
            'استلام دفعة نهائية من العميل.',
            'دفع رسوم استخراج حكم قضائي.',
            'تسديد جزء من أتعاب الاستشارة.',
            'دفع مبلغ مقابل خدمات الوساطة.',
            'استلام دفعة من شركة التأمين.',
            'دفع رسوم مراجعة العقود.',
            'تسديد دفعة رابعة من المبلغ.',
            'دفع مبلغ مقابل خدمات التوثيق.',
            'استلام دفعة من الطرف الثاني.',
            'دفع رسوم إعداد عقد جديد.',
            'تسديد جزء من المبلغ المتفق عليه.',
            'دفع مبلغ مقابل خدمات التنفيذ القضائي.',
            'استلام دفعة من جهة حكومية.',
        ];

        for ($i = 1; $i <= 250; $i++) {

            $paymentMethodKey = $faker->randomElement(array_keys($paymentMethods));

            $bankName = null;
            $chequeNumber = null;

            if ($paymentMethodKey === 'cheque') {
                $bankName = $faker->company;
                $chequeNumber = $faker->numerify('CHQ#######');
            } elseif ($paymentMethodKey === 'bank_transfer') {
                $bankName = $faker->company;
            }

            DB::table('general_receipt_vouchers')->insert([
                'receipt_number' => 'قبض.عام-' . $faker->unique()->numberBetween(10000, 99999),
                'receipt_date' => $faker->dateTimeBetween('-1 years', 'now')->format('Y-m-d'),
                'received_from' => $faker->name,
                'amount' => $faker->randomFloat(2, 1000, 100000),
                'payment_method' => $paymentMethodKey,
                'description' => $faker->randomElement($descriptions),
                'cheque_number' => $chequeNumber,
                'bank_name' => $bankName,
                'created_by' => $faker->randomElement($userIds),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
