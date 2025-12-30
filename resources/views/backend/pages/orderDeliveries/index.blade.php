@extends('backend/layouts/app')

@section('title')
    dashboard/orderDeliverie/index
@endsection()

@section("content")
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="card">
            @include('backend/layouts/includes/orderDeliverie/backend-pages-orderDeliverie-index-table')
        </div>
    </div>
    <!-- / Content -->
@endsection()

