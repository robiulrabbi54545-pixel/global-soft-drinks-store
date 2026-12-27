@extends('layouts.app')

@section('title', 'Reset Password')

@section('content')
<section class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-5">
            <div class="card border shadow-sm rounded-4 p-4 p-md-5 bg-white">
                <p class="small text-uppercase fw-bold text-soif mb-2" style="letter-spacing: 0.12em;">Security</p>
                <h1 class="font-serif display-6 fw-bold mb-2">Reset password</h1>
                <p class="text-muted small mb-4">Choose a strong new password for your {{ config('store.name', 'soif') }} account.</p>

                <form action="{{ route('password.update') }}" method="POST">
                    @csrf
                    <input type="hidden" name="token" value="{{ $request->route('token') }}">

                    <div class="mb-3">
                        <label for="email" class="form-label small fw-semibold text-uppercase">Email Address</label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email', $request->email) }}"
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
                        <label for="password" class="form-label small fw-semibold text-uppercase">New Password</label>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            autocomplete="new-password"
                            class="form-control @error('password') is-invalid @enderror"
                        >
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label small fw-semibold text-uppercase">Confirm New Password</label>
                        <input
                            id="password_confirmation"
                            type="password"
                            name="password_confirmation"
                            required
                            autocomplete="new-password"
                            class="form-control"
                        >
                    </div>

                    <button type="submit" class="btn btn-soif-dark w-100 py-2.5 rounded-pill">
                        Update Password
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
