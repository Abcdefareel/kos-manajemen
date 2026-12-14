@extends('layouts.app')

@section('title', 'Masuk - huni')

@section('auth_shell')
    {{-- Latar belakang bergelombang hijau & aksen hangat dinamis khusus halaman login --}}
    <div aria-hidden="true" class="pointer-events-none fixed inset-0 overflow-hidden bg-gradient-to-br from-[#DCEFE5] via-[#F4F2EA] to-[#D6EAE1]">
        <div class="absolute -left-28 -top-28 size-96 rounded-full bg-[#4FB38E]/25 blur-3xl"></div>
        <div class="absolute -bottom-32 -right-24 size-[30rem] rounded-full bg-[#E8B261]/22 blur-3xl"></div>
        <div class="absolute right-[18%] top-[12%] size-72 rounded-full bg-[#2D8A6B]/18 blur-3xl"></div>

        <svg viewBox="0 0 2880 720" preserveAspectRatio="none" class="login-wave-slow absolute bottom-0 left-0 h-[80vh] w-[200%] will-change-transform">
            <path d="M0,410 C180,310 360,510 540,410 C720,310 900,510 1080,410 C1260,310 1440,510 1620,410 C1800,310 1980,510 2160,410 C2340,310 2520,510 2700,410 C2790,360 2835,385 2880,410" fill="none" stroke="#164E43" stroke-opacity="0.24" stroke-width="2.75"/>
            <path d="M0,470 C240,350 480,590 720,470 C960,350 1200,590 1440,470 C1680,350 1920,590 2160,470 C2400,350 2640,590 2880,470" fill="none" stroke="#2D8A6B" stroke-opacity="0.34" stroke-width="2.5"/>
            <path d="M0,535 C240,445 480,625 720,535 C960,445 1200,625 1440,535 C1680,445 1920,625 2160,535 C2400,445 2640,625 2880,535" fill="none" stroke="#E5A855" stroke-opacity="0.38" stroke-width="2.25"/>
            <path d="M0,595 C240,520 480,670 720,595 C960,520 1200,670 1440,595 C1680,520 1920,670 2160,595 C2400,520 2640,670 2880,595" fill="none" stroke="#4FB38E" stroke-opacity="0.48" stroke-width="2.5"/>
            <path d="M0,620 C180,560 360,680 540,620 C720,560 900,680 1080,620 C1260,560 1440,680 1620,620 C1800,560 1980,680 2160,620 C2340,560 2520,680 2700,620 C2790,590 2835,605 2880,620 L2880,720 L0,720 Z" fill="#2D8A6B" fill-opacity="0.1"/>
        </svg>

        <svg viewBox="0 0 2880 720" preserveAspectRatio="none" class="login-wave-medium absolute inset-x-0 top-0 h-[62vh] w-[200%] will-change-transform">
            <path d="M0,120 C240,210 480,30 720,120 C960,210 1200,30 1440,120 C1680,210 1920,30 2160,120 C2400,210 2640,30 2880,120" fill="none" stroke="#2D8A6B" stroke-opacity="0.24" stroke-width="2.25"/>
            <path d="M0,210 C180,295 360,125 540,210 C720,295 900,125 1080,210 C1260,295 1440,125 1620,210 C1800,295 1980,125 2160,210 C2340,295 2520,125 2700,210 C2790,252 2835,231 2880,210" fill="none" stroke="#D97A52" stroke-opacity="0.25" stroke-width="2"/>
            <path d="M0,305 C240,225 480,385 720,305 C960,225 1200,385 1440,305 C1680,225 1920,385 2160,305 C2400,225 2640,385 2880,305" fill="none" stroke="#4FB38E" stroke-opacity="0.42" stroke-width="2.25"/>
        </svg>
    </div>

    <div class="relative z-10 w-full max-w-5xl max-h-[calc(100dvh-2rem)] overflow-hidden rounded-[32px] bg-surface/95 p-4 shadow-[0_24px_64px_rgb(22_78_67/16%)] ring-1 ring-white/80 backdrop-blur-md sm:p-5 lg:p-6">
        <div aria-hidden="true" class="pointer-events-none absolute -right-20 -top-20 size-72 rounded-full bg-[#F7D08A]/30 blur-3xl"></div>
        <div aria-hidden="true" class="pointer-events-none absolute -bottom-24 left-1/2 size-72 rounded-full bg-[#4FB38E]/20 blur-3xl"></div>

        <div class="relative grid items-stretch gap-5 lg:grid-cols-12 lg:gap-7">
            <section class="relative hidden flex-col justify-between overflow-hidden rounded-[26px] bg-[#205040] px-7 pt-7 pb-0 text-white sm:px-8 sm:pt-8 lg:col-span-6 lg:flex">
                <div aria-hidden="true" class="pointer-events-none absolute -right-16 -top-16 size-56 rounded-full bg-[#4FB38E]/25 blur-3xl"></div>
                <div aria-hidden="true" class="pointer-events-none absolute -left-16 top-1/3 size-44 rounded-full bg-[#E8B261]/18 blur-3xl"></div>

                <div class="relative max-w-sm">
                    <span class="inline-flex items-center gap-2 rounded-full bg-white/12 px-3.5 py-1 text-[11px] font-bold uppercase tracking-[0.14em] text-[#F7D08A] ring-1 ring-white/15">
                        <span class="size-2 rounded-full bg-[#F7D08A]"></span>
                        Manajemen Kos Modern
                    </span>
                    <h2 class="mt-3.5 text-3xl font-extrabold leading-tight tracking-tight xl:text-[34px]">
                        Kelola kos <span class="text-[#F7D08A]">lebih mudah</span> dengan huni
                    </h2>
                    <p class="mt-2 text-sm leading-6 text-[#DCEBE1]">
                        Pantau kamar, data penyewa, dan booking dalam satu dasbor yang sederhana dan teratur.
                    </p>
                </div>

                <div class="relative -mx-4 mt-1 flex flex-1 items-end justify-center sm:-mx-5">
                    <img
                        src="{{ asset('images/login-kos-tight.jpg') }}"
                        alt="Ilustrasi 3D pengelola kos dan bangunan kos yang rapi"
                        class="w-[92%] max-w-none max-h-[370px] object-contain object-bottom [mask-image:radial-gradient(ellipse_at_center,black_76%,transparent_100%)]"
                    >
                </div>
            </section>

            <section class="relative flex flex-col justify-center px-2 py-4 sm:px-6 lg:col-span-6 lg:px-8">
                <div class="mx-auto w-full max-w-sm">
                    <a href="{{ route('login') }}" class="flex items-center justify-center gap-2.5 text-primary-dark">
                        <span class="relative flex size-10 items-center justify-center rounded-2xl bg-gradient-to-br from-primary-dark to-[#2D8A6B] text-white shadow-[0_10px_24px_rgb(31_106_85/32%)]">
                            <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5 12 3l9 7.5V21H3v-10.5Z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 21v-6h6v6"/>
                            </svg>
                            <span class="absolute -right-0.5 -top-0.5 size-2.5 rounded-full bg-[#F5B969] ring-2 ring-white"></span>
                        </span>
                        <span class="text-2xl font-extrabold tracking-tight">huni</span>
                    </a>

                    <h1 class="mt-6 text-center text-2xl font-extrabold tracking-tight text-ink sm:text-[26px]">
                        Selamat Datang Kembali
                    </h1>
                    <p class="mt-1.5 text-center text-sm text-muted">
                        Silakan masuk ke akun Anda
                    </p>

                    <form method="POST" action="{{ route('login.store') }}" class="mt-7 space-y-4">
                        @csrf

                        <div>
                            <label for="email" class="sr-only">Email</label>
                            <div class="relative">
                                <svg viewBox="0 0 24 24" class="pointer-events-none absolute left-3.5 top-1/2 size-4 -translate-y-1/2 text-[#2D8A6B]" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                    <rect x="3" y="5" width="18" height="14" rx="2.5"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m4 7 8 6 8-6"/>
                                </svg>
                                <input
                                    id="email"
                                    name="email"
                                    type="email"
                                    value="{{ old('email') }}"
                                    autocomplete="username"
                                    placeholder="Email"
                                    required
                                    autofocus
                                    aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                                    @if($errors->has('email')) aria-describedby="email-error" @endif
                                    class="w-full rounded-xl border border-[#CFE0D6] bg-[#F5FAF7] py-3.5 pl-10 pr-4 text-sm text-ink placeholder:text-muted/80 transition focus:border-[#2D8A6B] focus:bg-surface focus:ring-4 focus:ring-[#4FB38E]/25"
                                >
                            </div>
                            @error('email')
                                <p id="email-error" class="mt-1.5 text-xs font-semibold text-danger" role="alert">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password" class="sr-only">Password</label>
                            <div class="relative">
                                <svg viewBox="0 0 24 24" class="pointer-events-none absolute left-3.5 top-1/2 size-4 -translate-y-1/2 text-[#2D8A6B]" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                    <rect x="4" y="11" width="16" height="9" rx="2"/>
                                    <path stroke-linecap="round" d="M8 11V8a4 4 0 0 1 8 0v3"/>
                                </svg>
                                <input
                                    id="password"
                                    name="password"
                                    type="password"
                                    autocomplete="current-password"
                                    placeholder="Password"
                                    required
                                    aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                                    @if($errors->has('password')) aria-describedby="password-error" @endif
                                    class="w-full rounded-xl border border-[#CFE0D6] bg-[#F5FAF7] py-3.5 pl-10 pr-11 text-sm text-ink placeholder:text-muted/80 transition focus:border-[#2D8A6B] focus:bg-surface focus:ring-4 focus:ring-[#4FB38E]/25"
                                >
                                <button
                                    type="button"
                                    data-toggle-password="password"
                                    aria-label="Tampilkan atau sembunyikan password"
                                    class="absolute right-2.5 top-1/2 flex size-8 -translate-y-1/2 items-center justify-center rounded-lg text-muted transition hover:bg-periwinkle hover:text-primary-dark"
                                >
                                    <svg data-eye-off viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.9 5.2A9.7 9.7 0 0 1 12 5c5 0 9 4 10 7-.4 1.2-1.2 2.6-2.4 3.8M6.3 6.3C4.4 7.6 3 9.7 2 12c1 3 5 7 10 7 1.9 0 3.7-.5 5.2-1.4"/>
                                    </svg>
                                    <svg data-eye-on viewBox="0 0 24 24" class="hidden size-4" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.8-7 10-7 10 7 10 7-3.8 7-10 7-10-7-10-7Z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>
                                </button>
                            </div>
                            @error('password')
                                <p id="password-error" class="mt-1.5 text-xs font-semibold text-danger" role="alert">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center justify-between pt-0.5">
                            <label class="inline-flex cursor-pointer items-center gap-2 text-xs font-medium text-muted">
                                <input
                                    type="checkbox"
                                    name="remember"
                                    value="1"
                                    @checked(old('remember'))
                                    class="size-4 rounded border-neutral accent-[#2D8A6B]"
                                >
                                <span>Ingat saya</span>
                            </label>
                        </div>

                        <button
                            type="submit"
                            class="mt-2 w-full rounded-xl bg-gradient-to-r from-[#164E43] via-[#1F6A55] to-[#2D8A6B] px-5 py-3.5 text-sm font-bold text-white shadow-[0_12px_28px_rgb(31_106_85/30%)] transition hover:brightness-105 active:scale-[0.99]"
                        >
                            Masuk
                        </button>
                    </form>

                    <p class="mt-7 text-center text-xs text-muted">
                        Belum punya akun?
                        <a href="{{ route('register') }}" class="font-bold text-[#1F6A55] hover:text-[#D97A52] hover:underline">
                            Daftar sebagai pemilik kos
                        </a>
                    </p>
                </div>
            </section>
        </div>
    </div>

    <script>
        document.querySelectorAll('[data-toggle-password]').forEach((button) => {
            button.addEventListener('click', () => {
                const input = document.getElementById(button.dataset.togglePassword);
                if (!input) return;
                const showing = input.type === 'text';
                input.type = showing ? 'password' : 'text';
                button.querySelector('[data-eye-off]').classList.toggle('hidden', !showing);
                button.querySelector('[data-eye-on]').classList.toggle('hidden', showing);
            });
        });
    </script>
@endsection
