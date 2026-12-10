<!DOCTYPE html>
<html lang="{{ ($isInternational ?? false) || request()->query('lang') === 'en' ? 'en' : 'vi' }}">

<head>
  <meta charset="UTF-8">
  <meta name="description" content="VSIR 2027">
  <meta name="keywords" content="VSIR 2027">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>VSIR 2027 - @yield('title', 'HOME')</title>

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css?family=Work+Sans:400,500,600,700,800,900&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css?family=Poppins:400,500,600,700&amp;display=swap" rel="stylesheet">

  <!-- Css Styles -->
  <link rel="stylesheet" href="{{ Storage::url('css/bootstrap.min.css')}}" type="text/css">
  <link rel="stylesheet" href="{{ Storage::url('css/font-awesome.min.css')}}" type="text/css">
  <link rel="stylesheet" href="{{ Storage::url('css/elegant-icons.css')}}" type="text/css">
  <link rel="stylesheet" href="{{ Storage::url('css/owl.carousel.min.css')}}" type="text/css">
  <link rel="stylesheet" href="{{ Storage::url('css/magnific-popup.css')}}" type="text/css">
  <link rel="stylesheet" href="{{ Storage::url('css/slicknav.min.css')}}" type="text/css">
  <link rel="stylesheet" href="{{ Storage::url('css/style.css') }}?v={{ @filemtime(storage_path('app/public/css/style.css')) }}" type="text/css">
  <style>
    @media (min-width: 1036px) {
      .header-section .nav-menu, .header-section .mainmenu { width: 100%; }
      .header-section .mainmenu > ul { display: flex; align-items: center; justify-content: space-between; }
      .header-section .mainmenu > ul > li { margin: 0; }
      .header-section .mainmenu > ul > li > a { padding-left: 4px; padding-right: 4px; }
      .header-section .mainmenu li:focus-within > .dropdown { visibility: visible; opacity: 1; top: 100%; }
    }
  </style>
  @stack('styles')
  @stack('header')
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <link rel="stylesheet" href="{{ asset('css/congress.css') }}?v={{ filemtime(public_path('css/congress.css')) }}">
</head>

<body>
  <!-- Page Preloder -->
  <div id="preloder">
    <div class="loader"></div>
  </div>
  @include('components.header')
  <main id="main-content" class="{{ request()->routeIs('home') ? 'congress-home' : 'congress-page' }}">
    @unless(request()->routeIs('home'))
      <header class="page-heading">
        <div class="page-width">
          <a class="home-link" href="{{ route('home') }}">VSIR 2027</a>
          <h1>@yield('heading', $__env->yieldContent('title'))</h1>
          @hasSection('subtitle')<p>@yield('subtitle')</p>@endif
        </div>
      </header>
      <div class="page-width page-content">
        @yield('content')
      </div>
    @else
      @yield('content')
    @endunless
  </main>
  @include('components.footer')

  <script src="{{ Storage::url('js/jquery-3.3.1.min.js')}}"></script>
  <script src="{{ Storage::url('js/bootstrap.min.js')}}"></script>
  <script src="{{ Storage::url('js/jquery.magnific-popup.min.js')}}"></script>
  <script src="{{ Storage::url('js/jquery.countdown.min.js')}}"></script>
  <script src="{{ Storage::url('js/jquery.slicknav.js')}}"></script>
  <script src="{{ Storage::url('js/owl.carousel.min.js')}}"></script>
  <script src="{{ Storage::url('js/main.js')}}"></script>
  @stack('scripts')
</body>

</html>
