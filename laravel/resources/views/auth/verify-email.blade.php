@extends('layouts.app')

@section('title', 'Verify Email Address')

@section('content')
<section class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-5">
            <div class="card border shadow-sm rounded-4 p-4 p-md-5 bg-white text-center">
                <div class="mb-3">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-soif-peach text-soif" style="width: 64px; height: 64px;">
                        <i class="bi bi-envelope-check fs-3"></i>
                    </span>
                </div>
                <p class="small text-uppercase fw-bold text-soif mb-1" style="letter-spacing: 0.12em;">One Last Step</p>
                <h1 class="font-serif display-6 fw-bold mb-2">Verify your email</h1>
                <p class="text-muted small mb-4">
                    Thanks for joining {{ config('store.legal_name', 'Global Soft Drinks Store') }}! Click the verification link we emailed you to unlock full account access.
                </p>

                @if (session('status') === 'verification-link-sent')
                    <div class="alert alert-success small border-0 text-start mb-4" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>A fresh verification link has been sent to your email address.
                    </div>
                @endif

                <form action="{{ route('verification.send') }}" method="POST" class="d-grid mb-3">
                    @csrf
                    <button type="submit" class="btn btn-soif py-2.5 rounded-pill">
                        Resend Verification Email
                    </button>
                </form>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-link btn-sm text-muted text-decoration-none">
                        <i class="bi bi-box-arrow-right me-1"></i>Sign out
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
