@extends('backend/layouts/app')

@section('title')
    dashboard/products/index
@endsection()

@section("content")
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="card">
            @include('backend/layouts/includes/products/backend-pages-products-index-table')
        </div>
    </div>
    <!-- / Content -->
@endsection()

