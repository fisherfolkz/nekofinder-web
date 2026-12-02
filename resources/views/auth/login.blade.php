@extends('auth.layout')

@section('title', 'Log in')
@section('heading', 'Welcome back')
@section('intro', 'Log in to explore the neighborhood cat map and your field guide.')

@section('content')
  @if ($errors->any())
    <div class="error-box" role="alert">{{ $errors->first() }}</div>
  @endif

  <form method="POST" action="{{ route('login.store') }}">
    @csrf
    <div class="field">
      <label for="email">Email address</label>
      <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
    </div>
    <div class="field">
      <label for="password">Password</label>
      <input id="password" name="password" type="password" autocomplete="current-password" required>
    </div>
    <label class="remember" for="remember">
      <input id="remember" name="remember" type="checkbox" value="1" @checked(old('remember'))>
      Keep me signed in
    </label>
    <button class="submit" type="submit">Log in</button>
  </form>

  <p class="switch">New to Catster? <a href="{{ route('register') }}">Create an account</a></p>
@endsection
