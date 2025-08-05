@extends('layouts.app')

@section('title', 'Service')

@push('style')

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,300;0,400;0,700;1,100&family=Open+Sans:wght@400;600;700&family=Roboto&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/index.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/flags.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/boostrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/slick-master/slick.css') }}">

@endpush






@section('content')

  <section class="service">
    <div class="part_1" id="part_1">
      <div class="filter_container">
        <div class="select">
          <input class="select__input" type="hidden" name="">
          <div class="select__head">Choose continents</div>
          <ul class="select__list" style="display: none;">
              <li class="select__item">Lorem, ipsum.</li>
              <li class="select__item">Amet consectetur.</li>
              <li class="select__item">Dolor sit.</li>
          </ul>
        </div>

        <div class="select">
          <input class="select__input" type="hidden" name="">
          <div class="select__head">Choose countries</div>
          <ul class="select__list" style="display: none;">
              <li class="select__item">Lorem, ipsum.</li>
              <li class="select__item">Amet consectetur.</li>
              <li class="select__item">Dolor sit.</li>
          </ul>
        </div>

        <div class="select">
          <input class="select__input" type="hidden" name="">
          <div class="select__head">Choose type of Services</div>
          <ul class="select__list" style="display: none;">
              <li class="select__item">Lorem, ipsum.</li>
              <li class="select__item">Amet consectetur.</li>
              <li class="select__item">Dolor sit.</li>
          </ul>
        </div>

        <button>Search</button>
        <a href="service.html">Reset</a>
      </div>
    </div>
    <div class="part_2">

      <button class="filter_button" id="filter">Filter <img src="{{ asset('images/Filter.svg') }}" alt=""></button>

      <h1>Worldwide oil portal services</h1>

      <div class="item_container">
        <a href="#">
          <div class="item">
            <img src="images/photo5406857432296172857 (1) 1.png" alt="">
            <p>Equipment repair service</p>
          </div>
        </a>
        <a href="#">
          <div class="item">
            <img src="images/shutterstock_539854030 1.jpg" alt="">
            <p>Equipment repair service</p>
          </div>
        </a>
        <a href="#">
          <div class="item">
            <img src="images/Без названия 2.jpg" alt="">
            <p>Equipment repair service</p>
          </div>
        </a>
      </div>
    </div>
  </section>

@endsection

@push('script')

  <!-- Header Burger Script -->
  <script src="{{ asset('plugins/slick-master/slick.css') }}"></script>
  <!---->

  <script src="{{ asset('plugins/jquery/jquery-3.5.1.slim.min.js') }}"></script>
  <script src="{{ asset('plugins/boostrap/js/bootstrap.min.js') }}"></script>
  <script src="{{ asset('plugins/boostrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('plugins/boostrap/js/popper.min.js') }}"></script>
  <script src="{{ asset('plugins/slick-master/slick.min.js') }}"></script>
  <script src="https://code.jquery.com/jquery-3.4.1.min.js" integrity="sha256-CSXorXvZcTkaix6Yvo6HppcZGetbYMGWSFlBw8HfCJo=" crossorigin="anonymous"></script>

  <script>
    jQuery(($) => {
      $('.select').on('click', '.select__head', function () {
          if ($(this).hasClass('open')) {
              $(this).removeClass('open');
              $(this).next().fadeOut();
          } else {
              $('.select__head').removeClass('open');
              $('.select__list').fadeOut();
              $(this).addClass('open');
              $(this).next().fadeIn();
          }
      });

      $('.select').on('click', '.select__item', function () {
          $('.select__head').removeClass('open');
          $(this).parent().fadeOut();
          $(this).parent().prev().text($(this).text());
          $(this).parent().prev().prev().val($(this).text());
      });

      $(document).click(function (e) {
          if (!$(e.target).closest('.select').length) {
              $('.select__head').removeClass('open');
              $('.select__list').fadeOut();
          }
      });
  });

  $('#filter').on('click', function () {
    $('#part_1').toggleClass('left');
  });

  </script>

@endpush