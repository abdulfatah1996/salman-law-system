{{-- resources/views/admin/settings/index.blade.php --}}
@extends('components.layouts.app')

@section('title', 'إعدادات الحساب')

@section('content')
    <div class="container py-4">
        <h3 class="mb-4">إعدادات الحساب</h3>

        <div class="row g-3">
            <div class="col-md-12">
                <livewire:admin.settings.profile-card />
            </div>
            <div class="col-md-12">
                <livewire:admin.settings.password-card />
            </div>
        </div>
    </div>
@endsection
