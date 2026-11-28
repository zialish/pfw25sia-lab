@extends('layouts.auth.app')

@section('content')
<div class="bg-white shadow border-0 rounded border-light p-4 p-lg-5 w-100">

    <div class="text-center mb-4">
        <h1 class="h3 mb-0">Login</h1>
        <p class="text-muted">Silakan masuk ke akun kamu</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('auth.login') }}">
        @csrf

        <div class="form-group mb-4">
            <label for="email">Email</label>
            <input
                type="email"
                name="email"
                id="email"
                class="form-control"
                placeholder="nama@email.com"
                value="{{ old('email') }}"
                autocomplete="email"
                required
                autofocus
            >
        </div>

        <div class="form-group mb-4">
            <label for="password">Password</label>
            <input
                type="password"
                name="password"
                id="password"
                class="form-control"
                placeholder="Password"
                autocomplete="current-password"
                required
            >
        </div>

        <div class="form-check mb-4">
            <input
                class="form-check-input"
                type="checkbox"
                name="remember"
                value="1"
                id="remember"
            >
            <label class="form-check-label" for="remember">
                Remember me
            </label>
        </div>

        <div class="d-grid">
            <button type="submit" class="btn btn-primary">
                Sign in
            </button>
        </div>
    </form>
</div>
@endsection
