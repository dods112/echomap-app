@php
  $first = \Illuminate\Support\Str::of($user->name)->explode(' ')->first();
  $status = session('status');
  $msgs = [
    'profile-updated' => 'Your profile was saved.', 'password-updated' => 'Your password was updated.',
    'memory-updated' => 'Memory updated.', 'memory-deleted' => 'Memory deleted.',
    'privacy-updated' => 'Privacy settings saved.', 'avatar-updated' => 'Profile picture updated.', 'avatar-removed' => 'Profile picture removed.',
  ];
  $statusTab = [
    'profile-updated' => 'personal', 'avatar-updated' => 'personal', 'avatar-removed' => 'personal',
    'password-updated' => 'security', 'memory-updated' => 'memories', 'memory-deleted' => 'memories', 'privacy-updated' => 'privacy',
  ];
  $tab = 'overview'; $forced = false;
  if ($errors->updatePassword->any()) { $tab = 'security'; $forced = true; }
  elseif ($errors->userDeletion->any()) { $tab = 'account'; $forced = true; }
  elseif ($errors->memory->any()) { $tab = 'memories'; $forced = true; }
  elseif ($errors->avatar->any() || $errors->has('name') || $errors->has('email')) { $tab = 'personal'; $forced = true; }
  elseif ($errors->has('default_visibility')) { $tab = 'privacy'; $forced = true; }
  elseif ($status && isset($statusTab[$status])) { $tab = $statusTab[$status]; $forced = true; }
  $toastErr = $errors->avatar->first() ?: $errors->memory->first() ?: ($errors->first('default_visibility') ?: null);
  $defVis = $user->default_visibility ?: 'Public';
  $visInfo = [
    'Public' => 'Everyone can see it, including visitors who are not logged in. Public memories may be used in AI location stories.',
    'Friends' => 'Only people who follow you can see it. Never shown to visitors and never used in stories.',
    'Private' => 'Only you can see it. Never shown to anyone else and never used in stories.',
  ];
  $nav = ['overview' => 'Overview', 'personal' => 'Personal Information', 'memories' => 'My Memories', 'saved' => 'Saved Memories', 'security' => 'Account Security', 'privacy' => 'Privacy Settings', 'account' => 'Account'];
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>My Account &middot; Echo-Map</title>
<link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Cpath fill='%23f28a6a' d='M12 2a8 8 0 0 0-8 8c0 5 8 12 8 12s8-7 8-12a8 8 0 0 0-8-8Zm0 11a3 3 0 1 1 0-6 3 3 0 0 1 0 6Z'/%3E%3C/svg%3E">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=DM+Serif+Display:ital@0;1&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/echomap-profile.css') }}?v={{ filemtime(public_path('css/echomap-profile.css')) }}">
</head>
<body class="pf" data-memories="{{ url('/profile/memories') }}">
<a class="skip" href="#main">Skip to content</a>

<header class="pf-bar">
  <div class="pf-w pf-bar-in">
    <a class="pf-brand" href="{{ route('home') }}"><span class="pf-mark"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><span>Echo<em>&mdash;</em>Map</span></a>
    <a class="pf-btn ghost sm" href="{{ route('map') }}">Open campus map</a>
  </div>
</header>

<div class="toasts" id="toasts" aria-live="polite">
  @if($status && isset($msgs[$status]))<div class="toast ok" role="status">{{ $msgs[$status] }}</div>@endif
  @if($toastErr)<div class="toast bad" role="alert">{{ $toastErr }}</div>@endif
</div>

