@extends('layouts.app')

@push('style')
    <link rel="stylesheet" href="{{ asset('assets/index.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/log_in.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/flags.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/slick-master/slick.css') }}">
    <!-- header/footer -->
    <link rel="stylesheet" href="{{ asset('assets/main.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/header.css') }}">
    <!-- header/footer -->
@endpush

@section('title', 'Login')

@section('content')
<div class="log_in">
    <div class="container">
      <h1>Log in</h1>

      <div class="row">
        <div class="col-12 col-sm-12 col-md-12 col-lg-5 col-xl-4">
          <div class="log_in_form">
            <div class="container_header_form">
              <p class="header_form underline">Log in</p>
              <a href="{{ route('register') }}" class="header_form">Register</a>
            </div>
            <form class="form_login margin-top-10">
              <p>Email</p>
              <input type="text">
              <p>Password</p>
              <input type="text">
              <p>Confirm Password</p>
              <input type="text">
              <input class="custom_checkbox" type="checkbox" id="remember"><label for="remember">Remember</label>
              <button type="submit">Log in</button>
              <a href="#" class="forgot">Forgot your password?</a>
            </form>
          </div>
        </div>
        <div class="col-12 col-sm-12 col-md-12 col-lg-7 col-xl-8 container-img">
            <img src="{{ asset('images/rhea_ocs_10632654_medium_ds_2500 1.jpg') }}" alt="">
            <img src="{{ asset('images/rhea_ocs_10632654_medium_ds_2500 1-1.jpg') }}" alt="">
            <img src="{{ asset('images/rhea_ocs_10632654_medium_ds_2500 2.jpg') }}" alt="">
            <img src="{{ asset('images/rhea_ocs_10632654_medium_ds_2500 3.jpg') }}" alt="">
        </div>
      </div>
    </div>
</div>
@endsection

@push('script')
    <!-- Header Burger Script -->
    <script src="{{ asset('assets/script.min.js') }}"></script>

    <!-- jQuery (slim version) -->
    <script src="{{ asset('plugins/jquery/jquery-3.5.1.slim.min.js') }}"></script>

    <!-- Bootstrap (optimized load) -->
    <script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Slick Slider -->
    <script src="{{ asset('plugins/slick-master/slick.min.js') }}"></script>
@endpush

