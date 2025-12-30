@extends('backend/layouts/app')

@section('title')
    dashboard/faqs/index
@endsection()

@section("content")
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="card">
            @include('backend/layouts/includes/faqs/backend-pages-faqs-index-table')
        </div>
    </div>
    <!-- / Content -->
@endsection()

