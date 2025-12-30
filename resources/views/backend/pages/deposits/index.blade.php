@extends('backend/layouts/app')

@section('title')
    dashboard/deposits/index
@endsection()

@section("content")
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="card">
            @include('backend/layouts/includes/deposits/backend-pages-deposits-index-table')
        </div>
    </div>
    <!-- / Content -->
@endsection()

