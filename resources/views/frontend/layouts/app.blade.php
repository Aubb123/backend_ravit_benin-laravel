@include('frontend/layouts/partials/start')

    @include('frontend/layouts/partials/preloader')

    @include('frontend/layouts/partials/header')
    
    @yield('content')

    @include('frontend/layouts/partials/footer')

    <!-- Les messages d'alerte sweetalert2  -->
    @include('backend/layouts/partials/messages')
    <!-- End  -->

@include('frontend/layouts/partials/end')