<main id="main" class="pf-w">
  {{-- identity --}}
  <section class="pf-head" aria-label="Your profile">
    <div class="pf-id">
      <form id="avForm" method="POST" action="{{ route('profile.avatar') }}" enctype="multipart/form-data">
        @csrf
        <input type="file" id="avIn" name="avatar" accept="image/jpeg,image/png,image/webp" hidden>
        <button type="button" class="pf-av" id="avBtn" aria-label="Change profile picture">
          @if($user->avatar_url)<img src="{{ $user->avatar_url }}" alt="">@else<span>{{ $user->initials }}</span>@endif
          <i class="pf-avc"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 8h3l2-3h6l2 3h3v11H4z"/><circle cx="12" cy="13" r="3.5"/></svg></i>
        </button>
      </form>
      <div class="pf-idt">
        <h1>{{ $user->name }}</h1>
        <p>{{ $user->email }}</p>
        <p class="pf-since">Member since {{ $user->created_at->format('F Y') }}@if($user->is_admin) <span class="pill v-admin">Administrator</span>@endif</p>
      </div>
      <div class="pf-ha"><button type="button" class="pf-btn" data-go="personal">Edit Profile</button></div>
    </div>
    <div class="pf-stats">
      <div><b>{{ number_format($stats['memories']) }}</b><span>Memories created</span></div>
      <div><b id="stat-saved">{{ number_format($stats['saved']) }}</b><span>Saved memories</span></div>
      <div><b>{{ number_format($stats['comments']) }}</b><span>Comments</span></div>
      <div><b>{{ number_format($stats['reactions']) }}</b><span>Reactions received</span></div>
    </div>
  </section>

  <div class="pf-grid">
    <nav class="pf-nav" aria-label="Profile sections">
      @foreach($nav as $k => $label)
        <button type="button" data-tab="{{ $k }}">{{ $label }}@if($k === 'memories')<em>{{ $stats['memories'] }}</em>@elseif($k === 'saved')<em id="nav-saved">{{ $stats['saved'] }}</em>@endif</button>
      @endforeach
    </nav>

    <div class="pf-main">
      {{-- OVERVIEW --}}
      <section class="pf-sec" id="sec-overview" hidden>
        <h2>Welcome back, {{ $first }}</h2>
        <p class="sub">Your memories of the NEMSU Main Campus, in one place.</p>
        <div class="cards2">
          <a class="card-a" href="{{ route('map') }}"><b>Explore the campus map</b><span>Browse memories, locations and stories.</span></a>
          <a class="card-a" href="{{ route('map') }}"><b>Add a memory</b><span>Open the map and click a spot to pin it.</span></a>
        </div>
        <div class="sh"><h3>Recent memories</h3>@if($mine->count() > 3)<button type="button" class="lnk" data-go="memories">View all</button>@endif</div>
        @forelse($mine->take(3) as $m)
          <article class="row">
            <div class="row-main"><a class="row-t" href="{{ route('map') }}#pin-{{ $m->id }}">{{ $m->title }}</a><p class="row-s">{{ $m->place }} &middot; {{ $m->created_at->format('M j, Y') }}</p></div>
            <span class="pill v-{{ strtolower($m->visibility) }}">{{ $m->visibility }}</span>
          </article>
        @empty
          <div class="empty"><b>You have not added any memories yet</b><p>Open the map, click a spot on campus, and tell the story of what happened there.</p><a class="pf-btn sm" href="{{ route('map') }}">Open the map</a></div>
        @endforelse
      </section>

      {{-- PERSONAL INFORMATION --}}
      <section class="pf-sec" id="sec-personal" hidden>
        <h2>Personal information</h2>
        <p class="sub">Your name and email address.</p>

        <div class="block">
          <h3>Profile picture</h3>
          <div class="av-row">
            <span class="pf-av static">@if($user->avatar_url)<img src="{{ $user->avatar_url }}" alt="">@else<span>{{ $user->initials }}</span>@endif</span>
            <div>
              <div class="btns"><button type="button" class="pf-btn ghost sm" id="avBtn2">{{ $user->avatar_url ? 'Change photo' : 'Upload photo' }}</button>
              @if($user->avatar_url)
                <form method="POST" action="{{ route('profile.avatar.remove') }}" style="display:inline">@csrf @method('delete')<button class="pf-btn ghost sm" type="submit">Remove</button></form>
              @endif</div>
              <p class="hint">JPG, PNG or WEBP, up to 2 MB.</p>
              @if($errors->avatar->first())<p class="err">{{ $errors->avatar->first() }}</p>@endif
              <p class="err" id="avErr"></p>
            </div>
          </div>
        </div>

        <form method="POST" action="{{ route('profile.update') }}" id="infoForm" class="block" data-busy="Saving..." data-orig-name="{{ $user->name }}" data-orig-email="{{ $user->email }}" novalidate>
          @csrf @method('patch')
          <div class="f"><label for="name">Display name</label><input class="in @if($errors->has('name')) bad @endif" id="name" name="name" type="text" value="{{ old('name', $user->name) }}" maxlength="255" required autocomplete="name"><p class="err">{{ $errors->first('name') }}</p></div>
          <div class="f"><label for="email">Email address</label><input class="in @if($errors->has('email')) bad @endif" id="email" name="email" type="email" value="{{ old('email', $user->email) }}" maxlength="255" required autocomplete="username"><p class="err">{{ $errors->first('email') }}</p></div>
          <div class="actions"><button class="pf-btn" id="saveInfo" type="submit" disabled>Save changes</button><span class="dirty" id="dirty" hidden>Unsaved changes</span></div>
        </form>
      </section>

      {{-- MY MEMORIES --}}
      <section class="pf-sec" id="sec-memories" hidden>
        <h2>My memories</h2>
        <p class="sub">Memories you created. Only you can edit or delete them.</p>
        @forelse($mine as $m)
          <article class="row">
            <div class="row-main">
              <a class="row-t" href="{{ route('map') }}#pin-{{ $m->id }}">{{ $m->title }}</a>
              <p class="row-s">{{ $m->place }} &middot; {{ $m->created_at->format('M j, Y') }} &middot; {{ $m->comments_count }} {{ $m->comments_count === 1 ? 'comment' : 'comments' }} &middot; {{ $m->reactions_count }} {{ $m->reactions_count === 1 ? 'reaction' : 'reactions' }}</p>
            </div>
            <span class="pill v-{{ strtolower($m->visibility) }}">{{ $m->visibility }}</span>
            <div class="row-a">
              <button type="button" class="pf-btn ghost sm" data-edit data-id="{{ $m->id }}" data-title="{{ $m->title }}" data-place="{{ $m->place }}" data-body="{{ $m->body }}" data-theme="{{ $m->theme }}" data-vis="{{ $m->visibility }}">Edit</button>
              <button type="button" class="pf-btn danger sm" data-del data-id="{{ $m->id }}" data-title="{{ $m->title }}">Delete</button>
            </div>
          </article>
        @empty
          <div class="empty"><b>No memories yet</b><p>Your memories will be listed here once you add them on the map.</p><a class="pf-btn sm" href="{{ route('map') }}">Open the map</a></div>
        @endforelse
      </section>

      {{-- SAVED --}}
      <section class="pf-sec" id="sec-saved" hidden>
        <h2>Saved memories</h2>
        <p class="sub">Memories you bookmarked. Ones that are no longer visible to you are hidden.</p>
        <div id="savedList">
        @forelse($saved as $s)
          <article class="row" data-saved="{{ $s->id }}">
            <div class="row-main"><a class="row-t" href="{{ route('map') }}#pin-{{ $s->id }}">{{ $s->title }}</a><p class="row-s">{{ $s->place }} &middot; {{ $s->created_at->format('M j, Y') }} &middot; by {{ $s->user->name }}</p></div>
            <div class="row-a"><button type="button" class="pf-btn ghost sm" data-unsave="{{ $s->id }}">Remove</button></div>
          </article>
        @empty
        @endforelse
        </div>
        <div class="empty" id="savedEmpty" @if($saved->count()) hidden @endif><b>Nothing saved yet</b><p>Tap the bookmark on any memory in the map to keep it here.</p><a class="pf-btn sm" href="{{ route('map') }}">Browse memories</a></div>
      </section>

      {{-- SECURITY --}}
      <section class="pf-sec" id="sec-security" hidden>
        <h2>Account security</h2>
        <p class="sub">Use a long, unique password. Passwords are stored securely hashed.</p>
        <form method="POST" action="{{ route('password.update') }}" class="block" data-busy="Updating..." novalidate>
          @csrf @method('put')
          <div class="f"><label for="cp">Current password</label>
            <div class="pw"><input class="in @if($errors->updatePassword->first('current_password')) bad @endif" id="cp" name="current_password" type="password" autocomplete="current-password" required><button type="button" class="tg" data-toggle="cp" aria-pressed="false">Show</button></div>
            <p class="err">{{ $errors->updatePassword->first('current_password') }}</p></div>
          <div class="f"><label for="np">New password</label>
            <div class="pw"><input class="in @if($errors->updatePassword->first('password')) bad @endif" id="np" name="password" type="password" autocomplete="new-password" required><button type="button" class="tg" data-toggle="np" aria-pressed="false">Show</button></div>
            <div class="meter" aria-hidden="true"><i></i><i></i><i></i><i></i></div><p class="meter-l" id="meterL">Enter a new password</p>
            <ul class="reqs" id="reqs">
              <li data-r="len"><span></span>At least 8 characters <em>Required</em></li>
              <li data-r="mix"><span></span>Upper and lower case letters <em>Recommended</em></li>
              <li data-r="num"><span></span>At least one number <em>Recommended</em></li>
              <li data-r="sym"><span></span>At least one symbol <em>Recommended</em></li>
            </ul>
            <p class="err">{{ $errors->updatePassword->first('password') }}</p></div>
          <div class="f"><label for="cn">Confirm new password</label>
            <div class="pw"><input class="in" id="cn" name="password_confirmation" type="password" autocomplete="new-password" required><button type="button" class="tg" data-toggle="cn" aria-pressed="false">Show</button></div>
            <p class="hint" id="matchL"></p></div>
          <div class="actions"><button class="pf-btn" type="submit">Update password</button></div>
        </form>
      </section>

      {{-- PRIVACY --}}
      <section class="pf-sec" id="sec-privacy" hidden>
        <h2>Privacy settings</h2>
        <p class="sub">Choose who sees your memories by default. Each memory can still be set individually.</p>
        <form method="POST" action="{{ route('profile.privacy') }}" class="block" data-busy="Saving..." novalidate>
          @csrf @method('patch')
          <h3>Default visibility for new memories</h3>
          <div class="opts">
            @foreach($visInfo as $v => $d)
              <label class="opt"><input type="radio" name="default_visibility" value="{{ $v }}" {{ $defVis === $v ? 'checked' : '' }}><span><b>{{ $v }}</b><small>{{ $d }}</small></span></label>
            @endforeach
          </div>
          <p class="err">{{ $errors->first('default_visibility') }}</p>
          <p class="hint">This only sets the starting choice in the Add Memory form. Your existing memories keep their current setting, and visibility is always enforced by the server.</p>
          <div class="actions"><button class="pf-btn" type="submit">Save privacy settings</button></div>
        </form>
        <div class="block">
          <h3>Your memories by visibility</h3>
          <div class="vgrid">
            @foreach(['Public', 'Friends', 'Private'] as $v)
              <div><b>{{ $byVis[$v] ?? 0 }}</b><span class="pill v-{{ strtolower($v) }}">{{ $v }}</span></div>
            @endforeach
          </div>
          <p class="hint">Change a single memory in <button type="button" class="lnk" data-go="memories">My Memories</button>. Memories are never featured on the homepage.</p>
        </div>
      </section>

      {{-- ACCOUNT --}}
      <section class="pf-sec" id="sec-account" hidden>
        <h2>Account</h2>
        <p class="sub">Your account details and session.</p>
        <div class="block">
          <dl class="kv">
            <div><dt>Name</dt><dd>{{ $user->name }}</dd></div>
            <div><dt>Email</dt><dd>{{ $user->email }}</dd></div>
            <div><dt>Member since</dt><dd>{{ $user->created_at->format('F j, Y') }}</dd></div>
            <div><dt>Account type</dt><dd>{{ $user->is_admin ? 'Administrator' : 'Contributor' }}</dd></div>
          </dl>
          <form method="POST" action="{{ route('logout') }}">@csrf<button class="pf-btn ghost" type="submit">Log out</button></form>
        </div>
        <div class="block danger-zone">
          <h3>Delete account</h3>
          <p class="hint" style="margin-top:0">This permanently deletes your account, your memories and their photos, your comments, reactions and saved places. It cannot be undone.</p>
          <button type="button" class="pf-btn danger" id="openDel">Delete my account</button>
        </div>
      </section>
    </div>
  </div>
