<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Echo-Map</title>
<link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Cpath fill='%23f08a68' d='M12 2a8 8 0 0 0-8 8c0 5 8 12 8 12s8-7 8-12a8 8 0 0 0-8-8Zm0 11a3 3 0 1 1 0-6 3 3 0 0 1 0 6Z'/%3E%3C/svg%3E">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=DM+Serif+Display&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css">
<link rel="stylesheet" href="{{ asset('css/echomap-map.css') }}?v={{ filemtime(public_path('css/echomap-map.css')) }}">
</head>
<body>
<div class="app collapsed" id="app">
  <header class="top">
    <button class="ib" id="burger" aria-label="Collapse or expand the menu"><i data-ic="menu"></i></button>
    <a class="brand" href="{{ route('home') }}"><span class="mark"><i data-ic="pin" data-s="18"></i></span><span class="hide-m">Echo<em>&mdash;</em>Map</span></a>
    <div class="search">
      <i data-ic="search" data-s="17"></i>
      <input id="q" autocomplete="off" placeholder="Search memories, locations, people..." aria-label="Search">
      <div class="sugg" id="sugg" hidden></div>
    </div>
    <button class="chip" id="filterBtn"><i data-ic="tune" data-s="17"></i><span>Filters</span><b id="fcount" hidden></b></button>
    <span class="sp"></span>
    <button class="cta" id="addBtn"><i data-ic="plus" data-s="18"></i><span>Add Memory</span></button>
    @auth
      <div class="pf">
        <button class="avatar" id="pfBtn" aria-label="Account menu">@if(auth()->user()->avatar_url)<img src="{{ auth()->user()->avatar_url }}" alt="">@else{{ auth()->user()->initials }}@endif</button>
        <div class="menu" id="pfMenu" hidden>
          <div class="who"><b>{{ auth()->user()->name }}</b><small>{{ auth()->user()->email }}</small></div>
          <button data-go="mine">My memories</button>
          <button data-go="saved">Saved memories</button>
          <a href="{{ route('profile.edit') }}">Profile settings</a>
          <form method="POST" action="{{ route('logout') }}" style="margin:0">@csrf<button type="submit">Log out</button></form>
        </div>
      </div>
    @else
      <a class="lnk hide-m" href="{{ route('login') }}">Log in</a>
      <a class="cta" href="{{ route('register') }}"><span style="display:inline">Sign up</span></a>
    @endauth
  </header>

  <nav class="rail" id="rail">
    <button data-view="explore" data-tip="Explore"><i data-ic="map"></i><span>Explore</span></button>
    <button data-view="saved" data-tip="Saved Memories"><i data-ic="bookmark"></i><span>Saved Memories</span></button>
    <button data-view="mine" data-tip="My Memories"><i data-ic="user"></i><span>My Memories</span></button>
    <button data-view="community" data-tip="Community"><i data-ic="users"></i><span>Community</span></button>
  </nav>

  <aside class="lp" id="lp" hidden></aside>

  <main class="stage">
    <div id="map"></div>

    <div class="ctl" id="ctl">
      <div class="cg">
        <button id="zin" data-tip="Zoom in" aria-label="Zoom in"><i data-ic="plus" data-s="18"></i></button>
        <button id="zout" data-tip="Zoom out" aria-label="Zoom out"><i data-ic="minus" data-s="18"></i></button>
      </div>
      <div class="cg">
        <button id="reset" data-tip="Reset map position" aria-label="Reset map position"><i data-ic="home" data-s="18"></i></button>
        <button id="locate" data-tip="Locate campus" aria-label="Locate campus"><i data-ic="target" data-s="18"></i></button>
      </div>
      <div class="cg">
        <button id="layerBtn" data-tip="Satellite view" aria-label="Switch map layer"><i data-ic="layers" data-s="18"></i></button>
        <button id="heatBtn" data-tip="Heatmap" aria-label="Toggle heatmap"><i data-ic="flame" data-s="18"></i></button>
        <button id="legBtn" data-tip="Map legend" aria-label="Map legend"><i data-ic="info" data-s="18"></i></button>
      </div>
    </div>

    <div class="legend" id="legend" hidden>
      <b>MAP LEGEND</b>
      <div class="lg"><span class="smp"><span class="mkw"><span class="mk" style="--c:#f08a68"><i></i></span></span></span><div><b style="letter-spacing:0;color:var(--tx);font-size:13px">Memory</b><small>A single memory</small></div></div>
      <div class="lg"><span class="smp"><span class="cl">5</span></span><div><b style="letter-spacing:0;color:var(--tx);font-size:13px">Cluster</b><small>Several memories. Click to zoom in.</small></div></div>
      <div class="lg"><span class="smp"><span class="mkw sel"><span class="mk" style="--c:#f08a68"><i></i></span></span></span><div><b style="letter-spacing:0;color:var(--tx);font-size:13px">Selected</b><small>The memory you are viewing</small></div></div>
    </div>

    <div class="pop" id="pop" hidden></div>
    <div class="focus" id="focus" hidden><span id="focusT"></span><button id="focusX">Clear</button></div>
    <div class="banner" id="banner" hidden><span>Click inside the dashed area to place your memory</span><button id="cancelPick">Cancel</button></div>
    <div class="empty" id="empty" hidden><b>No memories found</b><p class="muted" style="margin:4px 0 8px">Try changing your search, year, or filters.</p><button id="clearF">Clear all filters</button></div>

    <div class="tl" id="tl">
      <button class="pp" id="play" aria-label="Play timeline"></button>
      <div class="ty"><b id="yl"></b><small id="yc"></small></div>
      <div class="tr"><input type="range" id="year" aria-label="Year"><div class="tm" id="marks"></div></div>
      <button class="tlb" id="yMode" title="Show memories up to the year, or only that year">Up to year</button>
      <button class="tlb" id="yReset" title="Show all years">All years</button>
      <button class="ib" id="tlc" aria-label="Collapse timeline"><i data-ic="chev"></i></button>
    </div>
  </main>

  <aside class="drawer" id="drawer" hidden></aside>

  <nav class="bnav" id="bnav">
    <button data-view="explore"><i data-ic="map"></i>Explore</button>
    <button data-view="saved"><i data-ic="bookmark"></i>Saved</button>
    <button data-view="mine"><i data-ic="user"></i>Mine</button>
    <button data-view="community"><i data-ic="users"></i>Community</button>
  </nav>
</div>

