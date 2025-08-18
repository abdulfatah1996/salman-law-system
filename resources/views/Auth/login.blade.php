@extends('components.layouts.guest')

@section('title', 'تسجيل الدخول')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-xl-5">
                {{-- هنا يتم تضمين الكارد الفاخر لتسجيل الدخول --}}
                @livewire('auth.login')
            </div>
        </div>
    </div>
@endsection