</main>

{{-- edit memory --}}
<dialog class="dlg" id="editDlg" aria-labelledby="editT">
  <form method="POST" id="editForm" data-busy="Saving..." novalidate>
    @csrf @method('patch')
    <div class="dlg-h"><h3 id="editT">Edit memory</h3><button type="button" class="x" data-close aria-label="Close">&times;</button></div>
    <div class="dlg-b">
      @if($errors->memory->any())<p class="err" style="margin-bottom:12px">{{ $errors->memory->first() }}</p>@endif
      <div class="f"><label for="e-title">Title</label><input class="in" id="e-title" name="title" maxlength="70" required></div>
      <div class="f"><label for="e-place">Place name</label><input class="in" id="e-place" name="place" maxlength="255" required></div>
      <div class="f"><label for="e-body">Your memory</label><textarea class="in" id="e-body" name="body" maxlength="500" required></textarea></div>
      <div class="two">
        <div class="f"><label for="e-theme">Theme</label><select class="in" id="e-theme" name="theme"><option>Campus Life</option><option>Friendship</option><option>History</option></select></div>
        <div class="f"><label for="e-vis">Who can see this?</label><select class="in" id="e-vis" name="visibility"><option>Public</option><option>Friends</option><option>Private</option></select></div>
      </div>
      <p class="hint">The pinned location and photo can&rsquo;t be changed here.</p>
    </div>
    <div class="dlg-f"><button type="button" class="pf-btn ghost" data-close>Cancel</button><button type="submit" class="pf-btn">Save changes</button></div>
  </form>
