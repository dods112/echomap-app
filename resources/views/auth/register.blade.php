<x-guest-layout>
  <div class="au-head">
    <h1>Become a contributor</h1>
    <p>Create an account to preserve your memories of the NEMSU Main Campus.</p>
  </div>

  @if ($errors->any())<div class="au-note err" role="alert">Please fix the highlighted fields and try again.</div>@endif

  <form method="POST" action="{{ route('register') }}" class="au-form" data-busy="Creating account..." novalidate>
    @csrf
    <div class="f">
      <label for="name">Full name</label>
      <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus autocomplete="name" class="@error('name') bad @enderror">
      @error('name')<p class="fe">{{ $message }}</p>@enderror
    </div>
    <div class="f">
      <label for="email">Email address</label>
      <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="username" class="@error('email') bad @enderror">
      @error('email')<p class="fe">{{ $message }}</p>@enderror
    </div>
    <div class="f">
      <label for="password">Password</label>
      <div class="pw">
        <input id="password" name="password" type="password" required autocomplete="new-password" class="@error('password') bad @enderror">
        <button type="button" class="tg" data-toggle="password" aria-pressed="false">Show</button>
      </div>
      @error('password')<p class="fe">{{ $message }}</p>@else<p class="hint">At least 8 characters.</p>@enderror
    </div>
    <div class="f">
      <label for="password_confirmation">Confirm password</label>
      <div class="pw">
        <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password">
        <button type="button" class="tg" data-toggle="password_confirmation" aria-pressed="false">Show</button>
      </div>
    </div>
    <button class="au-btn" type="submit">Create account</button>
    <p class="au-legal">By creating an account you agree to the <a href="{{ route('about') }}#guidelines">Community Guidelines</a> and the <a href="{{ route('about') }}#privacy">Privacy Policy</a>.</p>
  </form>

  <p class="au-alt">Already have an account? <a href="{{ route('login') }}">Log in</a></p>
</x-guest-layout>