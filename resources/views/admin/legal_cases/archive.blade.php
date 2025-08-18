@extends('components.layouts.app')

@section('title', 'قائمة القضايا القانونية المؤرشفة')

@section('content')
    <div class="row">
        <div class="col-12 mx-auto">
            <div class="card shadow-sm border-0">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">
                        <i class="las la-balance-scale"></i> قائمة القضايا القانونية المؤرشفة
                    </h3>
                </div>
                <div class="card-body">
                    @livewire('admin.legal-cases.case-archive-table')
                </div>
            </div>
        </div>
    </div>
@endsection
