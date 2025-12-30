@extends('backend/layouts/app')

@section('title')
    Devenir investisseurs
@endsection()

@section("content")
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="card">
            @include('backend/layouts/includes/becomeFinanciers/backend-pages-becomeFinanciers-index-table')
        </div>
    </div>
    <!-- / Content -->
@endsection()

