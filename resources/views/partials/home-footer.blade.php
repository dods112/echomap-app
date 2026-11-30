<style id="echomap-footer-logo-fix">
footer .hf-brand a.hb{display:inline-flex!important;align-items:center!important;gap:10px!important;font-family:'DM Serif Display',Georgia,'Times New Roman',serif!important;font-weight:400!important;font-size:24px!important;line-height:1!important;letter-spacing:0!important;color:#f8f4ec!important;text-decoration:none!important;margin:0!important;padding:0!important}
footer .hf-brand a.hb>span{display:block!important;margin:0!important;padding:0!important;font-size:24px!important;line-height:1!important;color:#f8f4ec!important}
footer .hf-brand a.hb>span.hb-m{display:flex!important;align-items:center!important;justify-content:center!important;width:36px!important;height:36px!important;flex:none!important;border-radius:11px!important;background:#f08a68!important;color:#1b1715!important}
footer .hf-brand a.hb>span.hb-m svg{display:block!important;position:static!important;width:20px!important;height:20px!important;margin:0!important;fill:none!important;stroke:#1b1715!important;stroke-width:1.8!important}
footer .hf-brand a.hb em{color:#f08a68!important;font-style:normal!important;font-weight:400!important}
</style>
<footer class="hf">
  <div class="w hf-in">
    <div class="hf-brand">
      <a class="hb" href="{{ route('home') }}"><span class="hb-m"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><span>Echo<em>&mdash;</em>Map</span></a>
      <p>A shared archive of campus memories, pinned to the places where they happened.</p>
    </div>
    <div><h4>Explore</h4><a href="{{ route('map') }}">Explore Map</a><a href="{{ route('home') }}#memories">Memories</a><a href="{{ route('home') }}#stories">Location Stories</a></div>
    <div><h4>Echo-Map</h4><a href="{{ route('about') }}#about">About</a><a href="{{ route('about') }}#guidelines">Community Guidelines</a><a href="{{ route('about') }}#privacy">Privacy Policy</a></div>
    <div><h4>Contact</h4>
      @if(config('echomap.contact'))<a href="mailto:{{ config('echomap.contact') }}">{{ config('echomap.contact') }}</a>@endif
      <a href="{{ route('about') }}#contact">Echo-Map project team</a>
      <span>NEMSU Main Campus<br>Tandag City, Surigao del Sur</span>
    </div>
  </div>
  <div class="w hf-base"><span>&copy; {{ now()->year }} Echo-Map &middot; Web Systems and Technologies 2 &middot; Group 3</span><span>North Eastern Mindanao State University</span></div>
</footer>