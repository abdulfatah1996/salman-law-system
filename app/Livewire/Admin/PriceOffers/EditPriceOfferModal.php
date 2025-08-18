<?php

namespace App\Livewire\Admin\PriceOffers;

use Livewire\Component;
use App\Models\PriceOffer;
use App\Models\PriceOfferItem;
use Illuminate\Support\Facades\DB;

class EditPriceOfferModal extends Component
{
    public $show = false;
    public $priceOfferId;
    public $offer;
    public $offer_number;
    public $offer_date;
    public $client_name;
    public $discount_value = 0;
    public $phone;
    public $status = 'pending'; // يمكن أن يكون 'pending', 'accepted', 'rejected'
    public $notes;
    public $items = [];

    protected $rules = [
        'offer_date'   => 'required|date',
        'client_name'  => 'required|string|max:255',
        'discount_value' => 'nullable|numeric|min:0',
        'phone'        => 'nullable|string|max:20',
        'status'       => 'required|string',
        'notes'        => 'nullable|string',
        'offer_number' => 'nullable|string|max:50',
        'items'        => 'required|array|min:1',
        'items.*.description' => 'required|string|max:255',
        'items.*.quantity'    => 'required|numeric|min:1',
        'items.*.unit_price'  => 'required|numeric|min:0',
        'items.*.id'          => 'nullable|exists:price_offer_items,id',
    ];

    protected $messages = [
        'offer_date.required' => 'تاريخ العرض مطلوب.',
        'client_name.required' => 'اسم العميل مطلوب.',
        'status.required' => 'حالة العرض مطلوبة.',
        'offer_number.max' => 'رقم العرض يجب أن لا يتجاوز 50 حرفًا.',
        'notes.max' => 'الملاحظات يجب أن لا تتجاوز 255 حرفًا.',
        'items.required' => 'يجب إضافة عنصر واحد على الأقل.',
        'items.*.description.required' => 'وصف العنصر مطلوب.',
        'items.*.quantity.required' => 'الكمية مطلوبة.',
        'items.*.unit_price.required' => 'سعر الوحدة مطلوب.',
        'items.*.id.exists' => 'العنصر المحدد غير موجود.',
    ];


    public function mount($priceOfferId)
    {
        $this->priceOfferId = $priceOfferId;
    }

    public function openModal()
    {
        $this->offer = PriceOffer::findOrFail($this->priceOfferId);
        $this->offer_number = $this->offer->offer_number;
        $this->offer_date = $this->offer->offer_date;
        $this->client_name = $this->offer->client_name;
        $this->phone = $this->offer->phone;
        $this->status = $this->offer->status;
        $this->notes = $this->offer->notes;
        $this->discount_value = $this->offer->discount_value;
        // ✅ تحميل عناصر عرض السعر
        $this->items = $this->offer->items->map(function ($item) {
            return [
                'id'          => $item->id,
                'description' => $item->description,
                'quantity'    => $item->quantity,
                'unit_price'  => $item->unit_price,
            ];
        })->toArray();

        $this->show = true;
    }

    public function closeModal()
    {
        $this->reset(['show', 'items']);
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
        $this->items = array_values($this->items); // لإعادة الفهرسة
    }

    public function update()
    {
        $this->validate();

        DB::beginTransaction();

        try {
            $total = 0;
            $existingIds = [];

            // تحديث معلومات العرض الأساسية
            $this->offer->offer_date  = $this->offer_date;
            $this->offer->client_name = $this->client_name;
            $this->offer->phone       = $this->phone;
            $this->offer->status      = $this->status;
            $this->offer->notes       = $this->notes;
            $this->offer->discount_value = $this->discount_value; // ✅ تحديث قيمة الخصم

            // تحديث العناصر
            foreach ($this->items as $item) {
                $itemTotal = $item['quantity'] * $item['unit_price'];
                $total += $itemTotal;

                if (isset($item['id'])) {
                    $existing = PriceOfferItem::find($item['id']);
                    if ($existing) {
                        $existing->update([
                            'description' => $item['description'],
                            'quantity'    => $item['quantity'],
                            'unit_price'  => $item['unit_price'],
                            'total'       => $itemTotal,
                        ]);
                        $existingIds[] = $existing->id;
                    }
                } else {
                    $this->offer->items()->create([
                        'description' => $item['description'],
                        'quantity'    => $item['quantity'],
                        'unit_price'  => $item['unit_price'],
                        'total'       => $itemTotal,
                    ]);
                }
            }

            // حذف العناصر المحذوفة
            $this->offer->items()->whereNotIn('id', $existingIds)->delete();

            // تحديث الإجماليات
            $this->offer->total_value = $total;
            $this->offer->net_value   = $total - $this->offer->discount_value;

            $this->offer->save();

            DB::commit();

            $this->dispatch('toast', 'تم تحديث عرض السعر بنجاح.', 'success');
            $this->dispatch('priceOfferUpdated');
            $this->closeModal();
        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatch('toast', 'حدث خطأ أثناء التحديث: ' . $e->getMessage(), 'error');
        }
    }


    public function render()
    {
        return view('livewire.admin.price-offers.edit-price-offer-modal');
    }
}