<div class="mbg" id="modal" hidden>
  <form class="am" id="pinForm" role="dialog" aria-modal="true" aria-labelledby="am-t" novalidate>
    <div class="am-head">
      <div><span class="am-eye">NEW MEMORY</span><h2 id="am-t">Add a memory</h2></div>
      <button type="button" class="am-x" id="closeModal" aria-label="Close"><i data-ic="close" data-s="18"></i></button>
    </div>
    <div class="am-body">
      <div class="am-loc">
        <span class="am-lic"><i data-ic="pin" data-s="20"></i></span>
        <div class="am-lt"><b id="locName">Campus location</b><small id="locSub"></small></div>
        <button type="button" class="am-link" id="chgLoc">Change</button>
      </div>

      <div class="am-f">
        <label for="f-place">Place name</label>
        <input class="am-in" id="f-place" name="place" maxlength="255" autocomplete="off" placeholder="e.g. Library steps">
        <p class="am-h">Filled in from the nearest campus place. You can rename it.</p>
        <p class="am-e" id="e-place"></p>
      </div>

      <div class="am-f">
        <label for="f-title">Title <span class="am-cnt" id="c-title">0 / 70</span></label>
        <input class="am-in" id="f-title" name="title" maxlength="70" autocomplete="off" placeholder="Give this moment a short title">
        <p class="am-e" id="e-title"></p>
      </div>

      <div class="am-f">
        <label for="f-body">Your memory <span class="am-cnt" id="c-body">0 / 500</span></label>
        <textarea class="am-in" id="f-body" name="body" maxlength="500" placeholder="What happened here? Who was with you? What do you remember most?"></textarea>
        <p class="am-e" id="e-body"></p>
      </div>

      <div class="am-f">
        <span class="am-lab">Photo <em>Optional &middot; JPG, PNG or WEBP, up to 5 MB</em></span>
        <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp" hidden>
        <button type="button" class="drop" id="drop"><i data-ic="upload" data-s="22"></i><span><b>Add a photo</b> or drag it here</span></button>
        <div class="am-prev" id="prev" hidden>
          <img id="prevImg" alt="Selected photo preview">
          <div class="bar"><span id="prevName"></span><button type="button" id="prevX">Remove</button></div>
        </div>
        <p class="am-e" id="e-photo"></p>
      </div>

      <div class="am-f">
        <span class="am-lab">Theme</span>
        <div class="am-chips" id="themeChips" role="radiogroup" aria-label="Theme"></div>
      </div>

      <div class="am-f">
        <span class="am-lab">Who can see this?</span>
        <div class="am-opts" id="privChips" role="radiogroup" aria-label="Visibility"></div>
      </div>

      <p class="am-e am-ef" id="e-form" role="alert"></p>
    </div>
    <div class="am-foot">
      <button type="button" class="g" id="cancelForm">Cancel</button>
      <button class="p" id="submitBtn" type="submit">Drop pin</button>
    </div>
  </form>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet.markercluster/1.5.3/leaflet.markercluster.js"></script>
<script>
const AUTH = @json(auth()->check());
const ME = @json(auth()->id());
const DEFAULT_VIS = @json(auth()->user()?->default_visibility ?: 'Public');
const CAMPUS = @json(config('campus'));
const csrf = document.querySelector('meta[name="csrf-token"]').content;
const THEMES = ['Friendship', 'Campus Life', 'History'];
const VIS = ['Public', 'Friends', 'Private'];
const COLORS = { 'Campus Life': '#efb85d', 'Friendship': '#f08a68', 'History': '#82a999' };
const SYMBOLS = ['\u2665', '\u2726', '\u263B'];
const CATS = { building: 'Campus buildings', department: 'Departments', facility: 'Facilities', sports: 'Sports areas', other: 'Other places' };
const CAT_ONE = { building: 'Campus building', department: 'Department or office', facility: 'Facility', sports: 'Sports area', other: 'Campus place' };
const CAT_ORDER = ['building', 'department', 'facility', 'sports', 'other'];
const LOC_R = 60;
const IC = {
  menu: '<path d="M4 6h16M4 12h16M4 18h16"/>', search: '<circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/>',
  tune: '<path d="M4 7h10M18 7h2M4 17h2M10 17h10"/><circle cx="16" cy="7" r="2"/><circle cx="8" cy="17" r="2"/>',
  plus: '<path d="M12 5v14M5 12h14"/>', minus: '<path d="M5 12h14"/>',
  map: '<path d="m3 6 5-3 8 3 5-3v15l-5 3-8-3-5 3Z"/><path d="M8 3v15M16 6v15"/>',
  bookmark: '<path d="M6 3h12v18l-6-4-6 4Z"/>', user: '<circle cx="12" cy="8" r="4"/><path d="M4 22c.5-5 3-7 8-7s7.5 2 8 7"/>',
  users: '<circle cx="9" cy="8" r="3.5"/><path d="M2 21c.5-4.5 3-6.5 7-6.5s6.5 2 7 6.5M16 4.5a3.5 3.5 0 0 1 0 7M18 15c2.2.6 3.6 2.5 4 6"/>',
  close: '<path d="m6 6 12 12M18 6 6 18"/>', play: '<path d="M7 4v16l13-8Z"/>', pause: '<path d="M7 4h4v16H7zM13 4h4v16h-4z"/>',
  flame: '<path d="M12 22c4.4 0 8-3.6 8-8 0-3.2-1.5-5.8-4.6-8.5.1 2-1 3.8-2.4 4.5.2-3.3-1.7-6.5-4.4-8C9 5.3 7 7.4 5.8 9.3 2.8 14 6.3 22 12 22Z"/>',
  pin: '<path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/>',
  chev: '<path d="m6 9 6 6 6-6"/>', chat: '<path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12Z"/>',
  layers: '<path d="m12 3 9 5-9 5-9-5Z"/><path d="m3 13 9 5 9-5"/>',
  target: '<circle cx="12" cy="12" r="7"/><circle cx="12" cy="12" r="2.5"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3"/>',
  home: '<path d="m3 11 9-8 9 8"/><path d="M5 10v10h14V10"/>',
  info: '<circle cx="12" cy="12" r="9"/><path d="M12 11v6M12 7.5v.5"/>'
};
const ic = (n, s = 20) => `<svg class="icon" width="${s}" height="${s}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${IC[n] || ''}</svg>`;
const hydrate = root => root.querySelectorAll('[data-ic]').forEach(el => { el.outerHTML = ic(el.dataset.ic, +el.dataset.s || 20); });
const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
const $ = id => document.getElementById(id);
const store = { get: k => { try { return localStorage.getItem(k); } catch (e) { return null; } }, set: (k, v) => { try { localStorage.setItem(k, v); } catch (e) {} } };
const rad = d => d * Math.PI / 180;
const meters = (a, b, c, d) => { const x = Math.sin(rad(c - a) / 2) ** 2 + Math.cos(rad(a)) * Math.cos(rad(c)) * Math.sin(rad(d - b) / 2) ** 2; return 2 * 6371000 * Math.asin(Math.min(1, Math.sqrt(x))); };
hydrate(document);

