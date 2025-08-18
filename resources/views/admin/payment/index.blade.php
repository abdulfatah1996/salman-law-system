@extends('components.layouts.app')

@section('title', 'عرض سندات الدفع')

@section('content')
    <div class="row">
        <div class="col-12 mx-auto">
            <div class="card shadow-sm border-0">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="card-title mb-0">
                            <i class="ri-wallet-line"></i> قائمة سندات الدفع
                        </h3>
                        <p class="text-muted mb-0">عرض جميع سندات الدفع المسجلة في النظام.</p>
                    </div>
                    @livewire('admin.receipts.payment.create-payment-voucher-modal')
                </div>
                <div class="card-body">
                   @livewire('admin.receipts.payment.payment-voucher-table')
                </div>
            </div>
        </div>
    </div>
@endsection
