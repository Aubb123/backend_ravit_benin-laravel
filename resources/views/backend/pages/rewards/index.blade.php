@extends('backend/layouts/app')

@section('title')
    dashboard/rewards/index
@endsection()

@section("content")
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="card">
            @include('backend/layouts/includes/rewards/backend-pages-rewards-index-table')
        </div>
    </div>
    <!-- / Content -->
@endsection()