async function post(url, data, isForm) {
  const o = { method: 'POST', headers: { 'X-CSRF-TOKEN': csrf, Accept: 'application/json' } };
  if (isForm) { o.body = data; } else { o.headers['Content-Type'] = 'application/json'; o.body = JSON.stringify(data); }
  return fetch(url, o);
}
const getRaw = url => fetch(url, { headers: { Accept: 'application/json' } });
const getJSON = async url => { const r = await getRaw(url); return r.ok ? r.json() : null; };

/* ---------- state ---------- */
let pins = [], locs = [], disc = { recent: [], has_more: false, contributors: [] }, discPage = 1;
let current = null, curLoc = null, curLocData = null, locMems = [], locPage = 1, selId = null;
let view = 'explore', tab = 'discover', lpOpen = innerWidth > 760, scope = 'all', locQ = '', catLimit = {};
let heat = false, satOn = false, timer = null, pickMode = false, picked = null, pickMarker = null;
let cluster = null, heatLayer = null, locCircle = null, locFocus = null, first = true, storyTok = 0;
let selThemes = [], selVis = [...VIS], fPhoto = false, fTalk = false, theme = 'Campus Life', privacy = DEFAULT_VIS;
const markers = new Map();
const thisYear = new Date().getFullYear();
let year = thisYear, minYear = thisYear, yearMode = 'upto';

/* ---------- map (Leaflet, locked to the NEMSU campus) ---------- */
const campusBounds = L.latLngBounds([CAMPUS.bounds.south, CAMPUS.bounds.west], [CAMPUS.bounds.north, CAMPUS.bounds.east]);
const map = L.map('map', { center: [CAMPUS.center.lat, CAMPUS.center.lng], zoom: CAMPUS.zoom, minZoom: CAMPUS.minZoom, maxZoom: 19, maxBounds: campusBounds, maxBoundsViscosity: 1.0, zoomControl: false });
const osm = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, className: 'osm-dark', attribution: '&copy; OpenStreetMap contributors' }).addTo(map);
const sat = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', { maxZoom: 19, attribution: 'Tiles &copy; Esri' });
L.rectangle(campusBounds, { color: '#f08a68', weight: 1, fill: false, dashArray: '6 6', interactive: false }).addTo(map);
new ResizeObserver(() => map.invalidateSize()).observe($('map'));

/* ---------- markers: memory / cluster / selected ---------- */
const preview = p => `<div class="pv">${p.photo_url ? `<img src="${esc(p.photo_url)}" alt="" loading="lazy">` : ''}<div><b>${esc(p.title)}</b><small>${esc(p.place)} &middot; ${p.year} &middot; ${esc(p.author)}</small><p>${esc(p.excerpt)}</p></div></div>`;
function iconFor(p) {
  const c = COLORS[p.theme] || '#f08a68';
  const inner = p.photo_url ? `<img src="${esc(p.photo_url)}" alt="" loading="lazy">` : '<i></i>';
  return L.divIcon({ html: `<span class="mk" style="--c:${c}">${inner}</span>`, className: 'mkw' + (p.id === selId ? ' sel' : ''), iconSize: [46, 54], iconAnchor: [23, 52] });
}
function marker(p) {
  const m = L.marker([p.lat, p.lng], { icon: iconFor(p), title: p.title, zIndexOffset: p.id === selId ? 1000 : 0 });
  m.bindTooltip(preview(p), { direction: 'top', offset: [0, -52], className: 'pvtip', opacity: 1 });
  m.on('click', () => openPin(p.id));
  return m;
}
function setSel(id) {
  const prev = selId; selId = id;
  [prev, id].forEach(x => {
    if (x == null) return;
    const p = pins.find(q => q.id === x), m = markers.get(x);
    if (p && m) { m.setIcon(iconFor(p)); m.setZIndexOffset(x === selId ? 1000 : 0); }
  });
}
function reveal(p) {
  const m = markers.get(p.id);
  if (m && cluster && cluster.hasLayer(m)) cluster.zoomToShowLayer(m, () => map.panTo([p.lat, p.lng]));
  else map.flyTo([p.lat, p.lng], Math.max(map.getZoom(), 18), { duration: .6 });
}

/* ---------- filtering ---------- */
function match(p, skipYear) {
  const q = $('q').value.trim().toLowerCase();
  const yearOk = skipYear || (yearMode === 'only' ? p.year === year : p.year <= year);
  return yearOk
    && (scope === 'all' || (scope === 'saved' && p.saved) || (scope === 'mine' && p.author_id === ME))
    && (!q || `${p.title} ${p.place} ${p.author} ${p.theme}`.toLowerCase().includes(q))
    && (!selThemes.length || selThemes.includes(p.theme)) && selVis.includes(p.visibility)
    && (!fPhoto || p.photo_url) && (!fTalk || p.comments_count > 0)
    && (!locFocus || meters(locFocus.lat, locFocus.lng, p.lat, p.lng) <= LOC_R);
}
function render() {
  if (cluster) map.removeLayer(cluster);
  if (heatLayer) { map.removeLayer(heatLayer); heatLayer = null; }
  markers.clear();
  const list = pins.filter(p => match(p));
  cluster = L.markerClusterGroup({ showCoverageOnHover: false, maxClusterRadius: 55,
    iconCreateFunction: c => L.divIcon({ html: `<div class="cl">${c.getChildCount()}</div>`, className: 'clw', iconSize: L.point(52, 52) }) });
  list.forEach(p => { const m = marker(p); markers.set(p.id, m); cluster.addLayer(m); });
  map.addLayer(cluster);
  if (heat) heatLayer = L.layerGroup(list.map(p => L.circle([p.lat, p.lng], { radius: 85, stroke: false, fillColor: COLORS[p.theme] || '#f08a68', fillOpacity: .22, className: 'memory-heat' }))).addTo(map);
  $('empty').hidden = list.length > 0;
  const n = selThemes.length + (selVis.length === VIS.length ? 0 : 1) + (fPhoto ? 1 : 0) + (fTalk ? 1 : 0);
  $('fcount').hidden = !n; $('fcount').textContent = n;
  $('focus').hidden = !locFocus; if (locFocus) $('focusT').textContent = 'Showing memories near ' + locFocus.name;
  const inYear = pins.filter(p => match(p, true) && p.year === year).length;
  $('yl').textContent = yearMode === 'only' ? year : (year === thisYear ? 'All years' : 'Up to ' + year);
  $('yc').textContent = `${inYear} ${inYear === 1 ? 'memory' : 'memories'} in ${year} \u00b7 ${list.length} shown`;
  $('yMode').textContent = yearMode === 'only' ? 'Only this year' : 'Up to year';
  const yrs = []; for (let y = minYear; y <= thisYear; y++) yrs.push(y);
  const marks = yrs.length <= 9 ? yrs : [0, 1, 2, 3, 4].map(i => yrs[Math.round(i * (yrs.length - 1) / 4)]);
  $('marks').innerHTML = marks.map(y => `<span>${y}</span>`).join('');
  $('play').innerHTML = ic(timer ? 'pause' : 'play', 16);
}

