@extends('backend/layouts/app')

@section('title')
    dashboard/free_delivery_days/index
@endsection()

@section("content")
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="card">
            @include('backend/layouts/includes/free_delivery_days/backend-pages-free_delivery_days-index-table')
        </div>
    </div>
    <!-- / Content -->
@endsection()

