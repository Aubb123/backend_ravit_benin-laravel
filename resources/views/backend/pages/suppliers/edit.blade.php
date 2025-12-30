@extends('backend/layouts/app')

@section('title')
    dashboard/suppliers/edit
@endsection()

@section('style')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@25.3.1/build/css/intlTelInput.css">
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
                        <form action="{{ route('backend.suppliers.update', $supplier->token) }}" method="POST" enctype="multipart/form-data" >
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-md-6">   
                                    <div class="form-floating form-floating-outline mb-6">
                                        <input class="form-control" id="name" name="name" type="text" placeholder="Exemple: AgroBénin SARL, TropicFood Distribution..." value="{{ old('name', $supplier->name) }}" required>
                                        <label for="name">Nom du fournisseur</label>
                                        @error('name') <div class="text-danger">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="form-floating form-floating-outline mb-6">
                                        <input class="form-control" id="email" name="email" placeholder="exemple@gmail.com" value="{{ old('email', $supplier->email) }}" type="email">
                                        <label for="email">Email (nullable)</label>
                                        @error('email') <div class="text-danger">{{ $message }}</div> @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">   
                                    <div class="form-floating form-floating-outline mb-6">
                                        <b for="phone" class="form-label">Numéro</b>
                                        <input type="tel" id="phone" name="phone" class="form-control" value="{{ old('phone', $supplier->phone) }}" required>
                                        <input type="hidden" name="country_code" id="country_code" value="{{ old('country_code', '') }}">
                                        <input type="hidden" name="full_phone" id="full_phone" value="{{ old('full_phone', '') }}">
                                        <input type="hidden" name="dial_code" id="dial_code" value="{{ old('dial_code', '') }}">
                                        @error('phone') <div class="text-danger">{{ $message }}</div> @enderror
                                        @error('full_phone') <div class="text-danger">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="form-floating form-floating-outline mb-6">
                                        <input class="form-control" id="address" name="address" type="text" placeholder="Ex: Porto-Novo, Bénin ... Cotonou, quartier Zogbo etc..." value="{{ old('address', $supplier->address) }}" required>
                                        <label for="address">Adresse du fournisseur</label>
                                        @error('address') <div class="text-danger">{{ $message }}</div> @enderror
                                    </div>
                                </div>
                                <div class="col-md-12">   
                                    <div class="form-floating form-floating-outline mb-6">
                                        <textarea class="form-control" name="notes" id="notes" cols="300" rows="10" style="height: 200px;">{{ old('notes', $supplier->notes) }}</textarea>
                                        <label for="notes">Notes (nullable)</label>
                                        @error('notes') <div class="text-danger">{{ $message }}</div> @enderror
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

@section('script')
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@25.3.1/build/js/intlTelInput.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const input = document.querySelector("#phone");
            
            // Version simple sans utils
            const iti = window.intlTelInput(input, {
                autoPlaceholder: "polite",
                separateDialCode: false
            });

            function updateHiddenFields() {
                const selectedCountryData = iti.getSelectedCountryData();
                const phoneValue = input.value.trim();
                
                if (selectedCountryData && selectedCountryData.iso2) {
                    document.getElementById('country_code').value = selectedCountryData.iso2;
                    document.getElementById('dial_code').value = selectedCountryData.dialCode;
                    
                    // Construction manuelle du numéro complet
                    if (phoneValue) {
                        const fullPhone = phoneValue.startsWith('+') ? 
                            phoneValue : 
                            '+' + selectedCountryData.dialCode + phoneValue.replace(/^0+/, '');
                        document.getElementById('full_phone').value = fullPhone;
                    }
                    
                    console.log('Données mises à jour:', {
                        country: selectedCountryData.iso2,
                        dialCode: selectedCountryData.dialCode,
                        fullPhone: document.getElementById('full_phone').value
                    });
                }
            }

            // Événements
            input.addEventListener('countrychange', updateHiddenFields);
            input.addEventListener('input', updateHiddenFields);
            input.addEventListener('blur', updateHiddenFields);

            // Validation avant soumission
            const form = input.closest('form');
            if (form) {
                form.addEventListener('submit', function(e) {
                    updateHiddenFields();
                    
                    if (!document.getElementById('country_code').value) {
                        e.preventDefault();
                        alert('Veuillez sélectionner un pays');
                        return false;
                    }
                });
            }
        });
    </script>
@endsection()