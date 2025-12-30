@extends('backend/layouts/app')

@section('title')
    Liste des marchands - dashboard
@endsection()

@section("content")
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="card">
            @include('backend/layouts/includes/merchants/backend-pages-merchants-index-table')
        </div>
    </div>
    <!-- / Content -->
@endsection()

