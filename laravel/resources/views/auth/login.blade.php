@extends('layouts.app')

@section('title', 'Sign In — ' . config('store.name', 'soif'))

@section('content')
    <section class="mx-auto max-w-[460px] px-6 py-20 lg:py-28">
        <p class="text-xs font-semibold uppercase tracking-[0.14em] text-[#FF3B00]">Account</p>
        <h1 class="mt-2 font-serif text-5xl font-light leading-none text-[#1A1A1A]">Sign in</h1>
        <p class="mt-3 text-sm text-[#5C5552]">View your past orders or manage the storefront.</p>

        <form action="{{ route('login.store') }}" method="POST" class="mt-8 space-y-5">
            @csrf

            <div>
                <label for="login-email" class="block text-xs font-semibold uppercase tracking-[0.1em] text-[#1A1A1A]">Email Address</label>
                <input
                    id="login-email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    class="mt-2 w-full rounded-sm border border-[#D4CCC6] bg-white px-4 py-3 text-sm text-[#1A1A1A] focus:border-[#1A1A1A] focus:outline-none"
                >
                @error('email')
                    <p class="mt-1.5 text-xs text-[#991B1B]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="login-password" class="block text-xs font-semibold uppercase tracking-[0.1em] text-[#1A1A1A]">Password</label>
                <input
                    id="login-password"
                    type="password"
                    name="password"
                    required
                    class="mt-2 w-full rounded-sm border border-[#D4CCC6] bg-white px-4 py-3 text-sm text-[#1A1A1A] focus:border-[#1A1A1A] focus:outline-none"
                >
                @error('password')
                    <p class="mt-1.5 text-xs text-[#991B1B]">{{ $message }}</p>
                @enderror
            </div>

            <label class="inline-flex items-center gap-2.5 text-xs text-[#5C5552] cursor-pointer">
                <input type="checkbox" name="remember" value="1" class="h-4 w-4 accent-[#FF3B00]">
                <span>Keep me signed in</span>
            </label>

            <button
                type="submit"
                class="w-full rounded-full bg-[#1A1A1A] py-3.5 text-xs font-semibold uppercase tracking-[0.14em] text-white transition-colors hover:bg-[#FF3B00]"
            >
                Sign In
            </button>
        </form>

        <p class="mt-8 text-center text-xs text-[#5C5552]">
            New here?
            <a href="{{ route('register') }}" class="font-semibold text-[#1A1A1A] underline underline-offset-4 hover:text-[#FF3B00]">Create an account</a>
        </p>
    </section>
@endsection
