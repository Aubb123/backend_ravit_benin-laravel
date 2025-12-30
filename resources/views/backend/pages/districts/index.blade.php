@extends('backend/layouts/app')

@section('title')
    Localités|Districts
@endsection()

@section("content")
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="card">
            @include('backend/layouts/includes/districts/backend-pages-districts-index-table')
        </div>
    </div>
    <!-- / Content -->
@endsection()

