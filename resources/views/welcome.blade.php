<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Echo-Map &mdash; A memory archive of NEMSU Main Campus</title>
<meta name="description" content="Echo-Map preserves the places, experiences, and stories of the NEMSU Main Campus community in Tandag, Surigao del Sur.">
<link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Cpath fill='%23f28a6a' d='M12 2a8 8 0 0 0-8 8c0 5 8 12 8 12s8-7 8-12a8 8 0 0 0-8-8Zm0 11a3 3 0 1 1 0-6 3 3 0 0 1 0 6Z'/%3E%3C/svg%3E">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=DM+Serif+Display:ital@0;1&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css">
<link rel="stylesheet" href="{{ asset('css/echomap-home.css') }}?v={{ filemtime(public_path('css/echomap-home.css')) }}">
</head>
<body class="h">
<a class="skip" href="#main">Skip to content</a>
@include('partials.home-nav')

<main id="main">
<section class="w hero" aria-labelledby="h-title">
  <div class="hero-l">
    <span class="eyebrow">NEMSU MAIN CAMPUS &middot; TANDAG, SURIGAO DEL SUR</span>
    <h1 id="h-title">Every place holds <em>a story.</em></h1>
    <p class="sub">Preserve the moments. Discover the memories.</p>
    <p class="lead">Explore the places, experiences, and stories that have shaped the NEMSU Main Campus community. Echo-Map brings meaningful campus memories together, preserving them for generations to discover.</p>
    <div class="actions">
      <a class="b" href="{{ route('map') }}">Explore the Campus</a>
      <a class="b ghost" href="#stories">Discover Our Stories</a>
    </div>
  </div>

  <figure class="vis" role="img" aria-label="Aerial view of the NEMSU Main Campus">
    @if($hero)
      <img src="{{ $hero }}" alt="" fetchpriority="high" decoding="async">
    @else
      <div class="mapwrap"><div id="hero-map"></div></div>
    @endif
    <span class="ov tk tl"></span><span class="ov tk tr"></span><span class="ov tk bl"></span><span class="ov tk br"></span>
    <span class="ov coord">{{ number_format(config('campus.center.lat'), 4) }}&deg; N &nbsp;&middot;&nbsp; {{ number_format(config('campus.center.lng'), 4) }}&deg; E</span>
    <figcaption class="ov lab"><b>NEMSU Main Campus</b><span>Tandag City, Surigao del Sur</span></figcaption>
  </figure>
</section>

<section class="w sect" aria-labelledby="intro-t">
  <div class="split">
    <div class="topo-wrap">
      @if($intro)
        <img class="intro-img" src="{{ $intro }}" alt="NEMSU Main Campus" loading="lazy" decoding="async">
      @else
      <svg class="topo" viewBox="0 0 600 600" aria-hidden="true" focusable="false">
        <defs><path id="c" d="M300 90 C380 80 470 130 500 210 C530 290 500 390 430 450 C360 510 260 520 190 470 C120 420 90 330 110 250 C130 170 220 100 300 90 Z"/></defs>
        <g class="rings">
          <use href="#c" transform="translate(300 300) scale(1.18) rotate(-4) translate(-300 -300)"/>
          <use href="#c" transform="translate(300 300) scale(1.05) rotate(2) translate(-300 -300)"/>
          <use href="#c" transform="translate(300 300) scale(.93) rotate(-2) translate(-300 -300)"/>
          <use href="#c" transform="translate(300 300) scale(.81) rotate(5) translate(-300 -300)"/>
          <use href="#c" transform="translate(300 300) scale(.69) rotate(-6) translate(-300 -300)"/>
          <use href="#c" transform="translate(300 300) scale(.57) rotate(3) translate(-300 -300)"/>
          <use href="#c" transform="translate(300 300) scale(.45) rotate(-3) translate(-300 -300)"/>
          <use href="#c" transform="translate(300 300) scale(.33) rotate(6) translate(-300 -300)"/>
          <use href="#c" transform="translate(300 300) scale(.21) rotate(-5) translate(-300 -300)"/>
        </g>
        <g class="grid"><path d="M0 300H600M300 0V600"/></g>
        <circle class="pt" cx="318" cy="286" r="5"/><circle class="pt halo" cx="318" cy="286" r="14"/>
        <circle class="pt s" cx="232" cy="352" r="3"/><circle class="pt s" cx="402" cy="236" r="3"/>
      </svg>
      @endif
    </div>
    <div>
      <span class="eyebrow">THE ARCHIVE</span>
      <h2 id="intro-t">A campus filled with stories.</h2>
      <p class="lead">Echo-Map is a collaborative memory archive for North Eastern Mindanao State University. Students, alumni, and members of the university community attach their experiences, photographs, and reflections to the exact places on campus where they happened, so the history of the campus is preserved by the people who lived it.</p>
      <dl class="facts">
        <div><dt>{{ number_format($pinCount) }}</dt><dd>public {{ $pinCount === 1 ? 'memory' : 'memories' }}</dd></div>
        <div><dt>{{ number_format($contributors) }}</dt><dd>{{ $contributors === 1 ? 'contributor' : 'contributors' }}</dd></div>
        <div><dt>{{ $years > 0 ? number_format($years) : '&ndash;' }}</dt><dd>{{ $years === 1 ? 'year' : 'years' }} preserved</dd></div>
      </dl>
      <a class="more" href="{{ route('map') }}">Explore Campus &rarr;</a>
    </div>
  </div>
