@extends('backend/layouts/app')

@section('title')
    dashboard/suppliers/products
@endsection()

@section("content")
<!-- Content -->
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-12 col-lg-12 mb-3">

            @include('backend/layouts/includes/suppliers/backend-pages-suppliers-show-navbar')

            <div class="col-lg-12">
                <div class="card">
                    @include('backend/layouts/includes/products/backend-pages-products-index-table')
                </div>
            </div>
        </div>

    </div>
</div>
<!-- / Content -->
@endsection()