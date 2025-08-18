<?php

namespace App\Livewire\Admin\Receipts\General;

use App\Models\GeneralReceiptVoucher;
use Illuminate\Support\Carbon;
use Livewire\Component;

class EditGeneralReceiptModal extends Component
{
    public $voucherId;
    public $show = false;

    public $receipt_number;
    public $receipt_date;
    public $amount;
    public $payment_method = 'cash'; // cash / bank_transfer / cheque
    public $description;
    public $bank_name;
    public $cheque_number;
    public $from;

    protected $rules = [
        'receipt_date'    => 'required|date',
        'from'            => 'required|string|max:255',
        'amount'          => 'required|numeric|min:0.01',
        'payment_method'  => 'required|in:cash,cheque,bank_transfer',
        'description'     => 'nullable|string|max:255',
        // شرطية حسب طريقة الدفع:
        'bank_name'       => 'nullable|required_if:payment_method,cheque,bank_transfer|string|max:100',
        'cheque_number'   => 'nullable|required_if:payment_method,cheque|string|max:100',
    ];

    protected $messages = [
        'payment_method.in'         => 'طريقة الدفع غير صحيحة.',
        'bank_name.required_if'     => 'اسم البنك مطلوب عند اختيار الشيك أو التحويل.',
        'cheque_number.required_if' => 'رقم الشيك مطلوب عند اختيار الشيك.',
    ];

    public function mount($voucherId)
    {
        $this->voucherId = $voucherId;
        $this->loadVoucher();
    }

    public function loadVoucher()
    {
        $voucher = GeneralReceiptVoucher::findOrFail($this->voucherId);

        // لو فيه قيَم قديمة بالعربي بالمخزن، نحولها إنجليزي مؤقتًا للعرض/التعديل
        $pmMapIn = [
            'نقداً' => 'cash', 'نقدا' => 'cash',
            'تحويل بنكي' => 'bank_transfer', 'تحويل' => 'bank_transfer',
            'شيك' => 'cheque',
        ];

        $this->receipt_number = $voucher->receipt_number;

        $rd = $voucher->receipt_date;
        $this->receipt_date = $rd instanceof Carbon
            ? $rd->format('Y-m-d')
            : ($rd ? date('Y-m-d', strtotime($rd)) : date('Y-m-d'));

        $this->from           = $voucher->received_from;
        $this->amount         = $voucher->amount;

        $storedPm = $voucher->payment_method;
        $this->payment_method = $pmMapIn[$storedPm] ?? $storedPm; // يجب أن تصير cash/cheque/bank_transfer

        $this->description    = $voucher->description;
        $this->bank_name      = $voucher->bank_name;
        $this->cheque_number  = $voucher->cheque_number;
    }

    public function updatedPaymentMethod($value)
    {
        // تنظيف الحقول البنكية عند اختيار نقداً
        if ($value === 'cash') {
            $this->bank_name = null;
            $this->cheque_number = null;
        }
    }

    public function openModal() { $this->show = true; }
    public function closeModal() { $this->show = false; }

    public function update()
    {
        $this->validate();

        $voucher = GeneralReceiptVoucher::findOrFail($this->voucherId);
        $voucher->update([
            'receipt_date'   => $this->receipt_date,
            'received_from'  => $this->from,
            'amount'         => $this->amount,
            'payment_method' => $this->payment_method, // مطابق للـ ENUM
            'description'    => $this->description,
            'bank_name'      => $this->bank_name,
            'cheque_number'  => $this->cheque_number,
        ]);

        $this->dispatch('toast', 'تم تعديل السند بنجاح', 'success');
        $this->closeModal();
        $this->dispatch('general-receipt-voucher-updated');
    }

    public function render()
    {
        return view('livewire.admin.receipts.general.edit-general-receipt-modal');
    }
}
