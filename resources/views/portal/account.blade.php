@extends('layouts.portal')
@section('title', 'My account')
@section('content')
<section class="page-intro"><div class="portal-container"><span class="portal-kicker">Your space</span><h1>My account</h1><p>Update your profile and sign-in details.</p></div></section>
<section class="portal-section portal-container account-layout">
    @if(session('status'))<div class="account-status">{{ session('status') }}</div>@endif
    <form class="account-card" method="POST" action="{{ route('portal.account.profile') }}">@csrf @method('PUT')<span class="portal-kicker">Profile</span><h2>Your details</h2>
        <label for="name">Name</label><input id="name" name="name" value="{{ old('name', $user->name) }}" required>
        <label for="email">Email address</label><input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required>
        @if($errors->has('name') || $errors->has('email'))<p class="field-error">{{ $errors->first('name') ?: $errors->first('email') }}</p>@endif
        <button class="portal-button portal-button-dark" type="submit">Save profile</button>
    </form>
    <form class="account-card" method="POST" action="{{ route('portal.account.password') }}">@csrf @method('PUT')<span class="portal-kicker">Security</span><h2>Change password</h2>
        <label for="current_password">Current password</label><input id="current_password" name="current_password" type="password" autocomplete="current-password" required>
        <label for="new_password">New password</label><input id="new_password" name="password" type="password" autocomplete="new-password" minlength="8" required>
        <label for="new_password_confirmation">Confirm new password</label><input id="new_password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="8" required>
        @if($errors->has('current_password') || $errors->has('password'))<p class="field-error">{{ $errors->first('current_password') ?: $errors->first('password') }}</p>@endif
        <button class="portal-button portal-button-dark" type="submit">Update password</button>
    </form>
</section>
@endsection
