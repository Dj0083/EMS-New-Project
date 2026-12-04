@extends('layouts.portal')
@section('title', 'Visitor sign in')
@section('content')
<section class="auth-section"><div class="auth-card"><div class="auth-mark">E</div><span class="portal-kicker">Welcome back</span><h1>Sign in to your account</h1><p>Save your place in the community and manage your profile.</p>
    @if($errors->any())<div class="form-alert" role="alert">{{ $errors->first() }}</div>@endif
    <form method="POST" action="{{ route('portal.authenticate') }}">@csrf
        <label for="email">Email address</label><input id="email" name="email" type="email" autocomplete="email" value="{{ old('email') }}" required autofocus>
        <label for="password">Password</label><input id="password" name="password" type="password" autocomplete="current-password" required>
        <label class="remember-row"><input type="checkbox" name="remember" value="1"> Keep me signed in</label>
        <button class="portal-button portal-button-dark auth-submit" type="submit">Sign in</button>
    </form>
    <p class="auth-switch">New here? <a href="{{ route('portal.register') }}">Create a visitor account</a></p>
    <a class="auth-admin-link" href="{{ route('admin.login') }}">Administrator? Go to the admin portal →</a>
</div></section>
@endsection
