@extends('layouts.app')
@section('content')
<div class="row justify-content-center">
  <div class="col-md-6">
    <h3>Register</h3>
    <form method="POST" action="{{ route('register') }}">
      @csrf
      <div class="mb-2">
        <input name="name" class="form-control" placeholder="Full name" required>
      </div>
      <div class="mb-2">
        <input name="email" type="email" class="form-control" placeholder="Email" required>
      </div>
      <div class="mb-2">
        <select name="role" class="form-select" required>
          <option value="seeker">Job Seeker</option>
          <option value="employer">Employer</option>
        </select>
      </div>
      <div class="mb-2">
        <input name="company" class="form-control" placeholder="Company (if employer)">
      </div>
      <div class="mb-2">
        <input name="password" type="password" class="form-control" placeholder="Password" required>
      </div>
      <div class="mb-2">
        <input name="password_confirmation" type="password" class="form-control" placeholder="Confirm Password" required>
      </div>
      <button class="btn btn-primary">Register</button>
    </form>
  </div>
</div>
@endsection
