@extends('layouts.app')

@section('title', 'Forgot Password')

@section('content')
<section class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-5">
            <div class="card border shadow-sm rounded-4 p-4 p-md-5 bg-white">
                <p class="small text-uppercase fw-bold text-soif mb-2" style="letter-spacing: 0.12em;">Account Recovery</p>
                <h1 class="font-serif display-6 fw-bold mb-2">Forgot password?</h1>
                <p class="text-muted small mb-4">Enter your account email and we will send you a secure link to choose a new password.</p>

                @if (session('status'))
                    <div class="alert alert-success small border-0 mb-4" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>{{ session('status') }}
                    </div>
                @endif

                <form action="{{ route('password.email') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label for="email" class="form-label small fw-semibold text-uppercase">Email Address</label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="email"
                            class="form-control form-control-lg @error('email') is-invalid @enderror"
                            placeholder="you@example.com"
                        >
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-soif-dark w-100 py-2.5 rounded-pill">
                        Send Reset Link
                    </button>
                </form>

                <div class="text-center mt-4 pt-3 border-top">
                    <a href="{{ route('login') }}" class="small text-decoration-none fw-semibold">
                        <i class="bi bi-arrow-left me-1"></i>Back to Sign In
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
