@extends('layouts.app')

@section('title', 'Create Account')

@section('content')
<section class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-5">
            <div class="card border shadow-sm rounded-4 p-4 p-md-5 bg-white">
                <p class="small text-uppercase fw-bold text-soif tracking-editorial mb-2">Account</p>
                <h1 class="font-serif display-5 fw-bold mb-2">Create account</h1>
                <p class="text-muted small mb-4">Save checkout details and browse your complete order history.</p>

                <form action="{{ route('register.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="reg-name" class="form-label small fw-semibold text-uppercase">Full Name</label>
                        <input id="reg-name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" class="form-control @error('name') is-invalid @enderror">
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="reg-email" class="form-label small fw-semibold text-uppercase">Email Address</label>
                        <input id="reg-email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" class="form-control @error('email') is-invalid @enderror">
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="reg-phone" class="form-label small fw-semibold text-uppercase">Phone (Optional)</label>
                        <input id="reg-phone" type="tel" name="phone" value="{{ old('phone') }}" autocomplete="tel" class="form-control @error('phone') is-invalid @enderror">
                        @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="reg-password" class="form-label small fw-semibold text-uppercase">Password</label>
                        <input id="reg-password" type="password" name="password" required autocomplete="new-password" class="form-control @error('password') is-invalid @enderror">
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <label for="reg-password-confirm" class="form-label small fw-semibold text-uppercase">Confirm Password</label>
                        <input id="reg-password-confirm" type="password" name="password_confirmation" required autocomplete="new-password" class="form-control">
                    </div>

                    <button type="submit" class="btn btn-soif-dark w-100 rounded-pill py-2">Create Account</button>
                </form>

                <p class="text-center small text-muted mt-4 mb-0 pt-3 border-top">
                    Already have an account?
                    <a href="{{ route('login') }}" class="fw-semibold text-dark text-decoration-underline">Sign in</a>
                </p>
            </div>
        </div>
    </div>
</section>
@endsection
