<header class="hn">
  <div class="w hn-in">
    <a class="hb" href="{{ route('home') }}"><span class="hb-m"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><span>Echo<em>&mdash;</em>Map</span></a>
    <nav class="hn-c" aria-label="Main">
      <a href="{{ route('map') }}">Explore</a>
      <a href="{{ route('home') }}#stories">Stories</a>
      <a href="{{ route('about') }}">About</a>
      <a href="{{ route('home') }}#how">How It Works</a>
    </nav>
    <div class="hn-r">
      @auth
        <a class="hl" href="{{ route('profile.edit') }}">{{ auth()->user()->name }}</a>
        <a class="b sm" href="{{ route('map') }}">Open Map</a>
      @else
        <a class="hl" href="{{ route('login') }}">Log In</a>
        <a class="b sm" href="{{ route('register') }}">Get Started</a>
      @endauth
      <details class="mm">
        <summary aria-label="Open menu"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg></summary>
        <div>
          <a href="{{ route('map') }}">Explore</a>
          <a href="{{ route('home') }}#stories">Stories</a>
          <a href="{{ route('about') }}">About</a>
          <a href="{{ route('home') }}#how">How It Works</a>
          @guest<a href="{{ route('login') }}">Log In</a>@endguest
        </div>
      </details>
    </div>
  </div>
</header>