</section>

<section class="w sect" aria-labelledby="map-t">
  <div class="sh"><div><span class="eyebrow">INTERACTIVE MAP</span><h2 id="map-t">The campus, mapped by memory.</h2></div>
  <p class="shp">Glowing markers show where public memories have been shared. Open the map to read them.</p></div>
  <div class="prev">
    <div class="mapwrap"><div id="preview-map" role="region" aria-label="Simplified map of the NEMSU Main Campus"></div></div>
    @if(empty($hotspots))<div class="prev-note">No public memories yet. Markers will appear here as the community shares them.</div>@endif
    <a class="b prev-cta" href="{{ route('map') }}">Explore Interactive Map</a>
  </div>
</section>

<section class="w sect story-sec" id="stories" aria-labelledby="st-t">
  <div>
    <span class="eyebrow">LOCATION STORIES</span>
    <h2 id="st-t">More than places. <em>More than moments.</em></h2>
    <p class="lead">A single memory records a moment. Many memories from the same place become a shared history. When enough public memories are pinned near one another, Echo-Map brings them together and uses AI to write a short location story, so a place is remembered through the voices of everyone who passed through it.</p>
    <p class="fine">Only public memories are ever used. Private and friends-only memories are never included.</p>
  </div>
  @if($story)
  <article class="story">
    <span class="kicker">{{ $story['place'] }}</span>
    <h3>{{ $story['title'] }}</h3>
    <p class="sum">{{ $story['summary'] }}</p>
    <p class="smeta">Woven from {{ $story['count'] }} public memories &middot; {{ $story['source'] === 'ai' ? 'AI-written' : 'Auto-summary' }}</p>
    <a class="more" href="{{ route('map') }}">Explore the map &rarr;</a>
  </article>
  @else
  <article class="story story-empty">
    <span class="kicker">LOCATION STORIES</span>
    <h3>Stories will appear here</h3>
    <p class="sum">When three or more public memories are pinned within about 100 meters of each other, a location story can be written for that place.</p>
    <a class="more" href="{{ auth()->check() ? route('map') : route('register') }}">Contribute a memory &rarr;</a>
  </article>
  @endif
</section>

<section class="w sect" id="how" aria-labelledby="how-t">
  <div class="sh"><div><span class="eyebrow">HOW IT WORKS</span><h2 id="how-t">Three simple steps.</h2></div></div>
  <ol class="steps">
    <li><span class="n">01</span>
      <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg>
      <h3>Locate</h3><p>Choose a meaningful location on campus.</p></li>
    <li><span class="n">02</span>
      <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="11" r="2"/><path d="m21 16-5-4-8 7"/></svg>
      <h3>Preserve</h3><p>Add your experience, photographs, and descriptions while controlling who can see them.</p></li>
    <li><span class="n">03</span>
      <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m15.500 8.500-2 5-5 2 2-5Z"/></svg>
      <h3>Discover</h3><p>Explore campus memories and the location stories built from them.</p></li>
  </ol>
