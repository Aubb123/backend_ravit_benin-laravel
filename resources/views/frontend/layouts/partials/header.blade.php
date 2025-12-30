    <!--header section start-->
    <header class="header header-1">
        <div class="container">
        <div class="header__wrapper">
            <div class="header__logo">
            <a href="{{ route('frontend.index') }}">
                <img style="height: 30px;" src="{{ asset(getEnvFolder() . 'frontend/assets/images/footer-logo.png') }}" alt="logo">
            </a>
            </div>
            <div class="header__nav">
            <ul class="header__nav-primary">
                <li><a href="{{ route('frontend.index') }}"><i class="fad fa-home-alt"></i></a></li>
                <li><a href="{{ route('frontend.index') }}">Accueil</a></li>
                <li><a href="#video">Vidéo</a></li>
                <li><a href="#feature">Fonctionnalités</a></li>
                <li><a href="#feedback">Témoignages</a></li>
                <li><a href="#faq">FAQs</a></li>
                <li><a href="#pricing">Packs</a></li>
                <li><a href="#download">Télécharger</a></li>
            </ul>
            <span><i class="fas fa-times"></i></span>
            </div>
            <div class="header__bars">
            <div class="header__bars-bar header__bars-bar-1"></div>
            <div class="header__bars-bar header__bars-bar-2"></div>
            <div class="header__bars-bar header__bars-bar-3"></div>
            </div>
        </div>
        </div>
    </header>
    <!--header section end-->