async function load() {
  const [p, d, l] = await Promise.all([getJSON('/api/pins'), getJSON('/api/discover'), getJSON('/api/locations')]);
  pins = p || []; locs = l || []; discPage = 1;
  disc = d || { recent: [], has_more: false, contributors: [] };
  minYear = Math.min(thisYear, ...pins.map(x => x.year));
  if (first) { year = thisYear; first = false; setTimeout(openFromHash, 0); }
  $('year').min = minYear; $('year').max = thisYear; $('year').value = year;
  render(); renderLP();
}

/* ---------- timeline ---------- */
$('year').addEventListener('input', e => { year = +e.target.value; render(); });
$('yMode').onclick = () => { yearMode = yearMode === 'upto' ? 'only' : 'upto'; render(); };
$('yReset').onclick = () => { year = thisYear; yearMode = 'upto'; $('year').value = year; render(); };
$('tlc').onclick = () => { $('tl').classList.toggle('min'); $('tlc').style.transform = $('tl').classList.contains('min') ? 'rotate(180deg)' : ''; };
$('play').onclick = () => {
  if (timer) { clearInterval(timer); timer = null; render(); return; }
  if (year >= thisYear) year = minYear;
  timer = setInterval(() => {
    $('year').value = year; render();
    if (year >= thisYear) { clearInterval(timer); timer = null; render(); } else { year++; }
  }, 1100);
  $('year').value = year; render();
};

/* ---------- map controls ---------- */
$('zin').onclick = () => map.zoomIn();
$('zout').onclick = () => map.zoomOut();
$('reset').onclick = () => map.flyTo([CAMPUS.center.lat, CAMPUS.center.lng], CAMPUS.zoom, { duration: .6 });
$('locate').onclick = () => map.flyToBounds(campusBounds, { duration: .6 });
$('layerBtn').onclick = () => {
  satOn = !satOn;
  if (satOn) { map.removeLayer(osm); sat.addTo(map); } else { map.removeLayer(sat); osm.addTo(map); }
  $('layerBtn').classList.toggle('on', satOn); $('layerBtn').dataset.tip = satOn ? 'Street view' : 'Satellite view';
};
$('heatBtn').onclick = () => { heat = !heat; $('heatBtn').classList.toggle('on', heat); $('heatBtn').dataset.tip = heat ? 'Heatmap on' : 'Heatmap'; render(); };
$('legBtn').onclick = e => { e.stopPropagation(); $('legend').hidden = !$('legend').hidden; $('legBtn').classList.toggle('on', !$('legend').hidden); };

/* ---------- left panel ---------- */
const sec = (t, html) => `<div class="lps"><h4>${t}</h4>${html}</div>`;
const memRow = p => `<button class="li ${p.id === selId ? 'sel' : ''}" data-id="${p.id}"><span class="dot" style="--c:${COLORS[p.theme] || '#f08a68'}"></span><span class="lt"><b>${esc(p.title)}</b><small>${esc(p.place)} &middot; ${p.year}</small></span>${p.comments_count ? `<span class="lc">${p.comments_count}${ic('chat', 14)}</span>` : ''}</button>`;
const locRow = l => `<button class="li ${l.id === curLoc ? 'sel' : ''}" data-loc="${l.id}"><span class="dot sq"></span><span class="lt"><b>${esc(l.name)}</b><small>${l.count ? `${l.count} ${l.count === 1 ? 'memory' : 'memories'}` : 'No memories yet'}</small></span></button>`;
const skel = '<div class="sk"></div><div class="sk"></div><div class="sk"></div>';

