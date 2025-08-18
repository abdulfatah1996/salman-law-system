{{-- resources/views/admin/reports/outstanding-balances.blade.php --}}
@extends('components.layouts.app')

@section('title', 'تقارير الأرصدة المستحقة')

@section('content')
    <div class="row">
        <div class="col-12 mx-auto">
            <div class="card shadow-sm border-0">

                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="card-title mb-0">
                            <i class="ri-file-paper-line"></i> قائمة تقارير الأرصدة المستحقة (رصيد العملاء)
                        </h3>
                        <p class="text-muted mb-0">عرض رصيد كل عميل = مجموع سندات القبض − مجموع سندات الصرف (يشمل العامة والمرتبطة بالقضايا).</p>
                    </div>

                    <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">
                        <i class="las la-home"></i> عودة إلى القائمة الرئيسية
                    </a>
                </div>

                <div class="card-body">
                    @livewire('admin.reports.balances-report-table')
                </div>

            </div>
        </div>
    </div>
@endsection
