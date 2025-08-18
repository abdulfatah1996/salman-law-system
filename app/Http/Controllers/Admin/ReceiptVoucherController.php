<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ReceiptVoucher;
use App\Models\GeneralReceiptVoucher;

class ReceiptVoucherController extends Controller
{
    public function ReceiptVoucher()
    {
        return view('admin.receipts.index');
    }

    public function GeneralReceiptVoucher()
    {
        return view('admin.receipts.general.index');
    }

    public function paymentVouchers()
    {
        return view('admin.payment.index');
    }

    public function GeneralPaymentVouchers()
    {
        return view('admin.payment.general.index');
    }


    public function PriceOfferTable()
    {
        return view('admin.price.offer.index');
    }


    public function Alarms()
    {
        return view('admin.alarms.index');
    }

    public function Invoice()
    {
        return view('admin.invoices.index');
    }
    public function InvoiceShow($invoiceId)
    {
        return view('admin.invoices.show', ['invoiceId' => $invoiceId]);
    }
}
