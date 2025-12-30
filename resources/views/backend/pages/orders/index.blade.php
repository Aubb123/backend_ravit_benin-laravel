@extends('backend/layouts/app')

@section('title')
    dashboard/orders/index
@endsection()

@section("content")
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="card">
            @include('backend/layouts/includes/orders/backend-pages-orders-index-table')
        </div>
    </div>
    <!-- / Content -->
@endsection()

