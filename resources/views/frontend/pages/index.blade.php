@extends('frontend/layouts/app')


@section('content')
  <!--hero section start-->
  <section class="hero">
    <div class="hero__wrapper">
      <div class="container">
        <div class="row align-items-lg-center">
          <div class="col-lg-6 order-2 order-lg-1">
            
            <!-- Option 2: Focus sur l'affiliation -->
            
            <h4 class="main-heading color-black">Ravitailles-toi et paies plus tard</h4>
            <p class="paragraph"><span>RaviT<sup></sup></span> te propose des packs alimentaires de qualité à crédit, avec un programme partenaire généreux. Commande, parraine tes proches et profite de récompenses exclusives.</p>
          
            
            <div class="download-buttons">

              <center>
                <a href="https://mobile.ravit.bj/" target="_blank" class="apple-store m-1">
                  <div class="button-content">
                    <h6><span>Aller sur : le site web</span></h6>
                  </div>
                </a>
              </center>

              <br>
                
                <a href="{{ asset(getEnvFolder() . 'others/download/ravit.apk') }}" class="google-play" style="#">
                  <div class="button-content">
                    <h6>
                      <span>TÉLÉCHARGER</span>
                      <div style="display: flex; justify-content: center;">
                        <u>(android)</u>
                      </div>
                    </h6>
                  </div>
                </a>

                <a href="{{ route('download.ios') }}" class="google-play" style="#">
                  <div class="button-content">
                    <h6>
                      <span>TÉLÉCHARGER</span>
                      <div style="display: flex; justify-content: center;">
                        <u>(ios)</u>
                      </div>
                    </h6>
                  </div>
                </a>

              {{--
                <a href="#" class="google-play" style="#">
                  <i class="fab fa-google-play"></i>
                  <div class="button-content">
                    <h6>TÉLÉCHARGER SUR <span>Google Play</span></h6>
                  </div>
                </a>
                <a href="https://mobile.ravit.bj/" target="_blank" class="apple-store">
                  <i class="fab fa-apple"></i>
                  <div class="button-content">
                    <h6>TÉLÉCHARGER SUR <span>App Store</span></h6>
                  </div>
                </a>
              --}}
              
            </div>
          </div>
          <div class="col-lg-6 order-1 order-lg-2">
            <div class="questions-img hero-img">
              <img class="#" src="{{ asset(getEnvFolder() . 'frontend/assets/images/phone-01.png') }}" alt="RaviT App - Packs alimentaires à crédit">
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!--hero section end-->

  <!--feature section start-->
  <section class="feature" id="intro">
    <div class="container">
      <h2 class="section-heading color-black">Découvrez des fonctionnalités qui changent la donne.</h2>
      <div class="row">
        <div class="col-lg-3 col-md-6">
          <div class="feature__box feature__box--1">
            <div class="icon icon-1">
              <i class="fad fa-credit-card"></i>
            </div>
            <div class="feature__box__wrapper">
              <div class="feature__box--content feature__box--content-1">
                <h3>Commandez à crédit</h3>
                <p class="paragraph dark">Profite de ton pack à crédit et paye à ton rythme grâce à notre système de caution intégrée.</p>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-md-6">
          <div class="feature__box feature__box--2">
            <div class="icon icon-2">
              <i class="fad fa-users"></i>
            </div>
            <div class="feature__box__wrapper">
              <div class="feature__box--content feature__box--content-2">
                <h3>Programme ambassadeur</h3>
                <p class="paragraph dark">Parraine tes proches, constitue ton équipe gagne des commissions et lots exclusifs.</p>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-md-6">
          <div class="feature__box feature__box--3">
            <div class="icon icon-3">
              <i class="fad fa-truck"></i>
            </div>
            <div class="feature__box__wrapper">
              <div class="feature__box--content feature__box--content-3">
                <h3>Livraison intelligente</h3>
                <p class="paragraph dark">Bénéficie de livraisons gratuites et suit tes commandes en temps réel.</p>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-md-6">
          <div class="feature__box feature__box--4">
            <div class="icon icon-4">
              <i class="fad fa-chart-line"></i>
            </div>
            <div class="feature__box__wrapper">
              <div class="feature__box--content feature__box--content-4">
                <h3>Suivi des performances</h3>
                <p class="paragraph dark">Consulte tes statistiques, suit l'évolution de ton équipe et optimise tes gains grâce à notre tableau de bord complet.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!--feature section end-->

  <!--video section start-->
  <div class="video" id="video">
    <div class="video__wrapper">
      <div class="container">
        <div class="video__play">
          <button type="button" data-toggle="modal" data-target="#videoModal">
            <i class="fad fa-play"></i>
          </button>
          <div class="modal fade" id="videoModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
              <div class="modal-content">
                <div class="modal-close">
                  <button type="button" data-dismiss="modal" aria-label="Close">
                    <i class="fas fa-times"></i>
                  </button>
                </div>
                <div class="modal-body">
                  <div class="ytdefer yt-video" style="width: 100%; height: 100%;" data-src="2BrCE_zxM0U"></div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="video__background">
          <img src="{{ asset(getEnvFolder() . 'frontend/assets/images/video-bg-1.png') }}" alt="image" class="texture-1">
          <img src="{{ asset(getEnvFolder() . 'frontend/assets/images/video-img.png') }}" alt="image" class="phone">
          <img src="{{ asset(getEnvFolder() . 'frontend/assets/images/video-bg-2.png') }}" alt="image" class="texture-2">
        </div>
      </div>
    </div>
  </div>
  <!--video section end-->

  <!--growth section start-->
  <section class="growth" id="feature">
    <div class="growth__wrapper">
      <div class="container">
        <h2 class="section-heading color-black">Une plateforme qui booste votre réussite alimentaire.</h2>
        <div class="row">
          <div class="col-lg-6">
            <div class="growth__box">
              <div class="icon">
                <i class="fad fa-user-plus"></i>
              </div>
              <div class="content">
                <h3>Inscription Rapide</h3>
                <p class="paragraph dark">Crée ton compte en deux clics et passe ta première commande à crédit immédiatement.</p>
              </div>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="growth__box">
              <div class="icon">
                <i class="fad fa-shopping-basket"></i>
              </div>
              <div class="content">
                <h3>Commandes Flexibles</h3>
                <p class="paragraph dark">Choisis un packs et personalise le. Commande selon tes besoins, avec des options de paiement échelonné.</p>
              </div>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="growth__box">
              <div class="icon">
                <i class="fad fa-users-crown"></i>
              </div>
              <div class="content">
                <h3>Construis ton Équipe</h3>
                <p class="paragraph dark">Invite tes proches, développe ton réseau d'affiliés et crée une équipe solide pour maximiser tes gains.</p>
              </div>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="growth__box">
              <div class="icon">
                <i class="fad fa-gift"></i>
              </div>
              <div class="content">
                <h3>Gagnez des Récompenses</h3>
                <p class="paragraph dark">Profite de notre programme de récompenses et bénéficie d'une commission sur nos bénéfices.</p>
              </div>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="growth__box">
              <div class="icon">
                <i class="fad fa-chart-network"></i>
              </div>
              <div class="content">
                <h3>Suivez Vos Statistiques</h3>
                <p class="paragraph dark">Analyse tes performances, consulte l'évolution de ton équipe et optimise ta stratégie partenaire.</p>
              </div>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="growth__box">
              <div class="icon">
                <i class="fad fa-trophy-alt"></i>
              </div>
              <div class="content">
                <h3>Atteins Tes Objectifs</h3>
                <p class="paragraph dark">Mesure tes résultats, célèbre tes succès et atteins de nouvelles récompenses avec RaviT.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!--growth section end-->

  <!--step section start-->
  <section class="step">
    <div class="step__wrapper">
      <div class="container">
        <h2 class="section-heading color-black">Lancez votre expérience RaviT en quelques clics.</h2>
        <div class="row">
          <div class="col-lg-4">
            <div class="step__box">
              <div class="image">
                <img src="{{ asset(getEnvFolder() . 'frontend/assets/images/phone-03.png') }}" alt="Inscription RaviT">
              </div>
              <div class="content">
                <h3>FACILE DE<span>S'inscrire.</span></h3>
                <p class="paragraph dark">Créez votre compte, constituez votre caution 
                  et commencez vos commandes à crédit dès aujourd'hui.</p>
              </div>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="step__box">
              <div class="image">
                <img src="{{ asset(getEnvFolder() . 'frontend/assets/images/image5.png') }}" alt="Commander sur RaviT">
              </div>
              <div class="content">
                <h3>SIMPLE DE<span>Commander.</span></h3>
                <p class="paragraph dark">Choisissez vos packs alimentaires préférés, 
                  passez commande et profitez du paiement flexible.</p>
              </div>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="step__box">
              <div class="image">
                <img src="{{ asset(getEnvFolder() . 'frontend/assets/images/phone-04.png') }}" alt="Gagner avec RaviT">
              </div>
              <div class="content">
                <h3>PROFITABLE DE<span>Parrainer.</span></h3>
                <p class="paragraph dark">Invitez vos proches, développez votre équipe 
                  et gagnez des récompenses en nature.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!--step section end-->

  <!--client section start-->
  <section class="clients-sec" id="feedback">
    <div class="container">
      <h2 class="section-heading color-black">Découvrez ce que nos clients pensent de RaviT.</h2>
      <div class="testimonial__wrapper">
        <div class="client client-01 active">
          <div class="image">
            <img src="{{ asset(getEnvFolder() . 'frontend/assets/images/testimonial-img-01.png') }}" alt="image">
          </div>
          <div class="testimonial">
            <div class="testimonial__wrapper">
                <p>"Avec RaviT, je ne m'inquiète plus de comment me ravitailler ! Le système de crédit est très pratique et les packs sont toujours de qualité. La livraison gratuite est un vrai plus pour mon budget."</p>
              <h4>— Sènan</h4>
            </div>
          </div>
        </div>
        <div class="client client-02">
          <div class="image">
            <img src="{{ asset(getEnvFolder() . 'frontend/assets/images/testimonial-img-03.png') }}" alt="image">
          </div>
          <div class="testimonial">
            <div class="testimonial__wrapper">
              <p>"Le programme d'affiliation de RaviT m'a permis de gagner des récompenses et du cash tout en faisant découvrir cette super plateforme à mes amis. Service client au top et équipe très réactive !"</p>
              <h4>— Sophie</h4>
            </div>
          </div>
        </div>
        <div class="client client-03">
          <div class="image">
            <img src="{{ asset(getEnvFolder() . 'frontend/assets/images/testimonial-img-02.png') }}" alt="image">
          </div>
          <div class="testimonial">
            <div class="testimonial__wrapper">
                <p>"Utiliser ma première commande comme caution, c'est génial ! RaviT a vraiment révolutionné ma façon de gérer mes repas au quotidien. Plus de stress pour les courses."</p>
              <h4>— Stéphane</h4>
            </div>
          </div>
        </div>
        <div class="client client-04">
          <div class="image">
            <img src="{{ asset(getEnvFolder() . 'frontend/assets/images/testimonial-img-04.png') }}" alt="image">
          </div>
          <div class="testimonial">
            <div class="testimonial__wrapper">
              <p>"Les packs alimentaires RaviT sont variés et délicieux. La possibilité de payer plus tard m'aide énormément dans ma gestion de budget mensuel. Je recommande à 100% !"</p>
              <h4>— AHMED</h4>
            </div>
          </div>
        </div>
      </div>
      <center>
      <div class="#">
          <div class="clients__info">
            <h3>12,500+</h3>
            <p class="paragraph dark">Clients satisfaits dans plusieurs villes nous font confiance pour leurs repas quotidiens.</p>
          </div>
      </div>
      </center>
    </div>
  </section>
  <!--client section end-->

  <!--questions section start-->
  <section class="questions" id="faq">
    <div class="questions__wrapper">
      <div class="container">
        <h2 class="section-heading color-black">Questions fréquemment posées sur RaviT.</h2>
        <div class="row align-items-lg-center">
          <div class="col-lg-6 order-2 order-lg-1">
            <div id="accordion">
              @foreach($faqs as $index => $faq)
                <div class="card" id="card-{{ $index + 1 }}">
                  <div class="card-header" id="heading-{{ $index + 1 }}">
                    <h5 class="mb-0 {{ $index == 0 ? '' : 'hidden' }}">
                      <button class="btn btn-link {{ $index == 0 ? '' : 'collapsed' }}" 
                              data-toggle="collapse" 
                              data-target="#collapse-{{ $index + 1 }}" 
                              aria-expanded="{{ $index == 0 ? 'true' : 'false' }}" 
                              aria-controls="collapse-{{ $index + 1 }}">
                        {{ $faq->title }}
                      </button>
                    </h5>
                  </div>
                  <div id="collapse-{{ $index + 1 }}" 
                      class="collapse {{ $index == 0 ? 'show' : '' }}" 
                      aria-labelledby="heading-{{ $index + 1 }}" 
                      data-parent="#accordion">
                    <div class="card-body">
                      <p class="paragraph">{{ $faq->description }}</p>
                    </div>
                  </div>
                </div>
              @endforeach
            </div>
          </div>
          <div class="col-lg-6 order-1 order-lg-2">
            <div class="questions-img">
              <img src="{{ asset(getEnvFolder() . 'frontend/assets/images/phone-05.png') }}" alt="Application mobile RaviT">
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!--questions section end-->

  <!--pricing section start-->
  <section class="pricing" id="pricing">
    <div class="pricing__wrapper">
      <h2 class="section-heading color-black">Nos packs alimentaires adaptés à vos besoins.</h2>
      <div class="container">
        <div class="row">
          @foreach($packs as $pack)
            <div class="col-lg-4">
              <div class="pricing__single pricing__single-2 bg-danger" >
                <div class="icon">
                  <img class="img-fluid" style="border-radius: 100px;" src="{{ asset(getEnvFolder() . get_firstImg($pack) )}}" alt="">
                </div>
                <h4>{{ $pack->name }}</h4>
                <h4>{{ getPackTotalWeightedSalePrice($pack) }} FCFA</h4>
                <h6> {{ $pack->products->count() }} Produit(s) </h6>
                <div class="list">
                  <ul>
                    @foreach($pack->products->take(3) as $product)
                      <li>{{ $product->name }}</li>
                    @endforeach
                  </ul>
                </div>
                <a href="#download" class="button">
                  <span> COMMANDER <i class="fad fa-long-arrow-right"></i></span>
                </a>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </section>
  <!--pricing section end-->

  <!--screenshot section start-->
  <section class="screenshot" id="preview">
    <div class="screenshot__wrapper">
      <div class="container">
        <div class="screenshot__info">
          <h2 class="section-heading color-black">Aperçu de l'application</h2>
          <div class="screenshot-nav">
            <div class="screenshot-nav-prev"><i class="fad fa-long-arrow-left"></i></div>
            <div class="screenshot-nav-next"><i class="fad fa-long-arrow-right"></i></div>
          </div>
        </div>
      </div>
      <div class="swiper-container screenshot-slider">
        <div class="swiper-wrapper">
          <div class="swiper-slide screenshot-slide">
            <img src="{{ asset(getEnvFolder() . 'frontend/assets/images/phone-01.png') }}" alt="image">
          </div>
          <div class="swiper-slide screenshot-slide">
            <img src="{{ asset(getEnvFolder() . 'frontend/assets/images/phone-02.png') }}" alt="image">
          </div>
          <div class="swiper-slide screenshot-slide">
            <img src="{{ asset(getEnvFolder() . 'frontend/assets/images/phone-04.png') }}" alt="image">
          </div>
          <div class="swiper-slide screenshot-slide">
            <img src="{{ asset(getEnvFolder() . 'frontend/assets/images/phone-05.png') }}" alt="image">
          </div>
        </div>
      </div>
    </div>
  </section>
  <!--screenshot section end-->

  <section class="newsletter" id="download">
    <div class="newsletter__wrapper">
      <div class="container">
        <div class="row align-items-lg-center">
          <div class="col-lg-6">
            <div class="newsletter__info">
              <h2 class="section-heading color-black">Télécharger l'application.</h2>
              <form class="download-buttons d-flex">
                  <a href="#" class="m-1 google-play">
                      <i class="fab fa-google-play"></i>
                      <div class="button-content">
                      <h6>TÉLÉCHARGER SUR <span>Google Play</span></h6>
                      </div>
                  </a>
                  <a href="#" class="apple-store">
                      <i class="m-1 fab fa-apple"></i>
                      <div class="button-content">
                      <h6>TÉLÉCHARGER SUR <span>App Store</span></h6>
                      </div>
                  </a>
              </form>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="newsletter__img">
              <img src="{{ asset(getEnvFolder() . 'frontend/assets/images/newsletter-img.png') }}" alt="image">
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

@endsection
