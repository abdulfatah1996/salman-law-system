<?php

namespace App\Livewire\Admin\Invoices;

use App\Models\Invoice;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class EditInvoiceModal extends Component
{
    public $show = false;

    // Invoice fields
    public $invoice_id;
    public $invoice_number;
    public $invoice_date;   // string Y-m-d للـ input date
    public $client_name;
    public $client_phone;
    public $discount = 0;
    public $notes;
    public $items = [];

    protected $rules = [
        'invoice_number' => 'required|string|max:50',
        'invoice_date'   => 'required|date',
        'client_name'    => 'required|string|max:255',
        'client_phone'   => 'nullable|string|max:20',
        'discount'       => 'nullable|numeric|min:0',
        'notes'          => 'nullable|string',
        'items'          => 'required|array|min:1',
        'items.*.description' => 'required|string|max:255',
        'items.*.quantity'    => 'required|numeric|min:1',
        'items.*.unit_price'  => 'required|numeric|min:0',
        'items.*.id'          => 'nullable|exists:invoice_items,id',
    ];

    // ✅ استقبل المعرّف من الزر
    public function openModal($id)
    {
        $this->resetErrorBag();
        $this->resetValidation();

        $this->invoice_id = $id;

        $invoice = Invoice::with('items')->findOrFail($this->invoice_id);

        $this->invoice_number = $invoice->invoice_number;
        // ✅ صيغة تناسب <input type="date">
        $this->invoice_date   = optional($invoice->invoice_date)->format('Y-m-d');
        $this->client_name    = $invoice->client_name;
        $this->client_phone   = $invoice->client_phone;
        $this->discount       = $invoice->discount;
        $this->notes          = $invoice->notes;

        $this->items = $invoice->items->map(fn($item) => [
            'id'          => $item->id,
            'description' => $item->description,
            'quantity'    => $item->quantity,
            'unit_price'  => $item->unit_price,
        ])->toArray();

        $this->show = true;
    }

    public function closeModal()
    {
        $this->reset(['show']);
        // لا نصفر العناصر نهائياً إلا لو بدك: $this->reset(['items']);
    }

    public function addItem()
    {
        $this->items[] = [
            'description' => '',
            'quantity'    => 1,
            'unit_price'  => 0,
        ];
    }

    public function removeItem($index)
    {
        unset($this->items[$index]);
        $this->items = array_values($this->items);
    }
    public function update()
    {
        $this->validate();

        DB::beginTransaction();

        try {
            $invoice = Invoice::with('items')->findOrFail($this->invoice_id);

            $invoice->update([
                'invoice_number' => $this->invoice_number,
                'invoice_date'   => $this->invoice_date,
                'client_name'    => $this->client_name,
                'client_phone'   => $this->client_phone,
                'discount'       => $this->discount ?? 0,
                'notes'          => $this->notes,
            ]);

            $total   = 0;
            $keepIds = []; // 👈 نجمع هنا كل العناصر التي ينبغي أن تبقى

            foreach ($this->items as $item) {
                $qty   = (float) ($item['quantity']   ?? 0);
                $price = (float) ($item['unit_price'] ?? 0);
                $line  = $qty * $price;
                $total += $line;

                if (!empty($item['id'])) {
                    // عنصر موجود مسبقاً
                    $existing = $invoice->items()->find($item['id']);
                    if ($existing) {
                        $existing->update([
                            'description' => $item['description'],
                            'quantity'    => $qty,
                            'unit_price'  => $price,
                            'total'       => $line,
                        ]);
                        $keepIds[] = $existing->id; // 👈 مهم
                    }
                } else {
                    // عنصر جديد
                    $created = $invoice->items()->create([
                        'description' => $item['description'],
                        'quantity'    => $qty,
                        'unit_price'  => $price,
                        'total'       => $line,
                    ]);
                    $keepIds[] = $created->id; // 👈 مهم
                }
            }

            // احذف فقط ما لم يعد موجوداً في النموذج
            $invoice->items()->whereNotIn('id', $keepIds)->delete();

            $invoice->update([
                'total'     => $total,
                'net_total' => max($total - (float) $invoice->discount, 0),
            ]);

            DB::commit();

            $this->dispatch('toast', 'تم تحديث الفاتورة بنجاح', 'success');
            $this->dispatch('invoiceUpdated');
            $this->closeModal();
        } catch (\Throwable $e) {
            DB::rollBack();
            $this->dispatch('toast', 'حدث خطأ: ' . $e->getMessage(), 'danger');
        }
    }


    public function render()
    {
        return view('livewire.admin.invoices.edit-invoice-modal');
    }
}
