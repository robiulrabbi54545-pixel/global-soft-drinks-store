@extends('layouts.app')

@section('title', 'Sign In')

@section('content')
<section class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-5">
            <div class="card border shadow-sm rounded-4 p-4 p-md-5 bg-white">
                <p class="small text-uppercase fw-bold text-soif tracking-editorial mb-2">Account</p>
                <h1 class="font-serif display-5 fw-bold mb-2">Sign in</h1>
                <p class="text-muted small mb-4">View your past orders or manage the storefront.</p>

                @if (session('status'))
                    <div class="alert alert-success small border-0 mb-4" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>{{ session('status') }}
                    </div>
                @endif

                <form action="{{ route('login.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="login-email" class="form-label small fw-semibold text-uppercase">Email Address</label>
                        <input
                            id="login-email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="email"
                            class="form-control @error('email') is-invalid @enderror"
                        >
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <label for="login-password" class="form-label small fw-semibold text-uppercase mb-1">Password</label>
                            <a href="{{ route('password.request') }}" class="small text-muted text-decoration-none">Forgot password?</a>
                        </div>
                        <input
                            id="login-password"
                            type="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            class="form-control @error('password') is-invalid @enderror"
                        >
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-check mb-4">
                        <input id="login-remember" type="checkbox" name="remember" value="1" class="form-check-input">
                        <label for="login-remember" class="form-check-label small text-muted">Keep me signed in</label>
                    </div>

                    <button type="submit" class="btn btn-soif-dark w-100 rounded-pill py-2">Sign In</button>
                </form>

                <p class="text-center small text-muted mt-4 mb-0 pt-3 border-top">
                    New here?
                    <a href="{{ route('register') }}" class="fw-semibold text-dark text-decoration-underline">Create an account</a>
                </p>
            </div>
        </div>
    </div>
</section>
@endsection
