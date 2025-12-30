@extends('backend/layouts/app')

@section('title')
    dashboard/payment_methods/index
@endsection()

@section("content")
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="card">
            @include('backend/layouts/includes/payment_methods/backend-pages-payment_methods-index-table')
        </div>
    </div>
    <!-- / Content -->
@endsection()