function discoverHTML() {
  let h = sec('RECENTLY SHARED', disc.recent.length ? disc.recent.map(memRow).join('') + (disc.has_more ? '<button class="lmore" id="moreRecent">Show more</button>' : '') : '<p class="lpnote">No public memories yet. Be the first to add one.</p>');
  const pop = locs.filter(l => l.count > 0).sort((a, b) => b.count - a.count).slice(0, 5);
  h += sec('POPULAR CAMPUS LOCATIONS', pop.length ? pop.map(locRow).join('') : '<p class="lpnote">Locations with memories will appear here.</p>');
  const seen = new Set(pop.map(l => l.id));
  const act = locs.filter(l => l.last && !seen.has(l.id)).sort((a, b) => b.last.localeCompare(a.last)).slice(0, 5);
  if (act.length) h += sec('RECENTLY ACTIVE LOCATIONS', act.map(locRow).join(''));
  return h;
}
function locListHTML() {
  if (!locs.length) return '<p class="lpnote">Campus locations have not been added yet.</p>';
  const q = locQ.trim().toLowerCase();
  const list = locs.filter(l => !q || l.name.toLowerCase().includes(q));
  if (!list.length) return '<p class="lpnote">No locations match your search.</p>';
  return CAT_ORDER.map(c => {
    const items = list.filter(l => l.category === c);
    if (!items.length) return '';
    const lim = q ? items.length : (catLimit[c] || 8);
    const more = items.length > lim ? `<button class="lmore" data-more="${c}">Show ${items.length - lim} more</button>` : '';
    return sec(CATS[c].toUpperCase(), items.slice(0, lim).map(locRow).join('') + more);
  }).join('');
}
function storiesHTML() {
  const el = locs.filter(l => l.story);
  if (!el.length) return '<p class="lpnote">No location has 3 public memories yet. When one does, a story can be written for it.</p>';
  const pop = [...el].sort((a, b) => b.public_count - a.public_count).slice(0, 5);
  const seen = new Set(pop.map(l => l.id));
  const rec = el.filter(l => l.story.title && l.story.updated && !seen.has(l.id)).sort((a, b) => b.story.updated.localeCompare(a.story.updated)).slice(0, 5);
  const row = l => `<button class="li ${l.id === curLoc ? 'sel' : ''}" data-loc="${l.id}"><span class="dot st"></span><span class="lt"><b>${esc(l.story.title || l.name)}</b><small>${esc(l.name)} &middot; ${l.public_count} public memories${l.story.title ? '' : ' &middot; ready to generate'}</small></span></button>`;
  return sec('POPULAR LOCATION STORIES', pop.map(row).join('')) + (rec.length ? sec('RECENTLY GENERATED', rec.map(row).join('')) : '');
}
function renderLP() {
  const lp = $('lp');
  document.querySelectorAll('[data-view]').forEach(b => b.classList.toggle('on', b.dataset.view === view && lpOpen));
  if (!lpOpen) { lp.hidden = true; return; }
  lp.hidden = false;
  const keep = lp.scrollTop;
  const titles = { explore: 'Explore', saved: 'Saved memories', mine: 'My memories', community: 'Community' };
  const tabs = [['discover', 'Discover'], ['locations', 'Locations'], ['stories', 'Stories']];
  const head = `<div class="lph"><div class="lphr"><h3>${titles[view]}</h3><button class="ib" id="lpx" aria-label="Close panel">${ic('close', 18)}</button></div>` +
    (view === 'explore' ? `<div class="tabs" role="tablist">${tabs.map(([k, t]) => `<button role="tab" class="${tab === k ? 'on' : ''}" data-tab="${k}" aria-selected="${tab === k}">${t}</button>`).join('')}</div>` : '') + '</div>';
  let body = '';
  if ((view === 'saved' || view === 'mine') && !AUTH) body = '<p class="lpnote"><a href="/login" style="color:var(--ac)">Log in</a> to see your memories.</p>';
  else if (view === 'saved') { const l = pins.filter(p => p.saved); body = l.length ? `<div class="lps">${l.map(memRow).join('')}</div>` : '<p class="lpnote">Nothing saved yet. Tap the bookmark on any memory.</p>'; }
  else if (view === 'mine') { const l = pins.filter(p => p.author_id === ME); body = l.length ? `<div class="lps">${l.map(memRow).join('')}</div>` : '<p class="lpnote">You have not added any memories yet.</p>'; }
  else if (view === 'community') {
    const c = disc.contributors || [];
    body = `<p class="lpnote">${pins.length} memories you can see.</p>` + sec('TOP CONTRIBUTORS', c.length ? c.map(x => `<button class="li" data-q="${esc(x.name)}"><span class="dot sq"></span><span class="lt"><b>${esc(x.name)}</b><small>${x.count} ${x.count === 1 ? 'memory' : 'memories'}</small></span></button>`).join('') : '<p class="lpnote">No contributors yet.</p>');
  }
  else if (tab === 'locations') body = `<div class="lq"><input id="lq" value="${esc(locQ)}" placeholder="Filter locations..." aria-label="Filter locations"></div><div id="locList">${locListHTML()}</div>`;
  else if (tab === 'stories') body = storiesHTML();
  else body = discoverHTML();
  lp.innerHTML = head + body;
  lp.scrollTop = keep;
}
function setView(v) {
  const old = scope;
  if (v === view && lpOpen) { lpOpen = false; } else { view = v; lpOpen = true; }
  scope = lpOpen && AUTH && (view === 'saved' || view === 'mine') ? view : 'all';
  if (scope !== old) render();
  renderLP();
}
document.querySelectorAll('[data-view]').forEach(b => b.onclick = () => setView(b.dataset.view));
$('lp').addEventListener('click', async e => {
  if (e.target.closest('#lpx')) { lpOpen = false; if (scope !== 'all') { scope = 'all'; render(); } renderLP(); return; }
  const t = e.target.closest('[data-tab]'); if (t) { tab = t.dataset.tab; renderLP(); return; }
  const m = e.target.closest('[data-more]'); if (m) { catLimit[m.dataset.more] = (catLimit[m.dataset.more] || 8) + 8; renderLP(); return; }
  if (e.target.closest('#moreRecent')) {
    const d = await getJSON('/api/discover?page=' + (discPage + 1));
    if (d) { discPage++; const have = new Set(disc.recent.map(x => x.id)); disc.recent.push(...d.recent.filter(x => !have.has(x.id))); disc.has_more = d.has_more; renderLP(); }
    return;
  }
  const q = e.target.closest('[data-q]'); if (q) { $('q').value = q.dataset.q; render(); return; }
  const l = e.target.closest('[data-loc]'); if (l) { openLoc(+l.dataset.loc); return; }
  const p = e.target.closest('[data-id]'); if (p) selectPin(+p.dataset.id);
});
$('lp').addEventListener('input', e => { if (e.target.id === 'lq') { locQ = e.target.value; $('locList').innerHTML = locListHTML(); } });
$('burger').onclick = () => { $('app').classList.toggle('collapsed'); store.set('em-rail', $('app').classList.contains('collapsed') ? '1' : '0'); };
if (store.get('em-rail') === '0') $('app').classList.remove('collapsed');
function autoCollapse() { if (innerWidth <= 1280 && lpOpen) { lpOpen = false; renderLP(); } }

/* ---------- search ---------- */
function sugg() {
  const q = $('q').value.trim().toLowerCase(), box = $('sugg');
  if (!q) { box.hidden = true; return; }
  const L1 = locs.filter(l => l.name.toLowerCase().includes(q)).slice(0, 4);
  const M = pins.filter(p => `${p.title} ${p.place} ${p.author}`.toLowerCase().includes(q)).slice(0, 5);
  box.hidden = false;
  box.innerHTML = (L1.length ? `<div class="sgh">LOCATIONS</div>${L1.map(locRow).join('')}` : '') + (M.length ? `<div class="sgh">MEMORIES</div>${M.map(memRow).join('')}` : '') || '<p class="lpnote" style="padding:12px">No results.</p>';
}
$('q').addEventListener('input', () => { sugg(); render(); });
$('q').addEventListener('keydown', e => {
  if (e.key === 'Enter') { const f = $('sugg').querySelector('[data-loc],[data-id]'); if (f) { f.click(); } }
  if (e.key === 'Escape') $('sugg').hidden = true;
});
$('sugg').addEventListener('click', e => {
  const l = e.target.closest('[data-loc]'), p = e.target.closest('[data-id]');
  if (l) openLoc(+l.dataset.loc); else if (p) selectPin(+p.dataset.id); else return;
  $('sugg').hidden = true;
});

/* ---------- profile menu + advanced filters ---------- */
if ($('pfBtn')) {
  $('pfBtn').onclick = e => { e.stopPropagation(); $('pfMenu').hidden = !$('pfMenu').hidden; };
  $('pfMenu').addEventListener('click', e => { const b = e.target.closest('[data-go]'); if (b) { $('pfMenu').hidden = true; lpOpen = false; setView(b.dataset.go); } });
}
document.addEventListener('click', e => {
  if ($('pfMenu') && !e.target.closest('.pf')) $('pfMenu').hidden = true;
  if (!e.target.closest('.search')) $('sugg').hidden = true;
  if (!e.target.closest('#pop') && !e.target.closest('#filterBtn')) $('pop').hidden = true;
  if (!e.target.closest('#legend') && !e.target.closest('#legBtn')) { $('legend').hidden = true; $('legBtn').classList.remove('on'); }
});
function renderPop() {
  $('pop').innerHTML = `<b>Filter memories</b><h5>THEME</h5><div class="row">${THEMES.map(t => `<button data-t="${t}" class="${selThemes.includes(t) ? 'on' : ''}">${t}</button>`).join('')}</div><h5>VISIBILITY</h5><div class="row">${VIS.map(v => `<button data-v="${v}" class="${selVis.includes(v) ? 'on' : ''}">${v}</button>`).join('')}</div><h5>MORE</h5><div class="row"><button data-x="photo" class="${fPhoto ? 'on' : ''}">With photo</button><button data-x="talk" class="${fTalk ? 'on' : ''}">With comments</button></div>`;
}
$('filterBtn').onclick = e => { e.stopPropagation(); renderPop(); $('pop').hidden = !$('pop').hidden; };
$('pop').addEventListener('click', e => {
  const b = e.target.closest('button'); if (!b) return;
  if (b.dataset.t) selThemes = selThemes.includes(b.dataset.t) ? selThemes.filter(x => x !== b.dataset.t) : [...selThemes, b.dataset.t];
  if (b.dataset.v) selVis = selVis.includes(b.dataset.v) ? selVis.filter(x => x !== b.dataset.v) : [...selVis, b.dataset.v];
  if (b.dataset.x === 'photo') fPhoto = !fPhoto;
  if (b.dataset.x === 'talk') fTalk = !fTalk;
  renderPop(); render();
});
$('clearF').onclick = () => { $('q').value = ''; selThemes = []; selVis = [...VIS]; fPhoto = false; fTalk = false; locFocus = null; year = thisYear; yearMode = 'upto'; $('year').value = year; scope = 'all'; render(); };
$('focusX').onclick = () => { locFocus = null; render(); };

