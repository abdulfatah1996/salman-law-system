<?php

declare(strict_types=1);

namespace App\Faker;

use Faker\Provider\Base;

class SaudiLegalProvider extends Base
{
    /** أنواع القضايا */
    protected static array $caseTypes = [
        'نزاع عقاري على أرض',
        'مطالبة مالية بين شركات',
        'دعوى حضانة أطفال',
        'قضية نفقة أسرة',
        'تعويض حادث مروري',
        'دعوى عمالية – راتب متأخر',
        'مطالبة شيك بدون رصيد',
        'منازعة إرث بين الورثة',
        'إلغاء عقد إيجار',
        'فسخ عقد شراكة تجارية',
        'مطالبة مقاولات',
        'دعوى تجارية في توريد بضائع',
        'تعويض عن خطأ طبي',
        'دعوى فسخ عقد بيع',
        'منازعة ملكية عقار',
        'دعوى طلاق للضرر',
        'دعوى إثبات نسب',
        'دعوى نفقة زوجية',
        'دعوى رؤية أطفال',
        'دعوى زيارة أطفال',
        'دعوى إثبات زواج',
        'دعوى إثبات طلاق',
        'دعوى إخلاء مستأجر',
        'دعوى تنفيذ سند لأمر',
        'دعوى تعويض عن تأخير تسليم',
        'دعوى إنهاء وكالة',
        'دعوى بطلان عقد',
        'دعوى مطالبة عمولات',
        'دعوى استرداد عربون',
        'دعوى إنهاء عقد عمل',
    ];

    /** مدن + أحياء */
    protected static array $cities = [
        'الرياض',
        'جدة',
        'مكة',
        'المدينة المنورة',
        'الدمام',
        'الخبر',
        'تبوك',
        'أبها',
        'جازان',
        'حائل',
        'بريدة',
        'نجران',
        'الطائف',
        'الأحساء'
    ];

    protected static array $districtsByCity = [
        'الرياض' => ['العليا', 'الملز', 'الروضة', 'النرجس', 'الياسمين', 'المروج', 'النسيم'],
        'جدة'   => ['البساتين', 'الصفا', 'الرويس', 'الشاطئ', 'السلامة', 'بني مالك'],
        'مكة'   => ['العتيبية', 'العزيزية', 'النزهة', 'الشوقية'],
        'المدينة المنورة' => ['الجامعة', 'قباء', 'العزيزية', 'العوالي'],
        'الدمام' => ['الشاطئ', 'الأثير', 'المزروعية', 'الخليج'],
        'الخبر'  => ['العقربية', 'الروابي', 'الحزام الذهبي'],
        'تبوك'   => ['الورود', 'المروج', 'السليمانية'],
        'أبها'   => ['السد', 'المحالة', 'الخالدية'],
        'جازان'  => ['الروضة', 'الشاطئ', 'السويس'],
        'حائل'   => ['الزهراء', 'الوسيطاء', 'الخزامى'],
        'بريدة'  => ['النقع', 'البصر', 'الواحة'],
        'نجران'  => ['الفهد', 'النهضة', 'الشرفة'],
        'الطائف' => ['الوسام', 'شهار', 'القمرية'],
        'الأحساء' => ['الهفوف', 'المبرز', 'المحدار'],
    ];

    protected static array $streets = [
        'طريق الملك فهد',
        'طريق الملك عبدالعزيز',
        'شارع الأمير محمد',
        'شارع الملك سعود',
        'طريق التخصصي',
        'شارع فلسطين',
        'شارع التحلية',
        'طريق مكة'
    ];

    /** المحاكم */
    protected static array $courtTypes = [
        'المحكمة العامة',
        'محكمة الأحوال الشخصية',
        'المحكمة العمالية',
        'المحكمة التجارية',
        'محكمة التنفيذ',
        'محكمة الاستئناف',
        'المحكمة العليا',
    ];

    /** نصوص ملاحظات مختصرة */
    protected static array $notesPool = [
        'تم تقديم صكوك الملكية.',
        'أُرفقت المذكرة الإيضاحية.',
        'بانتظار رد المدعى عليه.',
        'تم قيد الدعوى إلكترونياً.',
        'أحيلت القضية للدائرة المختصة.',
        'تحديد خبير من المحكمة.'
    ];

    /** حالات القضية (مطابقة للـ enum في الجدول) */
    protected static array $statuses = ['open', 'closed', 'suspended'];

    /** اسم قضية */
    public function caseName(): string
    {
        return static::randomElement(static::$caseTypes);
    }

