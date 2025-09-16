<!DOCTYPE html>
<html lang="{{ str_replace('_','-',app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>{{ $title ?? 'Winkcart' }}</title>

  {{-- Google Fonts + Bootstrap 4 --}}
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Varela+Round">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">

  {{-- Custom CSS from public/css --}}
  <link rel="stylesheet" href="{{ asset('css/layout/navbar.css') }}">
  <link rel="stylesheet" href="{{ asset('css/layout/footer.css') }}">
  @stack('styles')
</head>
<body>
  {{-- Navbar --}}
  @include('layouts.partials.navbar')

  {{-- Main content --}}
  <main>
    @yield('content')
  </main>

  {{-- Footer --}}
  @include('layouts.partials.footer')

  {{-- Scripts --}}
  <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"></script>
  @stack('scripts')
</body>
</html>
