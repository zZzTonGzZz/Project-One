@extends('layouts.app')
@section('title', 'Login')
@section("content")
<form action="{{ route('auth.login') }}" method="POST">
    @csrf
    <div class="row mb-3">
        <label for="email" class="col-sm-2 col-form-label">Email</label>
        <div class="col-sm-10">
            <input type="email" id="email" name="email" class="form-control" required>
        </div>
    </div>
    <div class="row mb-3">
        <label for="password" class="col-sm-2 col-form-label">Password</label>
        <div class="col-sm-10">
            <input type="password" id="password" name="password" class="form-control" required>
        </div>   
    </div>
    <div class="row">
        <div class="col-sm-10 offset-sm-2 form-check">
            <input type="checkbox" id="remember" name="remember" class="form-check-input">
            <label for="remember" class="form-check-label">Remember Me</label>
        </div>
    </div>
    <div class="row my-2">
        <div class="col-sm-10 offset-sm-2">
            <button type="submit" class="btn btn-primary me-2">Login</button>
            <a href="{{ route('register') }}">Don't have an account? Register here</a>
        </div>
    </div>
</form>


@endsection