@php $rich = request()->routeIs('login', 'register'); @endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Echo-Map</title>
<link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Cpath fill='%23f28a6a' d='M12 2a8 8 0 0 0-8 8c0 5 8 12 8 12s8-7 8-12a8 8 0 0 0-8-8Zm0 11a3 3 0 1 1 0-6 3 3 0 0 1 0 6Z'/%3E%3C/svg%3E">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=DM+Serif+Display:ital@0;1&display=swap" rel="stylesheet">
@vite(['resources/css/app.css', 'resources/js/app.js'])
<link rel="stylesheet" href="{{ asset('css/echomap-pages.css') }}">
<link rel="stylesheet" href="{{ asset('css/echomap-auth.css') }}?v={{ filemtime(public_path('css/echomap-auth.css')) }}">
</head>
<body class="au-body {{ $rich ? '' : 'em-scope' }}">
<div class="au">
  <aside class="au-art" aria-hidden="false">
    <svg class="au-topo" viewBox="0 0 600 600" preserveAspectRatio="xMidYMid slice" aria-hidden="true" focusable="false">
      <defs><path id="au-c" d="M300 90 C380 80 470 130 500 210 C530 290 500 390 430 450 C360 510 260 520 190 470 C120 420 90 330 110 250 C130 170 220 100 300 90 Z"/></defs>
      <g fill="none" stroke="#2c342e" stroke-width="1" vector-effect="non-scaling-stroke">
        <use href="#au-c" transform="translate(300 300) scale(1.3) rotate(-4) translate(-300 -300)"/>
        <use href="#au-c" transform="translate(300 300) scale(1.14) rotate(2) translate(-300 -300)"/>
        <use href="#au-c" transform="translate(300 300) scale(1) rotate(-2) translate(-300 -300)"/>
        <use href="#au-c" transform="translate(300 300) scale(.86) rotate(5) translate(-300 -300)"/>
        <use href="#au-c" transform="translate(300 300) scale(.72) rotate(-6) translate(-300 -300)"/>
        <use href="#au-c" transform="translate(300 300) scale(.58) rotate(3) translate(-300 -300)"/>
        <use href="#au-c" transform="translate(300 300) scale(.44) rotate(-3) translate(-300 -300)"/>
        <use href="#au-c" transform="translate(300 300) scale(.3) rotate(6) translate(-300 -300)"/>
      </g>
      <circle cx="322" cy="282" r="5" fill="#f28a6a"/><circle cx="322" cy="282" r="15" fill="none" stroke="#f28a6a" stroke-opacity=".5"/>
    </svg>
    <div class="au-art-top">@include('layouts.brand')</div>
    <div class="au-art-mid">
      <span class="au-eyebrow">NEMSU MAIN CAMPUS &middot; TANDAG</span>
      <h2>Every place holds <em>a story.</em></h2>
      <p>Preserve the moments. Discover the memories. Echo-Map is a shared archive of the places and experiences that have shaped the campus community.</p>
      <ul class="au-trust">
        <li>You choose who sees each memory.</li>
        <li>Only public memories are used in location stories.</li>
        <li>Your memories are never featured on the homepage.</li>
      </ul>
    </div>
    <div class="au-art-bot"><span>{{ number_format(config('campus.center.lat'), 4) }}&deg; N &nbsp;&middot;&nbsp; {{ number_format(config('campus.center.lng'), 4) }}&deg; E</span><span>Tandag City, Surigao del Sur</span></div>
  </aside>

  <main class="au-main">
    <div class="au-top">
      <span class="au-mbrand">@include('layouts.brand')</span>
      <a class="au-back" href="{{ route('map') }}">&larr; Back to map</a>
    </div>
    <div class="au-box">{{ $slot }}</div>
    <p class="au-foot"><a href="{{ route('about') }}#privacy">Privacy Policy</a><span>&middot;</span><a href="{{ route('about') }}#guidelines">Community Guidelines</a></p>
  </main>
</div>
<script>
document.querySelectorAll('[data-toggle]').forEach(function (b) {
  b.addEventListener('click', function () {
    var i = document.getElementById(b.dataset.toggle), show = i.type === 'password';
    i.type = show ? 'text' : 'password';
    b.textContent = show ? 'Hide' : 'Show';
    b.setAttribute('aria-pressed', show ? 'true' : 'false');
  });
});
document.querySelectorAll('form[data-busy]').forEach(function (f) {
  f.addEventListener('submit', function () {
    var s = f.querySelector('button[type=submit]');
    if (s) { s.disabled = true; s.textContent = f.dataset.busy; }
  });
});
</script>
</body>
</html>