@include('frontend.layouts.partials.start')

@include('frontend.layouts.partials.preloader')

@include('frontend.layouts.partials.header')
    
    @yield('content')

@include('frontend.layouts.partials.footer')

@include('frontend.layouts.partials.end')