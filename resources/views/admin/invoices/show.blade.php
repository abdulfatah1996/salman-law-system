@extends('components.layouts.app')

@section('title', 'عرض فاتورة')
@section('content')
    <div class="row">
        <div class="col-12 mx-auto">
            <div class="card shadow-sm border-0">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="card-title mb-0">
                            <i class="ri-wallet-line"></i> عرض فاتورة
                        </h3>
                        <p class="text-muted mb-0">عرض جميع تفاصيل الفاتورة.</p>
                    </div>
                    <div>
                        <a href="{{ route('admin.invoices.index') }}" class="btn btn-secondary">
                            <i class="ri-arrow-left-line align-bottom me-1"></i> العودة إلى الفواتير
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <livewire:admin.invoices.invoice-show :invoiceId="$invoiceId" />
                </div>
            </div>
        </div>
    </div>
@endsection