/* ---------- memory drawer ---------- */
function nearestLoc(p) {
  let best = null, bd = LOC_R + 1;
  locs.forEach(l => { const d = meters(l.lat, l.lng, p.lat, p.lng); if (d < bd) { bd = d; best = l; } });
  return best;
}
function selectPin(id) {
  const p = pins.find(x => x.id === id);
  if (p && (yearMode === 'only' ? p.year !== year : p.year > year)) { year = p.year; $('year').value = year; render(); }
  openPin(id);
}
function clearLocCircle() { if (locCircle) { map.removeLayer(locCircle); locCircle = null; } }
async function openPin(id) {
  const p = await getJSON('/api/pins/' + id); if (!p) return;
  curLoc = null; curLocData = null; clearLocCircle();
  current = p; setSel(id);
  const c = COLORS[p.theme] || '#f08a68';
  const nl = nearestLoc(p);
  const rx = SYMBOLS.map(s => `<button class="${(p.mine || []).includes(s) ? 'on' : ''}" onclick="react('${s}')">${s} <span>${(p.reactions || {})[s] || 0}</span></button>`).join('');
  const cm = p.comments.map(x => `<div class="cm"><span class="av">${esc(x.initials)}</span><div><b>${esc(x.author)} <small>${esc(x.when)}</small></b><p>${esc(x.body)}</p></div></div>`).join('') || '<p class="muted">No comments yet. Add the first one.</p>';
  const form = AUTH ? `<form class="cf" onsubmit="sendComment(event)"><input id="cbody" maxlength="240" placeholder="Add a comment..." required><button type="submit">Send</button></form>` : '<p class="muted"><a href="/login" style="color:var(--ac)">Log in</a> to comment and react.</p>';
  const d = $('drawer'); d.hidden = false;
  d.innerHTML = `<div class="cover" style="--c:${c}">${p.photo_url ? `<img src="${esc(p.photo_url)}" alt="${esc(p.title)}">` : `<div class="cph">${ic('pin', 36)}</div>`}<button class="dbtn l ${p.saved ? 'on' : ''}" onclick="toggleSave()" aria-label="Save memory">${ic('bookmark', 18)}</button><button class="dbtn r" onclick="closeDrawer()" aria-label="Close">${ic('close', 18)}</button></div>` +
    `<div class="db"><div class="meta"><span style="color:${c}">${esc(p.theme)}</span><i></i>${esc(p.date)}<i></i>${esc(p.visibility)}</div><h2>${esc(p.title)}</h2><p class="loc">${ic('pin', 15)}<span>${esc(p.place)} &middot; ${p.year}${nl ? ` &middot; <a href="#" onclick="openLoc(${nl.id});return false">${esc(nl.name)}</a>` : ''}</span></p><p class="body">${esc(p.body)}</p>` +
    `<div class="by"><span class="av">${esc(p.initials)}</span><div><b>${esc(p.author)}</b><small>Shared ${esc(p.visibility.toLowerCase())}</small></div></div><div id="story"></div><div class="rx">${rx}</div><div class="ch"><b>Comments</b><span>${p.comments.length}</span></div>${cm}${form}</div>`;
  reveal(p); autoCollapse(); renderLP();
  loadStory(`/api/story/${p.id}`, `/api/story/${p.id}/regenerate`);
}
function closeDrawer() {
  const had = selId != null || curLoc != null;
  current = null; curLoc = null; curLocData = null; clearLocCircle();
  if (selId != null) setSel(null);
  $('drawer').hidden = true;
  if (had) renderLP();
}
async function toggleSave() {
  if (!AUTH) { location = '/login'; return; }
  const r = await post(`/api/pins/${current.id}/save`, {}); if (!r.ok) return;
  const j = await r.json(); const x = pins.find(p => p.id === current.id); if (x) x.saved = j.saved;
  openPin(current.id); if (scope === 'saved') render();
}
async function react(s) { if (!AUTH) { location = '/login'; return; } const r = await post(`/api/pins/${current.id}/react`, { symbol: s }); if (r.ok) { await load(); openPin(current.id); } }
async function sendComment(e) { e.preventDefault(); const b = $('cbody').value.trim(); if (!b) return; const r = await post(`/api/pins/${current.id}/comments`, { body: b }); if (r.ok) { await load(); openPin(current.id); } }

async function loadStory(url, regenUrl, regen = false) {
  const box = $('story'); if (!box) return;
  const tok = ++storyTok;
  const tag = '<div class="es-tag">&#10022; LOCATION STORY</div>';
  box.innerHTML = `<div class="es-story">${tag}<p class="es-muted">Weaving a story from nearby memories...</p></div>`;
  try {
    const r = regen ? await post(regenUrl, {}) : await getRaw(url);
    if (tok !== storyTok) return;
    if (r.status === 429) { box.innerHTML = `<div class="es-story">${tag}<p class="es-muted">Too many tries. Please wait a minute.</p></div>`; return; }
    if (!r.ok) { box.innerHTML = ''; return; }
    const s = await r.json();
    if (!s.enough) { box.innerHTML = `<div class="es-story">${tag}<p class="es-muted">Not enough public memories here yet to weave a story (${s.count} of ${s.min}).</p></div>`; return; }
    const chips = s.pins.map(p => `<button onclick="selectPin(${p.id})">${esc(p.title)}</button>`).join('');
    const quote = s.quote ? `<blockquote>&ldquo;${esc(s.quote)}&rdquo;<cite>&mdash; ${esc(s.quote_author)}</cite></blockquote>` : '';
    box.innerHTML = `<div class="es-story">${tag}<h3>${esc(s.title)}</h3><p class="es-sum">${esc(s.summary)}</p>${quote}<div class="es-src">${chips}</div><div class="es-foot"><span>Woven from ${s.count} public memories &middot; ${s.source === 'ai' ? 'AI-written' : 'Auto-summary'}</span>${AUTH ? `<button onclick="loadStory('${url}','${regenUrl}',true)">Regenerate</button>` : ''}</div></div>`;
  } catch (e) { box.innerHTML = ''; }
}

