@extends('backend/layouts/app')

@section('title')
    dashboard/faqs/show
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
                                    <h5>{{ $faq->title }}</h5>
                                    <hr class="my-4">

                                    <p class="mb-4">
                                        {!! $faq->description !!}
                                    </p>

                                    <div class="d-flex gap-2">
                                        <form method="POST" id="delete-form-{{$faq->token}}" action="{{ route('backend.faqs.destroy', $faq->token) }}">
                                            @csrf
                                            @method('delete')
                                            <a href="{{ route('backend.faqs.show', $faq->token) }}" class="btn btn-sm btn-warning"><i class="icon-base ri ri-eye-line icon-12px me-1"></i></a>
                                            <a href="{{ route('backend.faqs.edit', $faq->token) }}" class="btn btn-sm btn-success"><i class="icon-base ri ri-pencil-line icon-12px me-1"></i></a>
                                            <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete('{{$faq->token}}', 'Êtes-vous sûr de vouloir supprimer ?')">
                                                <i class="icon-base ri ri-delete-bin-6-line icon-12px me-1"></i>
                                            </button>
                                        </form>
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
                        <label for="defaultInput" class="form-label">État du faq:</label>
                        @if($faq->etat == false)
                            <input type="text" class="form-control" name="label" id="label" value="Faq masqué" disabled>
                        @endif
                        @if($faq->etat == true)
                            <input type="text" class="form-control" name="label" id="label" value="Faq public" disabled>
                        @endif
                    </div>
                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Auteur:</label>
                        <a href="{{ route('backend.users.show', $faq->user->token) }}">
                            <input id="defaultInput" class="form-control" type="text" value="{{ $faq->user->fullname }}">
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
                        <label for="defaultInput" class="form-label">Créer le:</label>
                        <input id="defaultInput" class="form-control" type="text"
                            value="{{ mb_convert_case(\Carbon\Carbon::parse($faq->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, 'UTF-8') }}"
                            disabled>
                    </div>
                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Dernière modification:</label>
                        <input id="defaultInput" class="form-control" type="text"
                            value="{{ mb_convert_case(\Carbon\Carbon::parse($faq->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, 'UTF-8') }}"
                            disabled>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- / Content -->
@endsection()