</section>

<section class="w sect" aria-labelledby="pv-t">
  <div class="sh"><div><span class="eyebrow">PRIVACY AND TRUST</span><h2 id="pv-t">You decide who sees your memories.</h2></div></div>
  <div class="vis3">
    <div><h3>Public</h3><p>Visible to everyone, including visitors who are not logged in. Public memories are the only ones used in location stories.</p></div>
    <div><h3>Friends</h3><p>Visible only to people who follow you. Never shown to visitors and never used in stories.</p></div>
    <div><h3>Private</h3><p>Visible only to you. Never shown to anyone else and never used in stories.</p></div>
  </div>
  <p class="fine tr">Memories are never featured on this page, and no user photos are used as homepage imagery. <a class="more" href="{{ route('about') }}#privacy">Read the privacy policy</a></p>
</section>

<section class="w" aria-labelledby="cta-t">
  <div class="cta">
    <h2 id="cta-t">Your story is part of <em>this place.</em></h2>
    <p>Help preserve the experiences that make our campus meaningful.</p>
    <div class="actions c"><a class="b" href="{{ auth()->check() ? route('map') : route('register') }}">Become a Contributor</a><a class="b ghost" href="{{ route('map') }}">Explore the Campus</a></div>
  </div>
</section>
</main>

@include('partials.home-footer')

<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>
<script>
(function () {
  const C = @json(config('campus'));
  const HOT = @json($hotspots);
  const bounds = L.latLngBounds([C.bounds.south, C.bounds.west], [C.bounds.north, C.bounds.east]);
  const center = [C.center.lat, C.center.lng];
  const ready = el => { const w = el.closest('.mapwrap'); if (w) w.classList.add('ready'); };

  const heroEl = document.getElementById('hero-map');
  if (heroEl) {
    const m = L.map(heroEl, { center, zoom: C.zoom, zoomControl: false, dragging: false, scrollWheelZoom: false, doubleClickZoom: false, boxZoom: false, keyboard: false, touchZoom: false, tap: false });
    L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', { maxZoom: 19, className: 'sat', attribution: 'Imagery &copy; Esri' })
      .on('load', () => ready(heroEl)).addTo(m);
    L.marker(center, { icon: L.divIcon({ className: 'pulse', html: '<i></i>', iconSize: [22, 22] }), interactive: false, keyboard: false }).addTo(m);
  }

  const prevEl = document.getElementById('preview-map');
  if (prevEl) {
    let started = false;
    const start = () => {
      if (started) return; started = true;
      const m = L.map(prevEl, { center, zoom: C.zoom, minZoom: C.minZoom, maxZoom: 19, maxBounds: bounds, maxBoundsViscosity: 1, scrollWheelZoom: false });
      L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, className: 'osm-dark', attribution: '&copy; OpenStreetMap contributors' })
        .on('load', () => ready(prevEl)).addTo(m);
      L.rectangle(bounds, { color: '#f28a6a', weight: 1, opacity: .45, fill: false, dashArray: '5 6', interactive: false }).addTo(m);
      HOT.forEach(h => {
        const s = 16 + Math.min(h.count, 10) * 3;
        L.marker([h.lat, h.lng], { icon: L.divIcon({ className: 'hs', html: '<i></i>', iconSize: [s, s] }), keyboard: false })
          .bindTooltip(h.count + (h.count === 1 ? ' memory' : ' memories'), { direction: 'top', className: 'hs-tip' }).addTo(m);
      });
      m.on('focus', () => m.scrollWheelZoom.enable());
      m.on('blur', () => m.scrollWheelZoom.disable());
    };
    if ('IntersectionObserver' in window) {
      new IntersectionObserver((es, o) => { if (es.some(e => e.isIntersecting)) { start(); o.disconnect(); } }, { rootMargin: '240px' }).observe(prevEl);
    } else { start(); }
  }
})();
</script>
</body>
</html>