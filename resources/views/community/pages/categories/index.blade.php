@extends('community/layouts/app')

@section('title')
    dashboard/categories/index
@endsection()

@section("content")
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="card">
            @include('community/layouts/includes/categories/community-pages-categories-index-table')
        </div>
    </div>
    <!-- / Content -->
@endsection()