</dialog>

{{-- delete memory --}}
<dialog class="dlg" id="delDlg" aria-labelledby="delT">
  <form method="POST" id="delForm" data-busy="Deleting..." novalidate>
    @csrf @method('delete')
    <div class="dlg-h"><h3 id="delT">Delete this memory?</h3><button type="button" class="x" data-close aria-label="Close">&times;</button></div>
    <div class="dlg-b"><p><b id="delName"></b> will be permanently deleted with its photo, comments and reactions. This cannot be undone.</p></div>
    <div class="dlg-f"><button type="button" class="pf-btn ghost" data-close>Cancel</button><button type="submit" class="pf-btn danger">Delete memory</button></div>
  </form>
</dialog>

{{-- delete account --}}
<dialog class="dlg" id="accDlg" aria-labelledby="accT">
  <form method="POST" action="{{ route('profile.destroy') }}" data-busy="Deleting..." novalidate>
    @csrf @method('delete')
    <div class="dlg-h"><h3 id="accT">Delete your account?</h3><button type="button" class="x" data-close aria-label="Close">&times;</button></div>
    <div class="dlg-b">
      <p>This permanently removes your account and everything you shared. Enter your password and type <b>DELETE</b> to confirm.</p>
      <div class="f"><label for="dp">Password</label><input class="in @if($errors->userDeletion->first('password')) bad @endif" id="dp" name="password" type="password" autocomplete="current-password" required><p class="err">{{ $errors->userDeletion->first('password') }}</p></div>
      <div class="f"><label for="dc">Type DELETE to confirm</label><input class="in @if($errors->userDeletion->first('confirm')) bad @endif" id="dc" name="confirm" autocomplete="off" required><p class="err">{{ $errors->userDeletion->first('confirm') }}</p></div>
    </div>
    <div class="dlg-f"><button type="button" class="pf-btn ghost" data-close>Cancel</button><button type="submit" class="pf-btn danger" id="accGo" disabled>Delete account</button></div>
  </form>
