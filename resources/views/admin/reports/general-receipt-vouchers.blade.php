@extends('components.layouts.app')

@section('title', 'تقارير سندات القبض العامة')

@section('content')
    <div class="row">
        <div class="col-12 mx-auto">
            <div class="card shadow-sm border-0">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="card-title mb-0">
                            <i class="ri-file-paper-line"></i> قائمة تقارير سندات القبض العامة
                        </h3>
                        <p class="text-muted mb-0">عرض جميع سندات القبض العامة المسجلة في النظام.</p>
                    </div>
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">
                        <i class="las la-home"></i> عودة إلى القائمة الرئيسية
                    </a>
                </div>
                <div class="card-body">
                    @livewire('admin.reports.general-receipt-voucher-report-table')
                </div>
            </div>
        </div>
    </div>
@endsection
