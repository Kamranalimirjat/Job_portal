@extends('layouts.app')
@section('content')
<div class="row justify-content-center">
  <div class="col-md-6">
    <h3>Login</h3>
    <form method="POST" action="{{ route('login') }}">
      @csrf
      <div class="mb-2">
        <input name="email" type="email" class="form-control" placeholder="Email" required>
      </div>
      <div class="mb-2">
        <input name="password" type="password" class="form-control" placeholder="Password" required>
      </div>
      <div class="mb-2">
        <input type="checkbox" name="remember"> Remember me
      </div>
      <button class="btn btn-primary">Login</button>
    </form>
  </div>
</div>
@endsection
