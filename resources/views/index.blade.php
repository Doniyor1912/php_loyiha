
@extends('layouts.app')

@section('title','OIl page')

@push('style')
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,300;0,400;0,700;1,100&family=Open+Sans:wght@400;600;700&family=Roboto&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/index.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/flags.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/boostrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/slick-master/slick.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}">
    <!-- header/footer -->
    <link rel="stylesheet" href="{{ asset('assets/main.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/header.css') }}">
    <!-- header/footer -->
    <!--link rel="stylesheet" href="plugins/slick-master/slick-theme.css"-->
@endpush


@section('content')
    <section id="section-video">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <video autoplay="" loop="" muted="">
                        <source src="{{ asset('images/video/Stigl.mp4') }}" type="video/mp4">
                        <!--source src="/images/video/Stigl.webm" type="video/webm">
                        <source src="/images/video/Stigl.ogv" type="video/ogg"-->
                    </video>
                    <p style="margin-top: -58px; text-align: right; padding-right: 68px; padding-bottom: 18px;">
                        <a class="video-button" href="#" role="button" style="margin-right: 30px;">Download catalog</a>
                        <a class="video-button" href="#" role="button">Download presentation</a>
                    </p>
                </div>
            </div>
        </div>
    </section>
    <section id="product">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h2 class="text-center">New product</h2>
                </div>
                <div class="col-12">
                    <div class="row">
                        <div class="col-12 col-lg-3">
                            <div class="product-card text-center">
                                <img class="img-fluid" src="{{ asset('images/Rectangle.png') }}"/>
                                <div class="product-card-body text-center">
                                    <p>Drilling Rigs - Offshere</p>
                                    <a class="btn btn-outline-primary product-button">Join auction</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-lg-3">
                            <div class="product-card text-center">
                                <img class="img-fluid" src="{{ asset('images/Rectangle.png') }}"/>
                                <div class="product-card-body text-center">
                                    <p>Drilling Rigs - Offshere</p>
                                    <a class="btn btn-outline-primary product-button">Join auction</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-lg-3">
                            <div class="product-card text-center">
                                <img class="img-fluid" src="{{ asset('images/Rectangle.png') }}"/>
                                <div class="product-card-body text-center">
                                    <p>Drilling Rigs - Offshere</p>
                                    <a class="btn btn-outline-primary product-button">Join auction</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-lg-3">
                            <div class="product-card text-center">
                                <img class="img-fluid" src="{{ asset('images/Rectangle.png') }}"/>
                                <div class="product-card-body text-center">
                                    <p>Drilling Rigs - Offshere</p>
                                    <a class="btn btn-outline-primary product-button">Join auction</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section id="slider">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h2 class="text-center">Catalog</h2>
                </div>
                <div class="col-md-12">
                    <div class="catalog_sec">
                        <div class="catalog_slider">
                            <div class="slider_item_wrap">
                                <div class="slider_item">
                                    <div class="slider_item_bgc">
                                        <p class="slider_title">ADAPTER SPOOL 21 1/4” spacerspool</p>
                                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. </p>
                                        <a>Download catalog</a>
                                    </div>
                                </div>
                            </div>
                            <div class="slider_item_wrap">
                                <div class="slider_item">
                                    <div class="slider_item_bgc">
                                        <p class="slider_title">ADAPTER SPOOL 21 1/4” spacerspool</p>
                                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. </p>
                                        <a>Download catalog</a>
                                    </div>
                                </div>
                            </div>
                            <div class="slider_item_wrap">
                                <div class="slider_item">
                                    <div class="slider_item_bgc">
                                        <p class="slider_title">ADAPTER SPOOL 21 1/4” spacerspool</p>
                                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. </p>
                                        <a>Download catalog</a>
                                    </div>
                                </div>
                            </div>
                            <div class="slider_item_wrap">
                                <div class="slider_item">
                                    <div class="slider_item_bgc">
                                        <p class="slider_title">ADAPTER SPOOL 21 1/4” spacerspool</p>
                                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. </p>
                                        <a>Download catalog</a>
                                    </div>
                                </div>
                            </div>
                            <div class="slider_item_wrap">
                                <div class="slider_item">
                                    <div class="slider_item_bgc">
                                        <p class="slider_title">ADAPTER SPOOL 21 1/4” spacerspool</p>
                                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. </p>
                                        <a>Download catalog</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('script')
    <!-- Header Burger Script -->
    <script src="{{ asset('') }}assets/script.min.js"></script>
    <!---->


    <script src="{{ asset('plugins/jquery/jquery-3.5.1.min.js') }}"></script>
    <script src="{{ asset('plugins/boostrap/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('plugins/boostrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('plugins/boostrap/js/popper.min.js') }}"></script>
    <script src="{{ asset('plugins/slick-master/slick.min.js') }}"></script>
    <script src="{{ asset('plugins/fontawesome-free/js/all.min.js') }}"></script>
    <script>
        /*jQuery(document).ready(function(){
            var ButtonStatusIcon = jQuery('.navbar-toggler').attr('aria-expanded');
            jQuery('body').on('click', '#button-toggler', function () {
                var StatusToggler = $(this).attr('aria-expanded');
                if(StatusToggler === 'true'){
                    jQuery('.fa-times').attr('class', 'fa-bars');
                    jQuery('#header-menu').attr('class', '');
                }
                if(StatusToggler === 'false'){
                    jQuery('.fa-bars').attr('class', 'fa-times');
                    jQuery('#header-menu').attr('class', 'header-collapse');
                }
            });
        });*/
        jQuery(document).ready(function () {
            jQuery('body').on('click', '#button-toggler', function () {
                var ButtonStatus = jQuery(this).attr('collapse-status');
                var NavbarStatus = jQuery('#navbar-collapse').attr('collapse-status');
                if( (ButtonStatus == 'false') || (NavbarStatus == 'false') ){
                    jQuery(this).attr('collapse-status', 'true');
                    jQuery('#navbar-collapse').fadeIn(200).attr('collapse-status', 'true');
                    jQuery('.fa-bars').attr('class', 'fa-times');
                }
                if( (ButtonStatus == 'true') || (NavbarStatus == 'true') ){
                    jQuery(this).attr('collapse-status', 'false');
                    jQuery('#navbar-collapse').fadeOut(200).attr('collapse-status', 'false');
                    jQuery('.fa-times').attr('class', 'fa-bars');
                }
            });
        })
    </script>
    <script>
        $(document).ready(function(){
            $('.catalog_slider').slick({
                infinite: true,
                centerMode: true,
                slidesToShow: 2.35,
                slidesToScroll: 1,
                responsive: [
                    {
                        breakpoint: 1000,
                        settings: {
                            slidesToShow: 1,
                        }
                    },
                    {
                        breakpoint: 500,
                        settings: {
                            slidesToShow: 1,
                            centerMode: false,
                        }
                    }
                ]
            });
        });
    </script>

@endpush
