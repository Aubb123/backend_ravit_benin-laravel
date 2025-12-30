@extends('backend/layouts/app')

@section('title')
    dashboard/orders/edit
@endsection()

@section("content")
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row g-6">
            <!-- Gamification Card -->
            <div class="col-md-12 col-xxl-12">
                <div class="card">
                    <h5 class="card-header">Formulaire de modification</h5> <hr class="m-0 p-0">
                    <div class="card-body demo-vertical-spacing demo-only-element">
                        <form action="{{ route('backend.orders.update_payment_status', $order->token) }}" method="POST" enctype="multipart/form-data" >
                            @csrf
                            @method('put')
                            <div class="row">
                                <div class="col-md-6">   
                                    <div class="form-floating form-floating-outline mb-6">
                                        <input class="form-control" id="token" type="text" placeholder="#" value="{{ old('token', $order->token) }}" disabled>
                                        <label for="token">Commande</label>
                                        @error('token') <div class="text-danger">{{ $message }}</div> @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">   
                                    <div class="form-floating form-floating-outline mb-6">
                                        <select class="form-control" name="payment_status" id="payment_status" required>
                                            <option value=""></option>
                                            <option class="text-secondary" value="pending" {{ old('payment_status', $order->payment_status) == 'pending' ? 'selected' : '' }}>En attente</option>
                                            <option class="text-secondary" value="paid" {{ old('payment_status', $order->payment_status) == 'paid' ? 'selected' : '' }}>Payé</option>
                                        </select>                                        
                                        <label for="payment_status">Statut du paiement</label>
                                        @error('payment_status') <div class="text-danger">{{ $message }}</div> @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row justify-content-end">
                                <div class="col-sm-12">
                                    <button type="submit" class="btn btn-primary waves-effect waves-light">Sauvegarder</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card mt-3">
                    <h5 class="card-header">Formulaire de modification</h5> <hr class="m-0 p-0">
                    <div class="card-body demo-vertical-spacing demo-only-element">
                        <form action="{{ route('backend.orders.update', $order->token) }}" method="POST" enctype="multipart/form-data" >
                            @csrf
                            @method('put')
                            <div class="row">
                                <div class="col-md-6">   
                                    <div class="form-floating form-floating-outline mb-6">
                                        <input class="form-control" id="token" type="text" placeholder="#" value="{{ old('token', $order->token) }}" disabled>
                                        <label for="token">Commande</label>
                                        @error('token') <div class="text-danger">{{ $message }}</div> @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">   
                                    <div class="form-floating form-floating-outline mb-6">
                                        <select class="form-control" name="order_status" id="order_status" required>
                                            <option value=""></option>
                                            <option class="text-secondary" value="pending" {{ old('order_status', $order->order_status) == 'pending' ? 'selected' : '' }}>En attente</option>
                                            <option class="text-secondary" value="processing_in_progress" {{ old('order_status', $order->order_status) == 'processing_in_progress' ? 'selected' : '' }}>Traitement en cours</option>
                                            <option class="text-secondary" value="processing_completed" {{ old('order_status', $order->order_status) == 'processing_completed' ? 'selected' : '' }}>Traitement terminé</option>
                                            <option class="text-secondary" value="delivery_in_progress" {{ old('order_status', $order->order_status) == 'delivery_in_progress' ? 'selected' : '' }}>Livraison en cours</option>
                                            <option class="text-secondary" value="delivered" {{ old('order_status', $order->order_status) == 'delivered' ? 'selected' : '' }}>Livré</option>
                                        </select>                                        
                                        <label for="order_status">Statut de la commande</label>
                                        @error('order_status') <div class="text-danger">{{ $message }}</div> @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row justify-content-end">
                                <div class="col-sm-12">
                                    <button type="submit" class="btn btn-primary waves-effect waves-light">Sauvegarder</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!--/ Gamification Card -->
        </div>
    </div>
    <!-- / Content -->
@endsection()