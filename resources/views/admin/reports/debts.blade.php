@extends('components.layouts.app')

@section('title', 'كشف المديونية')

@section('content')
    <div class="row">
        <div class="col-12 mx-auto">
            <div class="card shadow-sm border-0">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">
                        <i class="ri-file-paper-line"></i> كشف المديونية
                    </h3>
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">
                        <i class="las la-home"></i> عودة إلى القائمة الرئيسية
                    </a>
                </div>
                <div class="card-body">
                    @livewire('admin.reports.debts-report-table')
                </div>
            </div>
        </div>
    </div>
@endsection
