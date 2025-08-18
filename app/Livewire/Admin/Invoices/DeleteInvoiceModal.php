<?php

namespace App\Livewire\Admin\Invoices;

use Livewire\Component;
use App\Models\Invoice;

class DeleteInvoiceModal extends Component
{
    public $show = false;
    public $invoiceId;
    public $payment_number;
    public $amount;

    // لا نستخدم mount مع معطيات لتجنب خطأ الحقن

    // تفتح المودال مع تعيين بيانات السند
    public function openModal($invoiceId)
    {
        $this->invoiceId = $invoiceId;

        $invoice = Invoice::find($invoiceId);

        if ($invoice) {
            $this->payment_number = $invoice->invoice_number; // أو رقم السند حسب قاعدة بياناتك
            $this->amount = $invoice->net_total; // أو المبلغ المناسب
        } else {
            $this->payment_number = '';
            $this->amount = 0;
        }

        $this->show = true;
    }

    public function closeModal()
    {
        $this->reset(['show', 'invoiceId', 'payment_number', 'amount']);
    }

    public function delete()
    {
        $invoice = Invoice::find($this->invoiceId);

        if (!$invoice) {
            $this->dispatch('toast', 'السند غير موجود', 'warning');
            return;
        }

        $invoice->items()->delete(); // حذف العناصر المرتبطة
        $invoice->delete();           // حذف السند

        $this->dispatch('toast', 'تم حذف السند بنجاح', 'success');
        $this->dispatch('invoiceDeleted'); // يمكنك استخدام هذا الحدث لتحديث قائمة الفواتير

        $this->closeModal();
    }

    public function render()
    {
        return view('livewire.admin.invoices.delete-invoice-modal');
    }
}
