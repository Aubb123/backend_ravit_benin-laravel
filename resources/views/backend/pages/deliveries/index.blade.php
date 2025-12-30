@extends('backend/layouts/app')

@section('title')
    dashboard/deliveries/index
@endsection()

@section("content")
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="card">
            @include('backend/layouts/includes/deliveries/backend-pages-deliveries-index-table')
        </div>
    </div>
    <!-- / Content -->
@endsection()

