@extends('backend/layouts/app')

@section('title')
    dashboard/replies/index
@endsection()

@section("content")
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="card">
            @include('backend/layouts/includes/replies/backend-pages-replies-index-table')
        </div>
    </div>
    <!-- / Content -->
@endsection()

