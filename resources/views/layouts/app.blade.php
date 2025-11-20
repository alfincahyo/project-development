<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Project Development Test</title>
  <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('css/main.css') }}">
  @stack('styles')
</head>

<body>
  <header>
    <h1>Project Development Test</h1>
    <nav>
      <a href="/sales">Sales</a>
      <a href="/scan">Barcode</a>
    </nav>
  </header>

  <main>
    @yield('content')
  </main>

  <footer>
    <p>&copy; 2025 Alfin Cahyo Wibisono. All rights reserved.</p>
  </footer>
  <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('js/jquery-3.7.1.min.js') }}"></script>
  <script src="{{ asset('js/sweetalert2.all.min.js') }}"></script>
  <script src="{{ asset('js/html5-qrcode.min.js') }}"></script>
  @stack('scripts')
</body>

</html>