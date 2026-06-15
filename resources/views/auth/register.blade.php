@extends('layouts.auth')

@section('content')

<h2 class="auth-title">


Register


</h2>

<form method="POST"
      action="/register">


@csrf

<div class="mb-3">

    <label>Name</label>

    <input type="text"
           name="name"
           class="form-control">

    @error('name')

        <small class="text-danger">

            {{ $message }}

        </small>

    @enderror

</div>

<div class="mb-3">

    <label>Email</label>

    <input type="email"
           name="email"
           class="form-control">

    @error('email')

        <small class="text-danger">

            {{ $message }}

        </small>

    @enderror

</div>

<div class="mb-3">

    <label>Password</label>

    <input type="password"
           name="password"
           class="form-control">

    @error('password')

        <small class="text-danger">

            {{ $message }}

        </small>

    @enderror

</div>

<div class="mb-3">

    <label>Select Role</label>

    <select name="role"
            class="form-control">

        <option value="">

            Select

        </option>

        <option value="user">

            User

        </option>

        <option value="chef">

            Chef

        </option>

    </select>

</div>

<button class="btn btn-primary btn-custom">

    Register

</button>


</form>

@endsection