</dialog>

<script>
(function () {
  var $ = function (id) { return document.getElementById(id); };
  var TABS = ['overview', 'personal', 'memories', 'saved', 'security', 'privacy', 'account'];
  var START = @json($tab), FORCED = @json($forced);
  var OPEN_ACC = @json($errors->userDeletion->any());
  var OPEN_EDIT = @json($errors->memory->any());
  var base = document.body.dataset.memories;
  var csrf = document.querySelector('meta[name="csrf-token"]').content;
  var dirty = false;

  /* tabs */
  function show(t, push) {
    if (TABS.indexOf(t) < 0) t = 'overview';
    TABS.forEach(function (k) { $('sec-' + k).hidden = k !== t; });
    document.querySelectorAll('[data-tab]').forEach(function (b) {
      var on = b.dataset.tab === t; b.classList.toggle('on', on);
      if (on) b.setAttribute('aria-current', 'page'); else b.removeAttribute('aria-current');
    });
    if (push !== false) history.replaceState(null, '', '#' + t);
  }
  document.querySelectorAll('[data-tab]').forEach(function (b) { b.onclick = function () { show(b.dataset.tab); }; });
  document.addEventListener('click', function (e) {
    var g = e.target.closest('[data-go]'); if (g) { show(g.dataset.go); window.scrollTo({ top: 0, behavior: 'smooth' }); }
  });
  var h = location.hash.slice(1);
  show(FORCED ? START : (TABS.indexOf(h) >= 0 ? h : 'overview'), false);
  window.addEventListener('hashchange', function () { var x = location.hash.slice(1); if (TABS.indexOf(x) >= 0) show(x, false); });

  /* toasts */
  document.querySelectorAll('.toast.ok').forEach(function (t) { setTimeout(function () { t.classList.add('out'); }, 4500); });

  /* busy state on forms */
  document.querySelectorAll('form[data-busy]').forEach(function (f) {
    f.addEventListener('submit', function () {
      dirty = false;
      var s = f.querySelector('button[type=submit]:not([disabled])') || f.querySelector('button[type=submit]');
      setTimeout(function () { if (s) { s.disabled = true; s.textContent = f.dataset.busy; } }, 0);
    });
  });

  /* avatar */
  function pickAvatar() { $('avIn').click(); }
  $('avBtn').onclick = pickAvatar;
  if ($('avBtn2')) $('avBtn2').onclick = pickAvatar;
  $('avIn').onchange = function () {
    var f = this.files[0]; if (!f) return;
    var err = $('avErr'); err.textContent = '';
    if (!/^image\/(jpeg|png|webp)$/i.test(f.type)) { show('personal'); err.textContent = 'Please choose a JPG, PNG or WEBP image.'; this.value = ''; return; }
    if (f.size > 2 * 1048576) { show('personal'); err.textContent = 'That photo is ' + (f.size / 1048576).toFixed(1) + ' MB. The limit is 2 MB.'; this.value = ''; return; }
    $('avForm').submit();
  };

  /* personal info: unsaved indicator */
  var info = $('infoForm');
  function checkDirty() {
    dirty = info.name.value !== info.dataset.origName || info.email.value !== info.dataset.origEmail;
    $('saveInfo').disabled = !dirty; $('dirty').hidden = !dirty;
  }
  info.addEventListener('input', checkDirty); checkDirty();
  window.addEventListener('beforeunload', function (e) { if (dirty) { e.preventDefault(); e.returnValue = ''; } });

  /* password: show/hide, strength, match */
  document.querySelectorAll('[data-toggle]').forEach(function (b) {
    b.onclick = function () {
      var i = $(b.dataset.toggle), s = i.type === 'password';
      i.type = s ? 'text' : 'password'; b.textContent = s ? 'Hide' : 'Show'; b.setAttribute('aria-pressed', s ? 'true' : 'false');
    };
  });
  var np = $('np'), cn = $('cn');
  function strength() {
    var v = np.value, r = {
      len: v.length >= 8, mix: /[a-z]/.test(v) && /[A-Z]/.test(v), num: /\d/.test(v), sym: /[^A-Za-z0-9]/.test(v)
    };
    document.querySelectorAll('#reqs li').forEach(function (li) { li.classList.toggle('ok', !!r[li.dataset.r]); });
    var score = !v ? 0 : (!r.len ? 1 : 1 + (r.mix ? 1 : 0) + (r.num ? 1 : 0) + (r.sym ? 1 : 0) + (v.length >= 12 ? 1 : 0));
    var lvl = !v ? 0 : Math.min(4, Math.max(1, !r.len ? 1 : score - 1));
    var names = ['Enter a new password', 'Weak', 'Fair', 'Good', 'Strong'];
    document.querySelector('.meter').dataset.lvl = lvl;
    $('meterL').textContent = names[lvl];
    match();
  }
  function match() {
    var m = $('matchL');
    if (!cn.value) { m.textContent = ''; m.className = 'hint'; return; }
    var ok = cn.value === np.value; m.textContent = ok ? 'Passwords match' : 'Passwords do not match yet'; m.className = ok ? 'hint good' : 'hint';
  }
  np.addEventListener('input', strength); cn.addEventListener('input', match);

  /* dialogs */
  document.querySelectorAll('dialog [data-close]').forEach(function (b) { b.onclick = function () { b.closest('dialog').close(); }; });
  document.querySelectorAll('dialog').forEach(function (d) { d.addEventListener('mousedown', function (e) { if (e.target === d) d.close(); }); });
  var ed = $('editDlg'), ef = $('editForm');
  document.querySelectorAll('[data-edit]').forEach(function (b) {
    b.onclick = function () {
      ef.action = base + '/' + b.dataset.id;
      $('e-title').value = b.dataset.title; $('e-place').value = b.dataset.place; $('e-body').value = b.dataset.body;
      $('e-theme').value = b.dataset.theme; $('e-vis').value = b.dataset.vis; ed.showModal();
    };
  });
  document.querySelectorAll('[data-del]').forEach(function (b) {
    b.onclick = function () { $('delForm').action = base + '/' + b.dataset.id; $('delName').textContent = '\u201C' + b.dataset.title + '\u201D'; $('delDlg').showModal(); };
  });
  $('openDel').onclick = function () { $('accDlg').showModal(); };
  var dc = $('dc'); dc.addEventListener('input', function () { $('accGo').disabled = dc.value !== 'DELETE'; });
  if (OPEN_ACC) { $('accDlg').showModal(); $('accGo').disabled = dc.value !== 'DELETE'; }

  /* unsave */
  document.querySelectorAll('[data-unsave]').forEach(function (b) {
    b.onclick = function () {
      b.disabled = true;
      fetch('/api/pins/' + b.dataset.unsave + '/save', { method: 'POST', headers: { 'X-CSRF-TOKEN': csrf, Accept: 'application/json' } })
        .then(function (r) { if (!r.ok) throw 0; b.closest('.row').remove(); var n = document.querySelectorAll('#savedList .row').length; $('stat-saved').textContent = n; $('nav-saved').textContent = n; if (!n) $('savedEmpty').hidden = false; })
        .catch(function () { b.disabled = false; });
    };
  });
})();
</script>
</body>
</html>