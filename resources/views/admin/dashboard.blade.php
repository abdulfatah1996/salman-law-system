@extends('components.layouts.app')

@section('title', 'لوحة التحكم')

@section('content')
    @livewire('admin.dashboard.stats-cards')
    <div class="row">
        <div class="col-xl-4 col-md-6">
            <livewire:admin.dashboard.cases-by-status-chart />
        </div>
        <div class="col-xl-8 col-md-12">
            <livewire:admin.dashboard.top-clients />
        </div>
    </div>

@endsection
