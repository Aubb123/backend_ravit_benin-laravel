<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>{{config('app.name')}} - @yield('title')</title>

  <link rel="icon" type="image/png" sizes="16x16" href="{{ asset(getEnvFolder() . 'frontend/assets/favicon/favico-16x16.png') }}">

  <!--stylesheet-->
  <link rel="stylesheet" href="{{ asset(getEnvFolder() . 'frontend/assets/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset(getEnvFolder() . 'frontend/assets/css/all.min.css') }}">
  <link rel="stylesheet" href="{{ asset(getEnvFolder() . 'frontend/assets/css/swiper-bundle.min.css') }}">
  <link rel="stylesheet" href="{{ asset(getEnvFolder() . 'frontend/assets/css/style.css') }}">

  <link rel="stylesheet" href="{{ asset(getEnvFolder() . 'backend/sweetalert2/dist/sweetalert2.min.css')}}">
  <script src="{{ asset(getEnvFolder() . 'backend/sweetalert2/dist/sweetalert2.all.min.js')}}"> </script>
    
  @yield('style')
  
</head>

<body>