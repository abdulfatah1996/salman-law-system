@extends('components.layouts.app')

@section('title', 'عرض القضايا والجلسات')

@section('content')
    <div class="row">
        <div class="col-12 mx-auto">
            <livewire:admin.case-sessions.case-session-table />
        </div>
    </div>
@endsection
