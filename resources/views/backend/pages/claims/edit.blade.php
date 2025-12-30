@extends('backend/layouts/app')

@section('title')
    dashboard/claims/edit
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
                        <form action="{{ route('backend.claims.update', $claim->token) }}" method="POST" enctype="multipart/form-data" >
                            @csrf
                            @method('put')
                            <div class="row">
                                
                                <div class="col-md-6">   
                                    <div class="form-floating form-floating-outline mb-6">
                                        <select class="form-control" name="status" id="status" required>
                                            <option selected></option>
                                            <option class="text-secondary" value="rejected" {{ old('status', $claim->status) == 'rejected' ? 'selected' : '' }}>Rejeté</option>
                                            <option class="text-secondary" value="accepted" {{ old('status', $claim->status) == 'accepted' ? 'selected' : '' }}>Acepté</option>
                                            <option class="text-secondary" value="completed" {{ old('status', $claim->status) == 'completed' ? 'selected' : '' }}>Terminé</option>
                                        </select>                                        
                                        <label for="status">Statut</label>
                                        @error('status') <div class="text-danger">{{ $message }}</div> @enderror
                                    </div>
                                </div>
                                <div class="form-floating form-floating-outline mb-6">
                                    <textarea class="form-control" name="answerBureau" id="description" cols="30" rows="10" style="height: 250px;">{{ $claim->answerBureau }}</textarea>
                                    <label for="answerBureau">Réponse du bureau</label>
                                    @error('answerBureau') <div class="text-danger">{{ $message }}</div> @enderror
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
