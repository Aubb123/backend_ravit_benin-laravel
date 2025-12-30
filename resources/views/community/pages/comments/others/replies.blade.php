@extends('community/layouts/app')

@section('title')
    dashboard/blogs/show
@endsection()

@section("content")
<!-- Content -->
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-12 col-lg-12 mb-3">

            @include('community/layouts/includes/comments/community-pages-comments-show-navbar')

            <div class="col-lg-12">
                <div class="card">
                    @include('community/layouts/includes/replies/community-pages-replies-index-table')
                </div>
            </div>
        </div>
    </div>
</div>
<!-- / Content -->
@endsection()