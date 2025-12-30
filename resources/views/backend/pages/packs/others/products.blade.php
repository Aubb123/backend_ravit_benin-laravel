@extends('backend/layouts/app')

@section('title')
    dashboard/packs/products
@endsection()

@section("content")
<!-- Content -->
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-12 col-lg-12 mb-3">

            @include('backend/layouts/includes/packs/backend-pages-packs-show-navbar')

            <div class="col-lg-12">
                <div class="card">

                    @include('backend/layouts/includes/packs/backend-pages-packs-products-table_products')

                </div>
            </div>

            <div class="col-lg-12 mt-3">
                <div class="card">
                    @include('backend/layouts/includes/products/backend-pages-products-index-table')
                </div>
            </div>
        </div>
    </div>
</div>
<!-- / Content -->
@endsection()