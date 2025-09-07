<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'CCS Website')</title>

  <!-- Minimal CSS para maaliwalas nang walang build tools -->
  <link rel="stylesheet" href="https://unpkg.com/picocss@latest/css/pico.min.css">
  <style>
    header, footer { padding: 1rem 0; }
    nav a { margin-right: .75rem; }
    .container { max-width: 920px; margin: 0 auto; padding: 1.25rem; }
    .active { text-decoration: underline; }
  </style>
</head>
<body>
  <header class="container">
    <h2>CCS Department</h2>
    <nav>
      <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
      <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About</a>
      <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a>
    </nav>
  </header>

  <main class="container">
    @yield('content')
  </main>

  <footer class="container">
    <small>&copy; {{ date('Y') }} CCS – Simple Laravel Demo</small>
  </footer>
</body>
</html>
