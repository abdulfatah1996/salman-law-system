@extends('components.layouts.app')

@section('title', 'تعديل القضية')

@section('content')
    <div class="row">
        <div class="col-10 mx-auto">
            <div class="card shadow-sm border-0">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">✏️ تعديل بيانات القضية</h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.cases.index') }}" class="btn btn-sm btn-primary fw-bolder">
                            <i class="ri-speed-fill me-1"></i>
                            العودة إلى قائمة القضايا
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @livewire('admin.legal-cases.edit-case-form', ['caseId' => $id])
                </div>
            </div>
        </div>
    </div>
@endsection
