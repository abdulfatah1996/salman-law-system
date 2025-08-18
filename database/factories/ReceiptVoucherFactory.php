<?php

namespace Database\Factories;

use App\Models\ReceiptVoucher;
use App\Models\LegalCase;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReceiptVoucherFactory extends Factory
{
    protected $model = ReceiptVoucher::class;

    public function definition(): array
    {
        return [
            'receipt_number'   => 'سند-' . $this->faker->unique()->numerify('####'),
            'receipt_date'     => $this->faker->dateTimeBetween('-1 years', 'now')->format('Y-m-d'),
            'legal_case_id'    => LegalCase::inRandomOrder()->first()?->id,
            'amount'           => $this->faker->randomFloat(2, 100, 10000),
            'payment_method'   => $this->faker->randomElement(['نقدًا', 'تحويل بنكي', 'شيك']),
            'description'      => $this->faker->randomElement([
                'دفع أتعاب محاماة',
                'رسوم قضية',
                'دفع جزئي مقابل خدمات قانونية',
                'دفعة مقدمة لاستشارة قانونية',
            ]),
            'bank_name'        => $this->faker->optional()->randomElement(['بنك الراجحي', 'البنك الأهلي', 'بنك البلاد', 'بنك الإنماء']),
            'cheque_number'    => $this->faker->optional()->numerify('شيك رقم #######'),
            'attachment'       => null,
            'created_by'       => User::inRandomOrder()->first()?->id,
        ];
    }
}
