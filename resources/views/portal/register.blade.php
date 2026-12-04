@extends('layouts.portal')
@section('title', 'Create an account')
@section('content')
<section class="auth-section"><div class="auth-card"><div class="auth-mark">E</div><span class="portal-kicker">Join the community</span><h1>Create your account</h1><p>Visitor accounts can browse events and manage their own profile.</p>
    @if($errors->any())<div class="form-alert" role="alert">{{ $errors->first() }}</div>@endif
    <form method="POST" action="{{ route('portal.register.store') }}">@csrf
        <label for="name">Full name</label><input id="name" name="name" type="text" autocomplete="name" value="{{ old('name') }}" required autofocus>
        <label for="email">Email address</label><input id="email" name="email" type="email" autocomplete="email" value="{{ old('email') }}" required>
        <label for="password">Password</label><input id="password" name="password" type="password" autocomplete="new-password" minlength="8" required>
        <label for="password_confirmation">Confirm password</label><input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="8" required>
        <button class="portal-button portal-button-dark auth-submit" type="submit">Create visitor account</button>
    </form>
    <p class="auth-switch">Already registered? <a href="{{ route('portal.login') }}">Sign in</a></p>
    <p class="auth-policy-note">Visitor accounts are read-only. Administrator access is assigned separately.</p>
</div></section>
@endsection
