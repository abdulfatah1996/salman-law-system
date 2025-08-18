@extends('components.layouts.app')

@section('title', 'عرض القضايا القانونية')

@section('content')
    <div class="row">
        <div class="col-12 mx-auto">
            <div class="card shadow-sm border-0">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">
                        <i class="las la-balance-scale"></i> قائمة القضايا القانونية
                    </h3>
                    <a href="{{ route('admin.cases.create') }}" class="btn btn-sm btn-primary fw-bolder">
                        <i class="las la-plus-circle"></i> إضافة قضية جديدة
                    </a>
                </div>
                <div class="card-body">
                    @livewire('admin.legal-cases.case-table')
                </div>
            </div>
        </div>
    </div>
@endsection
