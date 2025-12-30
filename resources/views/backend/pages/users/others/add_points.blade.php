@extends('backend/layouts/app')

@section('title')
    dashboard/users/others/add_points
@endsection()

@section("content")

<!-- Content -->
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <!-- User Sidebar -->
        <div class="col-xl-3 col-lg-4 col-md-4 order-1 order-md-0">
            <!-- Activity Timeline -->
            @include('backend/layouts/includes/users/backend-pages-users-show-aside')
            <!-- /Activity Timeline -->
        </div>
        <!--/ User Sidebar -->

        <!-- User Content -->
        <div class="col-xl-9 col-lg-8 col-md-8 order-0 order-md-1">
            <!-- User Card -->
            <div class="card mb-6">
            
                <h5 class="card-header">Ajout de point à: {{ $user->fullname }}</h5>
                <div class="card-body">
                    <form action="{{ route('backend.users.add-points.store', $user->token) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="points" class="form-label">Points à ajouter</label>
                            <input type="number" class="form-control" id="points" name="points" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Ajouter des points</button>
                    </form>
                </div>

            </div>
            <!-- /User Card -->
        </div>
        <!--/ User Content -->
    </div>
</div>
<!-- / Content -->

@endsection()
