@extends('backend/layouts/app')

@section('title')
    dashboard/orders/deliveries
@endsection()

@section("content")
<!-- Content -->
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-12 col-lg-12 mb-3">

            @include('backend/layouts/includes/orders/backend-pages-orders-show-navbar')

            <div class="col-lg-12">
                <div class="card">
                        @include('backend/layouts/includes/orderDeliverie/backend-pages-orderDeliverie-index-table')
                </div>
            </div>
        </div>
    </div>
</div>
<!-- / Content -->
@endsection()