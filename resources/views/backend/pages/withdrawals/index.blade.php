@extends('backend/layouts/app')

@section('title')
    dashboard/withdrawals/index
@endsection()

@section("content")
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="card">
            @include('backend/layouts/includes/withdrawals/backend-pages-withdrawals-index-table')
        </div>
    </div>
    <!-- / Content -->
@endsection()

