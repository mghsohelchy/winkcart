@extends('layouts.app')

@section('title', 'Register — Winkcart')

@section('content')
<div class="row justify-content-center">
  <div class="col-md-7 col-lg-6">
    <div class="card shadow-sm">
      <div class="card-header text-center">
        <h4 class="mb-0">Register</h4>
      </div>
      <div class="card-body">
        @if ($errors->any())
          <div class="alert alert-danger">
            <ul class="mb-0">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
          @csrf
          <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input id="name" type="text" class="form-control" name="name"
                   value="{{ old('name') }}" required autofocus autocomplete="name">
          </div>

          <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input id="email" type="email" class="form-control" name="email"
                   value="{{ old('email') }}" required autocomplete="username">
          </div>

          <div class="mb-3">
            <label for="phone" class="form-label">Phone</label>
            <input id="phone" type="number" class="form-control" name="phone"
                   value="{{ old('phone') }}" required>
          </div>

          <div class="mb-3">
            <label for="address" class="form-label">Address</label>
            <input id="address" type="text" class="form-control" name="address"
                   value="{{ old('address') }}" required>
          </div>

          <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input id="password" type="password" class="form-control" name="password"
                   required autocomplete="new-password">
          </div>

          <div class="mb-3">
            <label for="password_confirmation" class="form-label">Confirm Password</label>
            <input id="password_confirmation" type="password" class="form-control"
                   name="password_confirmation" required autocomplete="new-password">
          </div>

          <div class="d-flex justify-content-between align-items-center">
            <a href="{{ route('login') }}" class="small">Already registered?</a>
            <button type="submit" class="btn btn-primary">Register</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
