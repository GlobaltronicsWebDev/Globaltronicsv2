<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Admin Login | Globaltronics CMS</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon-32x32.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        fontFamily: { sans: ['Poppins', 'sans-serif'] },
                        colors: { brand: { 600: '#0047ba', 700: '#003896' } }
                    }
                }
            }
        </script>
    @endif
</head>
<body class="min-h-full bg-slate-100 font-sans text-slate-900 antialiased">
    <main class="min-h-screen flex items-center justify-center p-4 sm:p-8">
        <div class="grid w-full max-w-5xl overflow-hidden rounded-3xl bg-white shadow-2xl shadow-slate-900/10 lg:min-h-[620px] lg:grid-cols-[1.05fr_0.95fr]">
            <section class="relative hidden flex-col justify-between overflow-hidden bg-[#082b61] p-10 text-white lg:flex xl:p-14">
                <div class="absolute -right-28 -top-24 h-80 w-80 rounded-full border-[48px] border-white/5"></div>
                <div class="absolute -bottom-36 -left-24 h-96 w-96 rounded-full bg-blue-500/15 blur-3xl"></div>

                <div class="relative z-10 max-w-md py-12">
                    <p class="mb-4 text-xs font-semibold uppercase tracking-[0.22em] text-blue-200">Globaltronics</p>
                    <h1 class="text-4xl font-semibold leading-tight tracking-tight xl:text-5xl">Your business,<br>in one place.</h1>
                    <p class="mt-5 max-w-sm text-sm leading-7 text-blue-100/80">
                        A central workspace for managing website content, enquiries, and your digital services.
                    </p>
                    <div class="mt-9 flex items-center gap-3 text-sm text-blue-100/90">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl border border-white/15 bg-white/10">
                            <i class="fa-solid fa-shield-halved text-sm"></i>
                        </span>
                        Secure administrator access
                    </div>
                </div>

                <p class="relative z-10 text-xs text-blue-200/70">&copy; {{ date('Y') }} Globaltronics. All rights reserved.</p>
            </section>

            <section class="flex items-center justify-center px-6 py-10 sm:px-12 lg:px-10 xl:px-16">
                <div class="w-full max-w-md">
                    <a href="{{ url('/') }}" class="mb-10 inline-flex items-center gap-2 text-xs font-medium text-slate-500 transition hover:text-[#0047ba] lg:hidden">
                        <i class="fa-solid fa-arrow-left"></i>
                        <span>Back to website</span>
                    </a>

                    <div class="mb-8">
                        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#0047ba]">Admin portal</p>
                        <h2 class="mt-3 text-3xl font-semibold tracking-tight text-slate-900">Welcome back</h2>
                        <p class="mt-2 text-sm leading-6 text-slate-500">Sign in to continue to your workspace.</p>
                    </div>

                    @if(session('info'))
                        <div class="mb-5 flex items-start gap-3 rounded-xl border border-blue-100 bg-blue-50 px-4 py-3 text-sm text-blue-800" role="status">
                            <i class="fa-solid fa-circle-info mt-0.5"></i>
                            <span>{{ session('info') }}</span>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="mb-5 flex items-start gap-3 rounded-xl border border-red-100 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
                            <i class="fa-solid fa-circle-exclamation mt-0.5"></i>
                            <div>
                                @foreach($errors->all() as $error)
                                    <p>{{ $error }}</p>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-5">
                        @csrf
                        <div>
                            <label for="email" class="mb-2 block text-sm font-medium text-slate-700">Email address</label>
                            <div class="relative">
                                <i class="fa-regular fa-envelope pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-sm text-slate-400"></i>
                                <input id="email" name="email" type="email" autocomplete="username" required autofocus
                                       value="{{ old('email', '') }}" placeholder="name@company.com"
                                       class="w-full rounded-xl border border-slate-200 bg-white py-3.5 pl-11 pr-4 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-[#0047ba] focus:ring-4 focus:ring-blue-100">
                            </div>
                        </div>

                        <div>
                            <label for="password" class="mb-2 block text-sm font-medium text-slate-700">Password</label>
                            <div class="relative">
                                <i class="fa-solid fa-lock pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-sm text-slate-400"></i>
                                <input id="password" name="password" type="password" autocomplete="current-password" required
                                       placeholder="Enter your password"
                                       class="w-full rounded-xl border border-slate-200 bg-white py-3.5 pl-11 pr-12 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-[#0047ba] focus:ring-4 focus:ring-blue-100">
                                <button type="button" onclick="togglePasswordVisibility()" aria-label="Show password" aria-pressed="false"
                                        class="absolute right-3 top-1/2 -translate-y-1/2 rounded-lg p-2 text-slate-400 transition hover:text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-200">
                                    <i id="password-toggle-icon" class="fa-regular fa-eye text-sm" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>

                        <label class="flex cursor-pointer items-center gap-2.5 text-sm text-slate-600">
                            <input type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-300 text-[#0047ba] focus:ring-[#0047ba]">
                            <span>Remember this device</span>
                        </label>

                        <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-xl bg-[#0047ba] px-5 py-3.5 text-sm font-semibold text-white shadow-lg shadow-blue-900/15 transition hover:bg-[#003896] focus:outline-none focus:ring-4 focus:ring-blue-200">
                            <span>Sign in</span>
                            <i class="fa-solid fa-arrow-right text-xs"></i>
                        </button>
                    </form>

                    <div class="mt-8 border-t border-slate-100 pt-5 text-center">
                        <a href="{{ url('/') }}" class="inline-flex items-center gap-2 text-xs font-medium text-slate-500 transition hover:text-[#0047ba]">
                            <i class="fa-solid fa-arrow-up-right-from-square"></i>
                            <span>Return to Globaltronics website</span>
                        </a>
                    </div>
                </div>
            </section>
        </div>
    </main>

    <script>
        function togglePasswordVisibility() {
            const passwordInput = document.getElementById('password');
            const toggleButton = passwordInput && passwordInput.parentElement.querySelector('button');
            const icon = document.getElementById('password-toggle-icon');
            if (!passwordInput || !toggleButton || !icon) return;

            const showPassword = passwordInput.type === 'password';
            passwordInput.type = showPassword ? 'text' : 'password';
            toggleButton.setAttribute('aria-pressed', String(showPassword));
            toggleButton.setAttribute('aria-label', showPassword ? 'Hide password' : 'Show password');
            icon.classList.toggle('fa-eye', !showPassword);
            icon.classList.toggle('fa-eye-slash', showPassword);
        }
    </script>
</body>
</html>
