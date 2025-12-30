@extends('community/layouts/app')

@section('title')
dashboard/roles/blogs
@endsection()

@section("content")
<!-- Content -->
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-12 col-lg-12 mb-3">

            @include('community/layouts/includes/categories/community-pages-categories-show-navbar')

            <div class="col-lg-12">
                <div class="card">
                    @include('community/layouts/includes/products/community-pages-products-index-table')
                </div>
            </div>
        </div>
    </div>
</div>
<!-- / Content -->
@endsection()