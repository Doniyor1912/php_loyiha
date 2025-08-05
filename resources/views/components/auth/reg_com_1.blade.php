@extends('layouts.app')

@push('style')
    <link rel="stylesheet" href="{{ asset('assets/index.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/log_in.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/flags.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/boostrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/slick-master/slick.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/intl-tel-input/build/css/intlTelInput.css') }}">
    <!-- header/footer -->
    <link rel="stylesheet" href="{{ asset('assets/main.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/header.css') }}">
    <!-- header/footer -->
@endpush

@section('title','Registration Company')

@section('content')
    <div class="log_in">
        <div class="container">
            <h1>Register</h1>
            <div class="row">
                <div class="col-12 col-sm-12 col-md-12 col-lg-5 col-xl-4">
                    <div class="log_in_form">
                        <div class="container_header_form">
                            <p class="header_form">Log in</p>
                            <a href="#" class="header_form underline">Register</a>
                        </div>
                        <form>
                            <p>Register as</p>
                            <div class="register_as disabled">
                                <div class="block_title">Company<img class="active" src="{{ asset('images/register_as_2.png') }}"><img class="inactive"
                                                                                                                                       src="{{ asset('images/register_as_1.png') }}"></div>
                                <div class="block_body"><a href="{{ route('register') }}">User</a></div>
                            </div>
                            <p>Company name</p>
                            <input type="text">
                            <p>Full name</p>
                            <input type="text">
                            <p>Email</p>
                            <input type="text">
                            <p>Password</p>
                            <input type="text">
                            <p>Phone</p>
                            <input type="text" placeholder="" id="phone">
                            <p>Fax</p>
                            <input type="text">
                            <div class="step">
                                <span class="active_step"></span>
                                <span></span>
                            </div>
                            <button type="submit">Next</button>
                            <a href="#" class="have_account">Do you have an account?</a>
                            <div class="account_container">
                                <a href="#"><div class="account"><img src="{{ asset('images/brands-and-logotypes 1.png') }}" alt="">Google</div></a>
                                <a href="#"><div class="account"><img src="{{ asset('images/facebook (4) 1.png') }}" alt="">Facebook</div></a>
                                <a href="#"><div class="account"><img src="{{ asset('images/linkedin 1.png') }}" alt="">Linkedin</div></a>
                            </div>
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
    <!---->

    <script src="{{ asset('plugins/jquery/jquery-3.5.1.slim.min.js') }}"></script>
    <script src="{{ asset('plugins/boostrap/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('plugins/boostrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('plugins/boostrap/js/popper.min.js') }}"></script>
    <script src="{{ asset('plugins/slick-master/slick.min.js') }}"></script>
    <script src="{{ asset('plugins/intl-tel-input/build/js/intlTelInput.js') }}"></script>

    <script>
        var input = document.querySelector("#phone");
        window.intlTelInput(input, {
            utilsScript: "plugins/intl-tel-input/build/jsutils.js?20",
            preferredCountries: ["ru", "us", "ua"],
        });

        $('.selected-flag').one('click', function () {
            ga('send', 'event', 'demo', 'clicked selected country');
        });
        $('#phone').one('keyup', function () {
            ga('send', 'event', 'demo', 'typed something in input');
        });

        $(document).ready(function(){
            $('.block_title').click(function(){
                $(this).parents('.register_as').toggleClass("active").find('.block_body').slideToggle();
            });
        });
    </script>
@endpush
