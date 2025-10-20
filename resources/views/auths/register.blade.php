@extends('layouts.app')
@section('title', 'Register')
@section("content")
<form action="{{ route("register") }}" method="post">
    @csrf
    <div class="row mb-2">
        <label for="name" class="col-sm-2 col-form-label">Name:</label>
        <div class="col-sm-10">
            <input type="text" class="form-control" id="name" name="name" required>
        </div>
    </div>
    <div class="row mb-2">
        <label for="email" class="col-sm-2 col-form-label">Email</label>
        <div class="col-sm-10">
            <input type="text" class="form-control" id="email" name="email" required>
        </div>
    </div>
    <div class="row mb-2">
        <label for="password" class="col-sm-2 col-form-label">Password</label>
        <div class="col-sm-10">
            <input type="password" class="form-control" id="password" name="password" required>
        </div>
    </div>
    <div class="row mb-2">
        <label for="password_confirmation" class="col-sm-2 col-form-label">Confirm Password</label>
        <div class="col-sm-10">
            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
        </div>
    </div>
    <button type="submit" class="btn btn-sm btn-primary">Register</button>
</form>
@endsection
