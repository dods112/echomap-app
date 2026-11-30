<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Echo-Map</title>
<link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Cpath fill='%23f08a68' d='M12 2a8 8 0 0 0-8 8c0 5 8 12 8 12s8-7 8-12a8 8 0 0 0-8-8Zm0 11a3 3 0 1 1 0-6 3 3 0 0 1 0 6Z'/%3E%3C/svg%3E">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=DM+Serif+Display&display=swap" rel="stylesheet">
@vite(['resources/css/app.css', 'resources/js/app.js'])
<link rel="stylesheet" href="{{ asset('css/echomap-pages.css') }}">
</head>
<body class="em-body em-scope">
<header class="em-bar">
  @include('layouts.brand')
  <nav>
    <a href="{{ route('map') }}">Map</a>
    <a href="{{ route('profile.edit') }}">Profile</a>
  </nav>
  <span class="em-spacer"></span>
  <span class="em-user">{{ Auth::user()->name }}</span>
  <form method="POST" action="{{ route('logout') }}" style="margin:0">@csrf<button type="submit" class="em-ghost">Log out</button></form>
</header>
@isset($header)
<div class="em-pagehead"><div class="em-container">{{ $header }}</div></div>
@endisset
<main class="em-container">{{ $slot }}</main>
</body>
</html>