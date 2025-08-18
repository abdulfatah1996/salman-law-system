<?php

namespace App\Livewire\Admin\PriceOffers;

use App\Models\PriceOffer;
use App\Models\PriceOfferItem;
use Illuminate\Support\Str;
use Livewire\Component;

class CreatePriceOfferModal extends Component
{
    public $show = false;

    public $client_name, $phone, $offer_date, $notes;
    public $discount_value = 0;

    public $items = [];


    protected $rules = [
        'client_name' => 'required|string|max:255',
        'phone' => 'nullable|string|max:20',
        'notes' => 'nullable|string|max:500',
        'discount_value' => 'nullable|numeric|min:0',
        'offer_date' => 'required|date',
        'items' => 'required|array|min:1',
        'items.*.description' => 'required|string|max:255',
        'items.*.quantity' => 'required|numeric|min:1',
        'items.*.unit_price' => 'required|numeric|min:0',
    ];

    protected $messages = [
        'client_name.required' => 'اسم العميل مطلوب.',
        'offer_date.required' => 'تاريخ العرض مطلوب.',
        'items.required' => 'يجب إضافة عنصر واحد على الأقل.',
        'items.*.description.required' => 'وصف العنصر مطلوب.',
        'items.*.quantity.required' => 'الكمية مطلوبة.',
        'items.*.unit_price.required' => 'سعر الوحدة مطلوب.',
    ];

    public function openModal()
    {
        $this->resetForm();
        $this->show = true;

        //تعين قيم افتراضية
        $this->offer_date = now()->format('Y-m-d');
        $this->discount_value = 0;
        $this->client_name = 'عميل رقم ' . rand(1000, 9999);
        $this->phone = '00' . rand(100000000, 999999999);
        $this->notes = 'ملاحظات عامة';
        $this->items = [
            [
                'description' => '',
                'quantity' => 1,
                'unit_price' => 1,
            ],
        ];
    }

    public function closeModal()
    {
        $this->show = false;
    }

    public function mount()
    {
        $this->addItem(); // عنصر واحد افتراضي
    }

    public function addItem()
    {
        $this->items[] = [
            'description' => '',
            'quantity' => 1,
            'unit_price' => 0,
        ];
    }

    public function removeItem($index)
    {
        unset($this->items[$index]);
        $this->items = array_values($this->items); // إعادة ترتيب الفهارس
    }

    public function save()
    {
        $this->validate();
        $lastId = PriceOffer::max('id') + 1;

        $offer = PriceOffer::create([
            'offer_number'    => 'ع.س-' . str_pad($lastId, 4, '0', STR_PAD_LEFT),
            'client_name'     => $this->client_name,
            'phone'           => $this->phone,
            'offer_date'      => $this->offer_date,
            'notes'           => $this->notes,
            'discount_value'  => $this->discount_value, // ✅ أضف هذا السطر
            'status'          => 'جديد',
        ]);

        $total = 0;

        foreach ($this->items as $item) {
            $subtotal = $item['quantity'] * $item['unit_price'];
            $total += $subtotal;

            $offer->items()->create([
                'description'  => $item['description'],
                'quantity'     => $item['quantity'],
                'unit_price'   => $item['unit_price'],
                'total_price'  => $subtotal,
            ]);
        }

        $net = $total - $this->discount_value; // ✅ خصم قيمة الخصم من الإجمالي

        $offer->update([
            'total_value' => $total,
            'net_value'   => $net,
        ]);

        $this->dispatch('priceOfferCreated');
        $this->closeModal();
        $this->dispatch('toast', 'تم إنشاء عرض السعر بنجاح', 'success');
    }


    public function resetForm()
    {
        $this->client_name = '';
        $this->phone = '';
        $this->offer_date = now()->format('Y-m-d');
        $this->notes = '';
        $this->items = [];
        $this->addItem();
    }

    public function render()
    {
        return view('livewire.admin.price-offers.create-price-offer-modal');
    }
}