/* ---------- location drawer ---------- */
async function openLoc(id) {
  const d = await getJSON('/api/locations/' + id); if (!d) return;
  if (selId != null) setSel(null);
  current = null; curLoc = id; curLocData = d; locMems = d.memories.slice(); locPage = 1;
  clearLocCircle();
  locCircle = L.circle([d.lat, d.lng], { radius: LOC_R, color: '#f08a68', weight: 1.5, fillColor: '#f08a68', fillOpacity: .1, interactive: false }).addTo(map);
  map.flyToBounds(locCircle.getBounds(), { maxZoom: 19, duration: .6 });
  drawLoc(); autoCollapse(); renderLP();
}
function drawLoc() {
  const d = curLocData;
  const yrs = d.years.length ? (d.years.length > 6 ? `${d.years[0]} \u2013 ${d.years[d.years.length - 1]}` : d.years.join(', ')) : 'No years yet';
  const desc = d.description || `${CAT_ONE[d.category] || 'Campus place'} on the NEMSU Main Campus.`;
  $('drawer').hidden = false;
  $('drawer').innerHTML = `<div class="lhd"><button class="dbtn r" onclick="closeDrawer()" aria-label="Close">${ic('close', 18)}</button><span class="kick">${esc(CAT_ONE[d.category] || 'Campus place')}</span><h2>${esc(d.name)}</h2><p class="loc">${ic('pin', 15)}NEMSU Main Campus</p></div>` +
    `<div class="db"><p class="body sm">${esc(desc)}</p><div class="stats"><div><b>${d.public_count}</b><span>public ${d.public_count === 1 ? 'memory' : 'memories'}</span></div><div><b>${d.years.length}</b><span>${d.years.length === 1 ? 'year' : 'years'} represented</span></div></div>` +
    `<p class="muted">${esc(yrs)}${AUTH && d.visible_count !== d.public_count ? ` &middot; ${d.visible_count} visible to you` : ''}</p>` +
    (d.visible_count ? '<button class="cta wide" id="exploreAll">Explore All Memories</button>' : '') +
    `<div id="story"></div><div class="ch"><b>Related memories</b><span>${d.visible_count}</span></div><div id="locMems"></div><div id="locMoreWrap"></div></div>`;
  renderLocMems();
  loadStory(`/api/location-story/${d.id}`, `/api/location-story/${d.id}/regenerate`);
}
function renderLocMems() {
  const d = curLocData;
  $('locMems').innerHTML = locMems.length
    ? locMems.map(p => `<button class="li" data-id="${p.id}"><span class="dot" style="--c:${COLORS[p.theme] || '#f08a68'}"></span><span class="lt"><b>${esc(p.title)}</b><small>${esc(p.author)} &middot; ${p.year}</small></span>${p.comments_count ? `<span class="lc">${p.comments_count}${ic('chat', 14)}</span>` : ''}</button>`).join('')
    : `<p class="muted">No memories have been pinned here yet.</p>${AUTH ? '<button class="lmore" id="locAdd">Add the first memory</button>' : ''}`;
  $('locMoreWrap').innerHTML = d.has_more ? '<button class="lmore" id="locMore">Show more</button>' : '';
}
function exploreAll() {
  const l = curLocData; locFocus = { lat: l.lat, lng: l.lng, name: l.name };
  render();
  if (locCircle) map.flyToBounds(locCircle.getBounds(), { maxZoom: 19, duration: .6 });
}
$('drawer').addEventListener('click', async e => {
  const li = e.target.closest('[data-id]'); if (li) { selectPin(+li.dataset.id); return; }
  if (e.target.closest('#exploreAll')) { exploreAll(); return; }
  if (e.target.closest('#locAdd')) { startAdd(); return; }
  if (e.target.closest('#locMore')) {
    const nx = await getJSON(`/api/locations/${curLoc}?page=${locPage + 1}`);
    if (nx) { locPage++; locMems.push(...nx.memories); curLocData.has_more = nx.has_more; renderLocMems(); }
  }
});

/* ---------- add memory ---------- */
Object.assign(IC, {
  upload: '<path d="M12 16V3M7 8l5-5 5 5"/><path d="M4 15v5h16v-5"/>',
  lock: '<rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/>',
  globe: '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c3 3 3 15 0 18M12 3c-3 3-3 15 0 18"/>'
});
const VIS_INFO = {
  Public: ['globe', 'Everyone can see it. It may appear in location stories.'],
  Friends: ['users', 'Only people who follow you.'],
  Private: ['lock', 'Only you. Never used in stories.']
};
const MAX_MB = 5;
let changing = false;
const $f = n => $('f-' + n);
const dirty = () => !!($f('title').value.trim() || $f('body').value.trim() || $('photo').files.length);

function choices() {
  $('themeChips').innerHTML = THEMES.map(t => `<button type="button" role="radio" aria-checked="${theme === t}" class="am-chip ${theme === t ? 'on' : ''}" data-t="${t}"><span class="am-dot" style="--c:${COLORS[t]}"></span>${t}</button>`).join('');
  $('privChips').innerHTML = VIS.map(v => `<button type="button" role="radio" aria-checked="${privacy === v}" class="am-opt ${privacy === v ? 'on' : ''}" data-v="${v}"><span class="am-ico">${ic(VIS_INFO[v][0], 18)}</span><span><b>${v}</b><small>${VIS_INFO[v][1]}</small></span></button>`).join('');
}
$('themeChips').onclick = e => { const b = e.target.closest('button'); if (b) { theme = b.dataset.t; choices(); } };
$('privChips').onclick = e => { const b = e.target.closest('button'); if (b) { privacy = b.dataset.v; choices(); } };

function setErr(name, msg) {
  const el = $('e-' + name); if (el) el.textContent = msg || '';
  const inp = $f(name); if (inp) inp.classList.toggle('bad', !!msg);
}
function clearErrors() { ['place', 'title', 'body', 'photo', 'form'].forEach(n => setErr(n, '')); }
['title', 'body'].forEach(k => $f(k).addEventListener('input', () => {
  $('c-' + k).textContent = $f(k).value.length + ' / ' + $f(k).maxLength;
  if ($f(k).value.trim()) setErr(k, '');
}));
$f('place').addEventListener('input', () => { if ($f('place').value.trim()) setErr('place', ''); });

