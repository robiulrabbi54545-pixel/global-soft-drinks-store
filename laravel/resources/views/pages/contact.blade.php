@extends('layouts.app')

@section('title', 'Contact Us')
@section('meta_description', 'Get in touch with questions about orders, stock requests, or drink sourcing.')

@section('content')
<section class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="row g-5 align-items-start">
                <div class="col-lg-5">
                    <p class="small text-uppercase fw-bold text-soif tracking-editorial mb-2">Contact</p>
                    <h1 class="editorial-section-title mb-3">Ask us anything about the cellar.</h1>
                    <p class="small text-muted mb-4">
                        Looking for a restock update, case quantity inquiry, or assistance with an order? Send a message using this form or email us directly.
                    </p>

                    <div class="border-top pt-4 small">
                        <div class="text-uppercase fw-bold text-dark mb-1">Support Email</div>
                        <a href="mailto:{{ config('store.support_email') }}" class="text-soif fw-semibold text-decoration-none">
                            {{ config('store.support_email') }}
                        </a>
                        @if (config('store.support_phone'))
                            <div class="text-uppercase fw-bold text-dark mt-3 mb-1">Phone</div>
                            <div class="text-muted">{{ config('store.support_phone') }}</div>
                        @endif
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="card border rounded-4 bg-white p-4 p-md-5">
                        <form action="{{ route('pages.contact.store') }}" method="POST">
                            @csrf

                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <label for="contact-name" class="form-label small fw-semibold text-uppercase">Full Name</label>
                                    <input id="contact-name" type="text" name="name" value="{{ old('name') }}" required class="form-control @error('name') is-invalid @enderror">
                                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-sm-6">
                                    <label for="contact-email" class="form-label small fw-semibold text-uppercase">Email Address</label>
                                    <input id="contact-email" type="email" name="email" value="{{ old('email') }}" required class="form-control @error('email') is-invalid @enderror">
                                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-12">
                                    <label for="contact-subject" class="form-label small fw-semibold text-uppercase">Subject</label>
                                    <input id="contact-subject" type="text" name="subject" value="{{ old('subject') }}" required class="form-control @error('subject') is-invalid @enderror">
                                    @error('subject') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-12">
                                    <label for="contact-message" class="form-label small fw-semibold text-uppercase">Message</label>
                                    <textarea id="contact-message" name="message" rows="5" required class="form-control @error('message') is-invalid @enderror">{{ old('message') }}</textarea>
                                    @error('message') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-12">
                                    <button type="submit" class="btn btn-soif-dark rounded-pill px-5 py-2">Send Message</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
