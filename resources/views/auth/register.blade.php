@extends('auth.layout')

@section('title', 'Create an account')
@section('heading', 'Join the neighborhood')
@section('intro', 'Create your account to step inside Catster and start exploring.')

@section('content')
  @if ($errors->any())
    <div class="error-box" role="alert">{{ $errors->first() }}</div>
  @endif

  <form method="POST" action="{{ route('register.store') }}">
    @csrf
    <div class="field">
      <label for="name">Your name</label>
      <input id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" maxlength="100" required autofocus>
    </div>
    <div class="field">
      <label for="email">Email address</label>
      <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required>
    </div>
    <div class="field">
      <label for="password">Password</label>
      <input id="password" name="password" type="password" autocomplete="new-password" minlength="8" required>
    </div>
    <div class="field">
      <label for="password_confirmation">Confirm password</label>
      <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="8" required>
    </div>
    <button class="submit" type="submit">Create account</button>
  </form>

  <p class="switch">Already have an account? <a href="{{ route('login') }}">Log in</a></p>
  <p class="privacy-note">Your account is stored securely on this app's server. Your cat collection and sightings are still saved in this browser.</p>
@endsection
