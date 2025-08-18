<?php

namespace App\Livewire\Admin\Invoices;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use Livewire\Component;
use Illuminate\Support\Str;

class CreateInvoiceModal extends Component
{
    public $show = false;

    public $invoice_number;
    public $invoice_date;
    public $client_name;
    public $client_phone;
    public $discount = 0;
    public $notes;

    public $items = [];

    protected $rules = [
        'invoice_number' => 'required|string|unique:invoices,invoice_number',
        'invoice_date'   => 'required|date',
        'client_name'    => 'required|string|max:255',
        'client_phone'   => 'nullable|string|max:20',
        'discount'       => 'nullable|numeric|min:0',
        'notes'          => 'nullable|string',
        'items.*.description' => 'required|string',
        'items.*.quantity'    => 'required|integer|min:1',
        'items.*.unit_price'  => 'required|numeric|min:0',
    ];

    protected $validationAttributes = [
        'invoice_number' => 'رقم الفاتورة',
        'invoice_date'   => 'تاريخ الفاتورة',
        'client_name'    => 'اسم العميل',
        'client_phone'   => 'رقم الجوال',
        'discount'       => 'الخصم',
        'notes'          => 'ملاحظات',
        'items.*.description' => 'البيان',
        'items.*.quantity'    => 'الكمية',
        'items.*.unit_price'  => 'سعر الوحدة',
    ];

    public function mount()
    {
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->reset([
            'invoice_number',
            'invoice_date',
            'client_name',
            'client_phone',
            'discount',
            'notes',
            'items',
        ]);
        $this->addItem(); // عنصر افتراضي واحد
    }

    public function openModal()
    {
        $lastId = Invoice::max('id') + 1; // الحصول على آخر ID وزيادته بواحد
        $this->resetForm();
        $this->show = true;
        $this->invoice_date = now()->format('Y-m-d');
        $this->invoice_number = 'ف-' . str_pad($lastId, 4, '0', STR_PAD_LEFT);
        $this->discount = 0;
        $this->client_name = 'عميل رقم ' . rand(1000, 9999);
        $this->client_phone = '00' . rand(100000000, 999999999);
        $this->notes = 'ملاحظات عامة';
        $this->items = [
            [
                'description' => '',
                'quantity' => 1,
                'unit_price' => 0,
            ],
        ];
    }

    public function closeModal()
    {
        $this->show = false;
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
        $this->items = array_values($this->items); // إعادة فهرسة العناصر
    }

    public function getTotalProperty()
    {
        return collect($this->items)->reduce(function ($carry, $item) {
            return $carry + ($item['quantity'] * $item['unit_price']);
        }, 0);
    }

    public function getNetTotalProperty()
    {
        return $this->total - $this->discount;
    }

    public function store()
    {
        $this->validate();

        $invoice = Invoice::create([
            'invoice_number' => $this->invoice_number,
            'invoice_date'   => $this->invoice_date,
            'client_name'    => $this->client_name,
            'client_phone'   => $this->client_phone,
            'discount'       => $this->discount,
            'total'          => $this->total,
            'net_total'      => $this->net_total,
            'notes'          => $this->notes,
        ]);

        foreach ($this->items as $item) {
            $invoice->items()->create([
                'description' => $item['description'],
                'quantity'    => $item['quantity'],
                'unit_price'  => $item['unit_price'],
                'total'       => $item['quantity'] * $item['unit_price'],
            ]);
        }

        $this->dispatch('invoiceCreated');
        $this->dispatch('toast', 'تم حفظ الفاتورة بنجاح', 'success');

        $this->closeModal();
    }

    public function render()
    {
        return view('livewire.admin.invoices.create-invoice-modal', [
            'total' => $this->total,
            'net_total' => $this->net_total,
        ]);
    }
}
