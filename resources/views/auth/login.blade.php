@extends('layouts.portal')
@section('title', 'Administrator sign in')
@section('content')
<section class="auth-section"><div class="auth-card"><div class="auth-mark">E</div><span class="portal-kicker">Administrator access</span><h1>Admin portal</h1><p>Sign in to manage events, participants, results, and event records.</p>
    @if($errors->any())<div class="form-alert" role="alert">{{ $errors->first() }}</div>@endif
    <form method="POST" action="{{ route('admin.authenticate') }}">@csrf
        <label for="email">Administrator email</label><input id="email" name="email" type="email" autocomplete="username" value="{{ old('email') }}" required autofocus>
        <label for="password">Password</label><input id="password" name="password" type="password" autocomplete="current-password" required>
        <label class="remember-row"><input type="checkbox" name="remember" value="1"> Keep me signed in</label>
        <button class="portal-button portal-button-dark auth-submit" type="submit">Sign in to admin</button>
    </form>
    <p class="auth-switch">Looking for events? <a href="{{ route('portal.home') }}">Return to the visitor portal</a></p>
</div></section>
@endsection
