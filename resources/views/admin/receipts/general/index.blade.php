@extends('components.layouts.app')

@section('title', 'سندات القبض العامة')

@section('content')
    <div class="row">
        <div class="col-12 mx-auto">
            <div class="card shadow-sm border-0">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="card-title mb-0">
                            <i class="ri-wallet-line"></i> قائمة سندات القبض العامة
                        </h3>
                        <p class="text-muted mb-0">عرض جميع سندات القبض العامة المسجلة في النظام.</p>
                    </div>
                    @livewire('admin.receipts.general.create-general-receipt-modal')

                </div>
                <div class="card-body">
                    @livewire('admin.receipts.general.general-receipt-voucher-table')
                </div>
            </div>
        </div>
    </div>
@endsection
