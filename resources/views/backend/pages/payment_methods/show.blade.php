@extends('backend/layouts/app')

@section('title')
    dashboard/payment_methods/show
@endsection()

@section("content")
<!-- Content -->
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-12 col-lg-12 mb-3">

            @include('backend/layouts/includes/payment_methods/backend-pages-payment_methods-show-navbar')

            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <div class="card academy-content shadow-none border">
                            <div class="card-body pt-3">
                                <div class="container">
                                    <h5>{{ $payment_method->name }}</h5>
                                    <hr class="my-4">

                                    <p class="mb-4">
                                        {!! $payment_method->description !!}
                                    </p>

                                    <div class="d-flex gap-2">
                                        <form method="POST" id="delete-form-{{$payment_method->token}}" action="{{ route('backend.payment_methods.destroy', $payment_method->token) }}">
                                            @csrf
                                            @method('delete')
                                            <a href="{{ route('backend.payment_methods.show', $payment_method->token) }}" class="btn btn-sm btn-warning"><i class="icon-base ri ri-eye-line icon-12px me-1"></i></a>
                                            <a href="{{ route('backend.payment_methods.edit', $payment_method->token) }}" class="btn btn-sm btn-success"><i class="icon-base ri ri-pencil-line icon-12px me-1"></i></a>
                                            <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete('{{$payment_method->token}}', 'Êtes-vous sûr de vouloir supprimer cette méthode ?')">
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
                        <label for="defaultInput" class="form-label">Actif ?:</label>
                        @if($payment_method->is_active == false)
                            <input type="text" class="form-control" name="label" id="label" value="Inactif" disabled>
                        @endif
                        @if($payment_method->is_active == true)
                            <input type="text" class="form-control" name="label" id="label" value="Actif" disabled>
                        @endif
                    </div>
                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Transaction(s):</label>
                        <a href="{{ route('backend.payment_methods.transactions', $payment_method->token) }}">
                            <input id="defaultInput" class="form-control" type="text" value="{{$payment_method->transactions ? $payment_method->transactions->count() : 0}}">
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
                        <input id="defaultInput" class="form-control" type="text" value="{{ mb_convert_case(\Carbon\Carbon::parse($payment_method->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, 'UTF-8') }}"disabled>
                    </div>
                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Dernière modification:</label>
                        <input id="defaultInput" class="form-control" type="text" value="{{ mb_convert_case(\Carbon\Carbon::parse($payment_method->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, 'UTF-8') }}" disabled>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- / Content -->
@endsection()