@extends('components.layouts.app')

@section('title', 'عرض عروض الأسعار')

@section('content')
    <div class="row">
        <div class="col-12 mx-auto">
            <div class="card shadow-sm border-0">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="card-title mb-0">
                            <i class="ri-wallet-line"></i> قائمة عروض الأسعار
                        </h3>
                        <p class="text-muted mb-0">عرض جميع عروض الأسعار المسجلة في النظام.</p>
                    </div>
                    <livewire:admin.price-offers.create-price-offer-modal />


                </div>
                <div class="card-body">
                    <livewire:admin.price-offers.price-offer-table />
                </div>
            </div>
        </div>
    </div>
@endsection