/* photo: pick, drag and drop, validate, preview */
function clearPhoto() {
  if ($('prevImg').src.startsWith('blob:')) URL.revokeObjectURL($('prevImg').src);
  $('photo').value = ''; $('prevImg').removeAttribute('src');
  $('prev').hidden = true; $('drop').hidden = false;
}
function setPhoto(f) {
  setErr('photo', '');
  if (!f) { clearPhoto(); return; }
  if (!/^image\/(jpeg|png|webp)$/i.test(f.type)) { setErr('photo', 'Please choose a JPG, PNG or WEBP image.'); $('photo').value = ''; return; }
  if (f.size > MAX_MB * 1048576) { setErr('photo', `That image is ${(f.size / 1048576).toFixed(1)} MB. The limit is ${MAX_MB} MB.`); $('photo').value = ''; return; }
  $('prevImg').src = URL.createObjectURL(f);
  $('prevName').textContent = `${f.name} \u00b7 ${(f.size / 1048576).toFixed(1)} MB`;
  $('prev').hidden = false; $('drop').hidden = true;
}
$('drop').onclick = () => $('photo').click();
$('photo').onchange = e => setPhoto(e.target.files[0]);
$('prevX').onclick = clearPhoto;
['dragenter', 'dragover'].forEach(ev => $('drop').addEventListener(ev, e => { e.preventDefault(); $('drop').classList.add('over'); }));
['dragleave', 'drop'].forEach(ev => $('drop').addEventListener(ev, e => { e.preventDefault(); $('drop').classList.remove('over'); }));
$('drop').addEventListener('drop', e => {
  const f = e.dataTransfer.files[0]; if (!f) return;
  try { const dt = new DataTransfer(); dt.items.add(f); $('photo').files = dt.files; } catch (x) {}
  setPhoto(f);
});

/* open / close */
function putMarker() {
  if (pickMarker) map.removeLayer(pickMarker);
  pickMarker = L.marker(picked, { icon: L.divIcon({ html: '<span class="mk" style="--c:#f08a68"><i></i></span>', className: 'mkw', iconSize: [46, 54], iconAnchor: [23, 52] }) }).addTo(map);
}
function stopPick() { pickMode = false; $('banner').hidden = true; map.getContainer().style.cursor = ''; if (pickMarker) { map.removeLayer(pickMarker); pickMarker = null; } }
function openModal() {
  const nl = nearestLoc(picked);
  const d = nl ? Math.round(meters(nl.lat, nl.lng, picked.lat, picked.lng)) : null;
  $('locName').textContent = nl ? nl.name : 'Campus location';
  $('locSub').textContent = `${nl ? d + ' m from this spot' : 'No named place nearby'} \u00b7 ${picked.lat.toFixed(5)}, ${picked.lng.toFixed(5)}`;
  const pl = $f('place');
  if (!pl.value.trim() || pl.dataset.auto === pl.value) { pl.value = nl ? nl.name : ''; pl.dataset.auto = pl.value; }
  choices(); $('modal').hidden = false;
  setTimeout(() => $f('title').focus(), 40);
}
function closeModal() {
  $('modal').hidden = true; $('pinForm').reset(); clearPhoto(); clearErrors();
  $f('place').dataset.auto = ''; $('c-title').textContent = '0 / 70'; $('c-body').textContent = '0 / 500';
  theme = 'Campus Life'; privacy = DEFAULT_VIS; changing = false; setBusy(false); stopPick();
}
function attemptClose() { if (dirty() && !confirm('Discard this memory?')) return; closeModal(); }
function setBusy(b) { const s = $('submitBtn'); s.disabled = b; s.textContent = b ? 'Dropping pin...' : 'Drop pin'; }
function startAdd() { if (!AUTH) { location = '/login'; return; } pickMode = true; $('banner').hidden = false; map.getContainer().style.cursor = 'crosshair'; }
$('addBtn').onclick = startAdd;
$('cancelPick').onclick = () => {
  if (changing) { changing = false; pickMode = false; $('banner').hidden = true; map.getContainer().style.cursor = ''; putMarker(); $('modal').hidden = false; }
  else stopPick();
};
$('cancelForm').onclick = $('closeModal').onclick = attemptClose;
$('modal').onmousedown = e => { if (e.target === $('modal') && !dirty()) closeModal(); };
$('chgLoc').onclick = () => {
  changing = true; $('modal').hidden = true;
  if (pickMarker) { map.removeLayer(pickMarker); pickMarker = null; }
  pickMode = true; $('banner').hidden = false; map.getContainer().style.cursor = 'crosshair';
};
document.addEventListener('keydown', e => { if (e.key === 'Escape' && !$('modal').hidden) { e.stopImmediatePropagation(); attemptClose(); } });

map.on('click', e => {
  if (!pickMode) { closeDrawer(); $('pop').hidden = true; return; }
  if (!campusBounds.contains(e.latlng)) return;
  picked = e.latlng; changing = false; pickMode = false;
  map.getContainer().style.cursor = ''; $('banner').hidden = true;
  putMarker(); openModal();
});

/* validate + submit */
function validate() {
  let ok = true;
  if (!$f('place').value.trim()) { setErr('place', 'Please name the place.'); ok = false; }
  if (!$f('title').value.trim()) { setErr('title', 'Please give your memory a title.'); ok = false; }
  if (!$f('body').value.trim()) { setErr('body', 'Please tell the story of this memory.'); ok = false; }
  if (!ok) { const f = ['place', 'title', 'body'].find(n => !$f(n).value.trim()); if (f) $f(f).focus(); }
  return ok;
}
$('pinForm').onsubmit = async e => {
  e.preventDefault(); clearErrors();
  if (!validate()) return;
  setBusy(true);
  const fd = new FormData($('pinForm'));
  fd.append('lat', picked.lat); fd.append('lng', picked.lng); fd.append('theme', theme); fd.append('visibility', privacy);
  try {
    const r = await post('/api/pins', fd, true);
    if (r.ok) { const p = await r.json(); closeModal(); await load(); selectPin(p.id); return; }
    if (r.status === 422) {
      const j = await r.json(), er = j.errors || {};
      ['place', 'title', 'body', 'photo'].forEach(n => { if (er[n]) setErr(n, er[n][0]); });
      if (er.lat || er.lng) setErr('form', 'That spot is outside the NEMSU campus boundary. Choose a point inside the dashed area.');
      else if (er.theme || er.visibility) setErr('form', 'Please choose a theme and who can see this memory.');
    } else if (r.status === 413) setErr('photo', 'That photo is too large. Try a smaller one.');
    else setErr('form', 'Something went wrong (' + r.status + '). Please try again.');
  } catch (x) { setErr('form', 'Could not reach the server. Check your connection and try again.'); }
  setBusy(false);
};
document.addEventListener('keydown', e => { if (e.key === 'Escape') { closeDrawer(); $('pop').hidden = true; $('legend').hidden = true; } });
function openFromHash() { const m = location.hash.match(/^#pin-(\d+)$/); if (m) selectPin(+m[1]); }
window.addEventListener('hashchange', openFromHash);

load();
</script>
</body>
</html>