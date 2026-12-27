@extends('layouts.app')

@section('title', 'Profile & Addresses')

@section('content')
<section class="container py-5">
    <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3 mb-4 pb-3 border-bottom">
        <div>
            <a href="{{ route('account.dashboard') }}" class="small text-muted text-decoration-none"><i class="bi bi-arrow-left me-1"></i>Back to Account</a>
            <h1 class="font-serif display-5 fw-bold mb-0 mt-1">Profile &amp; Addresses</h1>
        </div>
    </div>

    <div class="row g-4">
        {{-- Profile & Password --}}
        <div class="col-lg-5">
            <div class="card border rounded-4 bg-white p-4 mb-4">
                <h2 class="h5 font-serif fw-bold mb-3">Profile Information</h2>

                <form action="{{ route('user-profile-information.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="profile-name" class="form-label small fw-semibold text-uppercase">Full Name</label>
                        <input id="profile-name" type="text" name="name" value="{{ old('name', $user->name) }}" required class="form-control @error('name', 'updateProfileInformation') is-invalid @enderror">
                        @error('name', 'updateProfileInformation')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="profile-email" class="form-label small fw-semibold text-uppercase">Email Address</label>
                        <input id="profile-email" type="email" name="email" value="{{ old('email', $user->email) }}" required class="form-control @error('email', 'updateProfileInformation') is-invalid @enderror">
                        @error('email', 'updateProfileInformation')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="profile-phone" class="form-label small fw-semibold text-uppercase">Phone</label>
                        <input id="profile-phone" type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control">
                    </div>

                    <button type="submit" class="btn btn-soif-dark rounded-pill px-4">Save Profile</button>
                </form>
            </div>

            <div class="card border rounded-4 bg-white p-4">
                <h2 class="h5 font-serif fw-bold mb-3">Update Password</h2>

                <form action="{{ route('user-password.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="current_password" class="form-label small fw-semibold text-uppercase">Current Password</label>
                        <input id="current_password" type="password" name="current_password" required autocomplete="current-password" class="form-control @error('current_password', 'updatePassword') is-invalid @enderror">
                        @error('current_password', 'updatePassword')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="new_password" class="form-label small fw-semibold text-uppercase">New Password</label>
                        <input id="new_password" type="password" name="password" required autocomplete="new-password" class="form-control @error('password', 'updatePassword') is-invalid @enderror">
                        @error('password', 'updatePassword')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="new_password_confirmation" class="form-label small fw-semibold text-uppercase">Confirm New Password</label>
                        <input id="new_password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="form-control">
                    </div>

                    <button type="submit" class="btn btn-soif-outline rounded-pill px-4">Change Password</button>
                </form>
            </div>
        </div>

        {{-- Saved Addresses --}}
        <div class="col-lg-7" id="addresses">
            <div class="card border rounded-4 bg-white p-4 mb-4">
                <h2 class="h5 font-serif fw-bold mb-3">Saved Delivery Addresses</h2>

                @if ($addresses->isEmpty())
                    <p class="text-muted small mb-0">No saved addresses yet. Add one below for faster checkout.</p>
                @else
                    <div class="row g-3">
                        @foreach ($addresses as $address)
                            <div class="col-md-6">
                                <div class="border rounded-3 p-3 h-100 d-flex flex-column justify-content-between bg-soif-cream">
                                    <div>
                                        <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                            <span class="fw-bold small">{{ $address->label }}</span>
                                            @if ($address->is_default)
                                                <span class="badge bg-dark-subtle text-dark border small">Default</span>
                                            @endif
                                        </div>
                                        <div class="small fw-semibold">{{ $address->recipient_name }}</div>
                                        <div class="small text-muted">{{ $address->address_line }}</div>
                                        <div class="small text-muted">{{ $address->city }}{{ $address->state ? ', ' . $address->state : '' }} {{ $address->postal_code }}</div>
                                        <div class="small text-muted">{{ $address->country }}</div>
                                        <div class="small text-muted mt-1"><i class="bi bi-telephone me-1"></i>{{ $address->phone }}</div>
                                    </div>
                                    <form action="{{ route('account.addresses.destroy', $address) }}" method="POST" class="mt-3 pt-2 border-top">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">Remove</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="card border rounded-4 bg-white p-4">
                <h2 class="h5 font-serif fw-bold mb-3">Add New Address</h2>

                <form action="{{ route('account.addresses.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="addr-label" class="form-label small fw-semibold text-uppercase">Label</label>
                            <input id="addr-label" type="text" name="label" value="{{ old('label', 'Home') }}" required class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label for="addr-recipient" class="form-label small fw-semibold text-uppercase">Recipient Name</label>
                            <input id="addr-recipient" type="text" name="recipient_name" value="{{ old('recipient_name', $user->name) }}" required class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label for="addr-phone" class="form-label small fw-semibold text-uppercase">Phone</label>
                            <input id="addr-phone" type="text" name="phone" value="{{ old('phone', $user->phone) }}" required class="form-control">
                        </div>
                        <div class="col-12">
                            <label for="addr-line" class="form-label small fw-semibold text-uppercase">Street Address</label>
                            <input id="addr-line" type="text" name="address_line" value="{{ old('address_line') }}" required class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label for="addr-city" class="form-label small fw-semibold text-uppercase">City</label>
                            <input id="addr-city" type="text" name="city" value="{{ old('city') }}" required class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label for="addr-state" class="form-label small fw-semibold text-uppercase">State / Region</label>
                            <input id="addr-state" type="text" name="state" value="{{ old('state') }}" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label for="addr-postal" class="form-label small fw-semibold text-uppercase">Postal Code</label>
                            <input id="addr-postal" type="text" name="postal_code" value="{{ old('postal_code') }}" required class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label for="addr-country" class="form-label small fw-semibold text-uppercase">Country</label>
                            <input id="addr-country" type="text" name="country" value="{{ old('country', 'India') }}" required class="form-control">
                        </div>
                        <div class="col-md-6 d-flex align-items-end">
                            <div class="form-check mb-2">
                                <input id="addr-default" type="checkbox" name="is_default" value="1" class="form-check-input">
                                <label for="addr-default" class="form-check-label small">Set as default address</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-soif rounded-pill px-4">Save Address</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
