@extends('layouts.app')

@section('title', 'Contact Us — ' . config('store.name', 'soif'))
@section('meta_description', 'Get in touch with questions about orders, stock requests, or drink sourcing.')

@section('content')
    <section class="mx-auto max-w-[1040px] px-6 py-20 lg:px-12 lg:py-28">
        <div class="grid gap-14 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <p class="text-xs font-semibold uppercase tracking-[0.14em] text-[#FF3B00]">Contact</p>
                <h1 class="mt-3 font-serif text-[clamp(2.5rem,4.5vw,3.75rem)] font-light leading-[1.04] text-[#1A1A1A]">
                    Ask us anything about the cellar.
                </h1>
                <p class="mt-5 text-sm leading-relaxed text-[#5C5552]">
                    Looking for a restock update, case quantity inquiry, or assistance with an order? Send a message using this form or email us directly.
                </p>

                <div class="mt-8 pt-6 border-t border-[#E8E2DE] text-sm">
                    <p class="text-xs font-semibold uppercase tracking-[0.12em] text-[#1A1A1A]">Support Email</p>
                    <a
                        href="mailto:{{ config('store.support_email') }}"
                        class="mt-1 inline-block text-[#5C5552] hover:text-[#FF3B00] transition-colors"
                    >
                        {{ config('store.support_email') }}
                    </a>
                </div>
            </div>

            <div class="lg:col-span-7">
                <form action="{{ route('pages.contact.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <div class="grid gap-6 sm:grid-cols-2">
                        <div>
                            <label for="contact-name" class="block text-xs font-semibold uppercase tracking-[0.1em] text-[#1A1A1A]">Full Name</label>
                            <input
                                id="contact-name"
                                type="text"
                                name="name"
                                value="{{ old('name') }}"
                                required
                                class="mt-2 w-full rounded-sm border border-[#D4CCC6] bg-white px-4 py-3 text-sm text-[#1A1A1A] focus:border-[#1A1A1A] focus:outline-none"
                            >
                            @error('name')
                                <p class="mt-1.5 text-xs text-[#991B1B]">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="contact-email" class="block text-xs font-semibold uppercase tracking-[0.1em] text-[#1A1A1A]">Email Address</label>
                            <input
                                id="contact-email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                class="mt-2 w-full rounded-sm border border-[#D4CCC6] bg-white px-4 py-3 text-sm text-[#1A1A1A] focus:border-[#1A1A1A] focus:outline-none"
                            >
                            @error('email')
                                <p class="mt-1.5 text-xs text-[#991B1B]">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="contact-subject" class="block text-xs font-semibold uppercase tracking-[0.1em] text-[#1A1A1A]">Subject</label>
                        <input
                            id="contact-subject"
                            type="text"
                            name="subject"
                            value="{{ old('subject') }}"
                            required
                            class="mt-2 w-full rounded-sm border border-[#D4CCC6] bg-white px-4 py-3 text-sm text-[#1A1A1A] focus:border-[#1A1A1A] focus:outline-none"
                        >
                        @error('subject')
                            <p class="mt-1.5 text-xs text-[#991B1B]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="contact-message" class="block text-xs font-semibold uppercase tracking-[0.1em] text-[#1A1A1A]">Message</label>
                        <textarea
                            id="contact-message"
                            name="message"
                            rows="5"
                            required
                            class="mt-2 w-full rounded-sm border border-[#D4CCC6] bg-white px-4 py-3 text-sm text-[#1A1A1A] focus:border-[#1A1A1A] focus:outline-none"
                        >{{ old('message') }}</textarea>
                        @error('message')
                            <p class="mt-1.5 text-xs text-[#991B1B]">{{ $message }}</p>
                        @enderror
                    </div>

                    <button
                        type="submit"
                        class="rounded-full bg-[#1A1A1A] px-8 py-3.5 text-xs font-semibold uppercase tracking-[0.14em] text-white transition-colors hover:bg-[#FF3B00]"
                    >
                        Send Message
                    </button>
                </form>
            </div>
        </div>
    </section>
@endsection
