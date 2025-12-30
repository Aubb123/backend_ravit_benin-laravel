@extends('backend/layouts/app')

@section('title')
    dashboard/packs/index
@endsection()

@section("content")
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="card">
            @include('backend/layouts/includes/packs/backend-pages-packs-index-table')
        </div>
    </div>
    <!-- / Content -->
@endsection()

