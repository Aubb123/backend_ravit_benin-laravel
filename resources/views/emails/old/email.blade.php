@extends('emails/app')

@section('content')
<section class="blog-details">
    <div class="container">
        <div class="row">

            <div class="sidebar">
                <div class="sidebar__single sidebar__comments">
                    <img src="{{ asset(!\App::environment('local') ? 'public' : '' . 'storage/users/assets/images/logo-two.png')}}" alt="">

                    <div class="sidebar__title"></div>

                    <ul class="sidebar__comments-list list-unstyled">
                        <li>
                            <div class="sidebar__comments-icon">
                                <span class="text-dark icon-chat"></span>
                            </div>
                            <div class="sidebar__comments-text-box">
                                <p>
                                    Nam neque dolor, efficitur in pellentesque eget, elementum at tortor. Pellentesque pharetra tortor venenatis, mollis dolor in, 
                                    fringilla dolor. Cras cursus ligula diam, eu facilisis mauris ornare id. Mauris aliquam, tellus eget mollis iaculis, est lectus 
                                    iaculis turpis, in facilisis diam lorem vel eros. Aenean ut dictum purus, vel sagittis felis
                                </p>
                                <button class="eduact-btn eduact-btn-second">****</button>
                            </div>
                        </li>
                    </ul>

                    <div class="sidebar__title"></div>


                    <div class="row">
                        <div class="col-xl-6 col-lg-7">
                            <a href="#" class="text-secondary"><b>© 2024   Tous droits réservés</b> |</a>
                            <a href="">Conditions d'utilisation</a>
                            <a href="">Politique de confidentialité</a>
                        </div>
                        <div class="col-xl-6 col-lg-7">
                            <div class="blog-details__social ml-4">
                                <a href="https://www.google.com/"><i class="text-dark fab fa-whatsapp"></i></a>
                                <a href="https://www.google.com/"><i class="text-dark fab fa-telegram"></i></a>
                                <a href="https://www.google.com/"><i class="text-dark fab fa-facebook-f"></i></a>
                                <a href="https://www.google.com/"><i class="text-dark fab fa-tiktok"></i></a>
                                <a href="https://www.google.com/"><i class="text-dark fab fa-twitter"></i></a>
                                <a href="https://www.google.com/"><i class="text-dark fab fa-instagram"></i></a>
                                <a href="https://www.google.com/"><i class="text-dark fab fa-youtube"></i></a>
                            </div>
                        </div>
                        <form action="{{ route('users.subscribes.destroy', $email) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm bg-secondary">Se désabonner</button>
                        </form>
                    </div>






                </div>
            </div>
            
        </div>
    </div>
</section>
@endsection()