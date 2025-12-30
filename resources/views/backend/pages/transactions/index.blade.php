@extends('backend/layouts/app')

@section('title')
    dashboard/transactions/index
@endsection()

@section("content")
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="card">
            @include('backend/layouts/includes/transactions/backend-pages-transactions-index-table')
        </div>
    </div>
    <!-- / Content -->
@endsection()