    /** رقم قضية منسّق */
    public function caseNumber(int $i = null): string
    {
        // مثال: قضية-2025-0001
        $n = $i ?? static::numberBetween(1, 9999);
        return sprintf('قضية-%s-%04d', date('Y'), $n);
    }

    /** رقم هوية سعودي (طول 10 - يبدأ بـ 1 أو 2) */
    public function saudiId(): string
    {
        $first = (string) static::randomElement([1, 2]);
        $rest  = '';
        for ($i = 0; $i < 9; $i++) {
            $rest .= (string) static::numberBetween(0, 9);
        }
        return $first . $rest;
    }

    /** جوال سعودي 05XXXXXXXX */
    public function saudiPhone(): string
    {
        return '05' . str_pad((string) static::numberBetween(0, 99999999), 8, '0', STR_PAD_LEFT);
    }

    /** عنوان سعودي موجز */
    public function saudiAddress(): string
    {
        $city = static::randomElement(static::$cities);
        $districts = static::$districtsByCity[$city] ?? ['المركز'];
        $district = static::randomElement($districts);
        $street = static::randomElement(static::$streets);
        $building = static::numberBetween(10, 999);
        return "{$city} – حي {$district} – {$street} – مبنى {$building}";
    }

    /** اسم محكمة سعودي */
    public function saudiCourtName(): string
    {
        $type = static::randomElement(static::$courtTypes);
        $city = static::randomElement(static::$cities);

        if ($type === 'محكمة الاستئناف') {
            return "محكمة الأحوال الشخصية" === $type ? "محكمة الأحوال الشخصية بـ{$city}" : "محكمة الاستئناف بـ{$city}";
        }
        if ($type === 'المحكمة العليا') {
            return "المحكمة العليا بـ{$city}";
        }
        return "{$type} بـ{$city}";
    }

    /** موقع الجلسة داخل المحكمة */
    public function sessionLocation(string $courtName): string
    {
        $buildings = ['المبنى الرئيسي', 'ملحق المحكمة', 'المبنى الجنوبي', 'المبنى الشرقي'];
        $building = static::randomElement($buildings);
        $floor = static::numberBetween(1, 6);
        $room  = static::numberBetween(1, 20);
        return "{$courtName} – {$building} – الدور {$floor} – قاعة {$room}";
    }

    /** حالة قضية (open/closed/suspended) */
    public function caseStatus(): string
    {
        return static::randomElement(static::$statuses);
    }

    /** ملاحظة قصيرة */
    public function legalNote(): string
    {
        return static::randomElement(static::$notesPool);
    }

    /** مطالبة قضائية بناءً على اسم القضية (<= 255 حرفًا) */
    public function judicialDemand(string $caseName): string
    {
        $name = mb_strtolower($caseName);

        if (str_contains($name, 'نفقة')) {
            return 'إلزام المدعى عليه بدفع النفقة الشهرية وسداد المتأخرات.';
        }
        if (str_contains($name, 'حضانة')) {
            return 'إثبات الحضانة وتمكين الطفل وفق الضوابط النظامية.';
        }
        if (str_contains($name, 'زيارة') || str_contains($name, 'رؤية')) {
            return 'تنظيم حق الزيارة أسبوعياً مع تحديد المكان والزمان.';
        }
        if (str_contains($name, 'طلاق')) {
            return 'إثبات الطلاق وإثبات الحقوق المترتبة شرعاً ونظاماً.';
        }
        if (str_contains($name, 'إيجار')) {
            return 'إخلاء العين المؤجرة وسداد الأجرة المتأخرة.';
        }
        if (str_contains($name, 'شيك') || str_contains($name, 'سند')) {
            return 'إلزام بقيمة الشيك/السند مع التعويض عن التأخير.';
        }
        if (str_contains($name, 'شراكة') || str_contains($name, 'بيع') || str_contains($name, 'عقد')) {
            return 'فسخ العقد وإعادة الحال لما كان عليه مع التعويض.';
        }
        if (str_contains($name, 'مقاولات') || str_contains($name, 'توريد') || str_contains($name, 'تجارية')) {
            return 'سداد المستحقات العقدية والتعويض عن التأخير.';
        }
        if (str_contains($name, 'عمال')) {
            return 'صرف الأجور المستحقة ومكافأة نهاية الخدمة.';
        }
        if (str_contains($name, 'حادث') || str_contains($name, 'طبي')) {
            return 'تعويض عن الضرر المادي والمعنوي.';
        }
        if (str_contains($name, 'ملكية') || str_contains($name, 'عقار')) {
            return 'إثبات الملكية وتسليم العقار خالياً من الشواغل.';
        }

        return 'إلزام بالحق المدعى به وفقاً للأنظمة والتعليمات.';
    }
}
