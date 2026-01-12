<!--footer start-->
<footer class="footer">
    <div class="footer__wrapper">
        <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="footer__info">
                    <div class="footer__info--logo">
                        <img style="height: 30px;" src="{{ asset(getEnvFolder() . 'frontend/assets/images/footer-logo.png') }}" alt="image">
                    </div>
                    <div class="footer__info--content">
                    <p class="paragraph dark">RaviT est une plateforme qui révolutionne 
                        votre expérience culinaire en vous offrant des 
                        packs alimentaires de qualité avec un système 
                        de crédit flexible et un programme d'affiliation 
                        avantageux.</p>
                    <div class="social">
                        <ul>
                            <li class="facebook"><a href="https://www.facebook.com/ravit.benin" target="_blank" rel="noopener noreferrer"><i class="fab fa-facebook-f"></i></a></li>
                            <li class="twitter"><a href="https://www.tiktok.com/@ravit.benin" target="_blank" rel="noopener noreferrer"><i class="fab fa-twitter"></i></a></li>
                        </ul>
                    </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="footer__content-wrapper">
                    {{--<div class="footer__list">
                        <ul>
                            <li>Découvrir</li>
                            <li><a href="#about">À propos</a></li>
                            <li><a href="#packs">Nos Packs</a></li>
                            <li><a href="#affiliation">Programme d'Affiliation</a></li>
                            <li><a href="#testimonials">Témoignages</a></li>
                            <li><a href="#how-it-works">Comment ça marche</a></li>
                        </ul>
                    </div>
                    <div class="footer__list">
                        <ul>
                            <li>Support</li>
                            <li><a href="#faq">FAQ</a></li>
                            <li><a href="#privacy">Politique de Confidentialité</a></li>
                            <li><a href="#support">Aide & Support</a></li>
                            <li><a href="#terms">Conditions d'Utilisation</a></li>
                            <li><a href="#contact">Nous Contacter</a></li>
                        </ul>
                    </div>--}}
                    <div class="download-buttons">
                        <h5>Télécharger l'App</h5>
                        <a href="#" class="google-play">
                            <i class="fab fa-google-play"></i>
                            <div class="button-content">
                            <h6>TÉLÉCHARGER SUR <span>Google Play</span></h6>
                            </div>
                        </a>
                        <a href="#" class="apple-store">
                            <i class="fab fa-apple"></i>
                            <div class="button-content">
                            <h6>TÉLÉCHARGER SUR <span>App Store</span></h6>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="footer__copy">
                <h6>&copy; 2025 RaviT - Tous droits réservés</h6> 
                @guest()
                    <a href="{{ route('login') }}" target="_blank" rel="noopener noreferrer">Se connecter</a>
                @endguest
                @auth() 
                    @if(auth()->user()->role_id === 1 || auth()->user()->role_id === 6)
                        <a href="{{ route('backend.index') }}" target="_blank" rel="noopener noreferrer">Dashboard admin</a>
                    @endif
                    @if(auth()->user()->role_id === 5)
                        <a href="{{ route('community.index') }}" target="_blank" rel="noopener noreferrer">Dashboard community</a>
                    @endif
                @endauth
            </div>
        </div>
        </div>
    </div>
</footer>
<!--footer end-->