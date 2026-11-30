<x-guest-layout>
  <div class="au-head">
    <h1>Welcome back</h1>
    <p>Log in to pin and explore memories on the NEMSU Main Campus.</p>
  </div>

  @if (session('status'))<div class="au-note ok" role="status">{{ session('status') }}</div>@endif
  @if ($errors->any())<div class="au-note err" role="alert">{{ $errors->first('email') ?: $errors->first() }}</div>@endif

  <form method="POST" action="{{ route('login') }}" class="au-form" data-busy="Logging in..." novalidate>
    @csrf
    <div class="f">
      <label for="email">Email address</label>
      <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="@error('email') bad @enderror">
    </div>
    <div class="f">
      <div class="lr">
        <label for="password">Password</label>
        @if (Route::has('password.request'))<a href="{{ route('password.request') }}">Forgot password?</a>@endif
      </div>
      <div class="pw">
        <input id="password" name="password" type="password" required autocomplete="current-password" class="@error('email') bad @enderror">
        <button type="button" class="tg" data-toggle="password" aria-pressed="false">Show</button>
      </div>
    </div>
    <label class="ck"><input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}><span>Keep me logged in on this device</span></label>
    <button class="au-btn" type="submit">Log in</button>
  </form>

  <p class="au-alt">New to Echo-Map? <a href="{{ route('register') }}">Create an account</a></p>
</x-guest-layout>