@extends('layouts.app')

@section('title', 'Create Account — ' . config('store.name', 'soif'))

@section('content')
    <section class="mx-auto max-w-[480px] px-6 py-20 lg:py-28">
        <p class="text-xs font-semibold uppercase tracking-[0.14em] text-[#FF3B00]">Account</p>
        <h1 class="mt-2 font-serif text-5xl font-light leading-none text-[#1A1A1A]">Create account</h1>
        <p class="mt-3 text-sm text-[#5C5552]">Save checkout details and browse your complete order history.</p>

        <form action="{{ route('register.store') }}" method="POST" class="mt-8 space-y-5">
            @csrf

            <div>
                <label for="reg-name" class="block text-xs font-semibold uppercase tracking-[0.1em] text-[#1A1A1A]">Full Name</label>
                <input
                    id="reg-name"
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    autofocus
                    class="mt-2 w-full rounded-sm border border-[#D4CCC6] bg-white px-4 py-3 text-sm text-[#1A1A1A] focus:border-[#1A1A1A] focus:outline-none"
                >
                @error('name')
                    <p class="mt-1.5 text-xs text-[#991B1B]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="reg-email" class="block text-xs font-semibold uppercase tracking-[0.1em] text-[#1A1A1A]">Email Address</label>
                <input
                    id="reg-email"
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

            <div>
                <label for="reg-phone" class="block text-xs font-semibold uppercase tracking-[0.1em] text-[#1A1A1A]">Phone (Optional)</label>
                <input
                    id="reg-phone"
                    type="tel"
                    name="phone"
                    value="{{ old('phone') }}"
                    class="mt-2 w-full rounded-sm border border-[#D4CCC6] bg-white px-4 py-3 text-sm text-[#1A1A1A] focus:border-[#1A1A1A] focus:outline-none"
                >
                @error('phone')
                    <p class="mt-1.5 text-xs text-[#991B1B]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="reg-password" class="block text-xs font-semibold uppercase tracking-[0.1em] text-[#1A1A1A]">Password</label>
                <input
                    id="reg-password"
                    type="password"
                    name="password"
                    required
                    class="mt-2 w-full rounded-sm border border-[#D4CCC6] bg-white px-4 py-3 text-sm text-[#1A1A1A] focus:border-[#1A1A1A] focus:outline-none"
                >
                @error('password')
                    <p class="mt-1.5 text-xs text-[#991B1B]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="reg-password-confirm" class="block text-xs font-semibold uppercase tracking-[0.1em] text-[#1A1A1A]">Confirm Password</label>
                <input
                    id="reg-password-confirm"
                    type="password"
                    name="password_confirmation"
                    required
                    class="mt-2 w-full rounded-sm border border-[#D4CCC6] bg-white px-4 py-3 text-sm text-[#1A1A1A] focus:border-[#1A1A1A] focus:outline-none"
                >
            </div>

            <button
                type="submit"
                class="w-full rounded-full bg-[#1A1A1A] py-3.5 text-xs font-semibold uppercase tracking-[0.14em] text-white transition-colors hover:bg-[#FF3B00]"
            >
                Create Account
            </button>
        </form>

        <p class="mt-8 text-center text-xs text-[#5C5552]">
            Already have an account?
            <a href="{{ route('login') }}" class="font-semibold text-[#1A1A1A] underline underline-offset-4 hover:text-[#FF3B00]">Sign in</a>
        </p>
    </section>
@endsection
