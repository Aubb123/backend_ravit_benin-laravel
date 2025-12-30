@extends('backend/layouts/app')

@section('title')
    dashboard/logs/show
@endsection()

@section("content")
<!-- Content -->
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-12 col-lg-12 mb-3">

            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <div class="card academy-content shadow-none border">
                            <div class="card-body pt-3">
                                <div class="container">

                                    <pre class="fs-5">
                                        {{ json_encode($log->data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}
                                    </pre>

                                    <div class="d-flex gap-2">
                                        <a href="{{ route('backend.logs.show', $log) }}" class="btn btn-sm btn-warning">
                                            <i class="icon-base ri ri-eye-line icon-12px me-1"></i>
                                        </a>
                                    </div> <hr>
        
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <h5 class="card-header">Autres informations</h5>
                <hr class="m-0 p-0">
                <div class="card-body">
                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Action:</label>
                        <input id="defaultInput" class="form-control" type="text" value="{{ $log->action }}" disabled>
                    </div>
                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Adresse ip:</label>
                        <input id="defaultInput" class="form-control" type="text" value="{{ $log->ip }}" disabled>
                    </div>
                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Auteur:</label>
                        <a href="{{ route('backend.users.show', $log->user->token) }}">
                            <input id="defaultInput" class="form-control" type="text" value="{{ $log->user->fullname }}">
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <h5 class="card-header">Autres informations</h5>
                <hr class="m-0 p-0">
                <div class="card-body">
                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Type:</label>
                        <input id="defaultInput" class="form-control" type="text" value="{{ $log->type }}" disabled>
                    </div>
                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Créer le:</label>
                        <input id="defaultInput" class="form-control" type="text"
                            value="{{ mb_convert_case(\Carbon\Carbon::parse($log->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, 'UTF-8') }}"
                            disabled>
                    </div>
                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Dernière modification:</label>
                        <input id="defaultInput" class="form-control" type="text"
                            value="{{ mb_convert_case(\Carbon\Carbon::parse($log->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, 'UTF-8') }}"
                            disabled>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- / Content -->
@endsection()