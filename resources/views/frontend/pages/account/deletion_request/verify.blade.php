@extends('frontend/layouts/app')

@section('content')

<!--hero section start-->
<section class="hero">
    <div class="hero__wrapper">
        <div class="container">
            <div class="row align-items-lg-center">

                <div class="col-lg-3">

                </div>


                <div class="col-lg-6">

                    <!-- Option 2: Focus sur l'affiliation -->
                    <h4 class="main-heading color-black" style="font-size: 50px;">Code de vérification</h4>

                    <div class="newsletter__info" style="#">
                        <form action="{{ route('frontend.account.deletion.verify.post') }}" method="POST">
                            @csrf
                            @method('POST')

                            @include('messages')
                            @error('otp_code') <div style="color: red;">{{ $message }}</div> @enderror
                            @error('password') <div style="color: red;">{{ $message }}</div> @enderror
                            @error('phone') <div style="color: red;">{{ $message }}</div> @enderror

                            <div class="comment_form">
                                
                                <div>
                                    <input type="otp_code" class="input-field" name="otp_code" value="{{ old('otp_code') }}" placeholder="* * * * * *" required>
                                </div>
                                
                                <div>
                                    <button class="btn btn-lg btn-primary mt-3 w-50 p-3">
                                        Vérifier le code
                                    </button>
                                </div>

                            </div>
                        </form>
                    </div>

                </div>

                <div class="col-lg-3">

                </div>

            </div>
        </div>
</section>
<!--hero section end-->

@endsection