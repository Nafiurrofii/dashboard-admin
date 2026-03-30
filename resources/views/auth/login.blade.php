<!DOCTYPE html>
<html lang="en" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login — {{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts (same as dashboard) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css'])

    <style>
        body { font-family: 'DM Sans', sans-serif; }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .fu { animation: fadeUp 0.4s ease both; }
    </style>
</head>
<body class="bg-gray-50 dark:bg-gray-950 min-h-screen flex items-center justify-center transition-colors duration-300">

    <!-- Card -->
    <div class="fu w-full max-w-md mx-4">

        <!-- Logo / Brand -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-gradient-to-br from-green-500 to-teal-600 shadow-lg mb-4">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round">
                    <path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/>
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Welcome back</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Sign in to your admin panel</p>
        </div>

        <!-- Form Card -->
        <div class="bg-white dark:bg-gray-900 border border-gray-100 dark:border-gray-800 rounded-2xl shadow-[0_4px_24px_rgba(0,0,0,.08)] p-8">

            <!-- Error Alert -->
            <div id="errorAlert"
                 class="hidden mb-5 flex items-start gap-2.5 bg-red-50 dark:bg-red-900/20 border border-red-100 dark:border-red-800/40 text-red-600 dark:text-red-400 text-sm px-4 py-3 rounded-xl">
                <svg class="flex-shrink-0 mt-0.5" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
                <span id="errorText"></span>
            </div>

            <form id="loginForm" novalidate>

                <!-- Username -->
                <div class="mb-4">
                    <label for="username" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                        Username
                    </label>
                    <input
                        type="text" id="username" name="username" autocomplete="username"
                        placeholder="Enter your username"
                        class="w-full h-10 px-3.5 rounded-xl text-sm bg-gray-50 dark:bg-gray-800
                               border border-gray-200 dark:border-gray-700
                               text-gray-800 dark:text-gray-100 placeholder:text-gray-400
                               focus:outline-none focus:ring-2 focus:ring-green-500/30 focus:border-green-500
                               transition-all duration-200"
                        required>
                </div>

                <!-- Password -->
                <div class="mb-6">
                    <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                        Password
                    </label>
                    <div class="relative">
                        <input
                            type="password" id="password" name="password" autocomplete="current-password"
                            placeholder="••••••••"
                            class="w-full h-10 px-3.5 pr-10 rounded-xl text-sm bg-gray-50 dark:bg-gray-800
                                   border border-gray-200 dark:border-gray-700
                                   text-gray-800 dark:text-gray-100 placeholder:text-gray-400
                                   focus:outline-none focus:ring-2 focus:ring-green-500/30 focus:border-green-500
                                   transition-all duration-200"
                            required>
                        <!-- Toggle show/hide password -->
                        <button type="button" id="pwToggle"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition-colors">
                            <svg id="eyeOpen" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>
                            </svg>
                            <svg id="eyeClose" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="hidden">
                                <path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19m-6.72-1.07a3 3 0 11-4.24-4.24"/>
                                <line x1="1" y1="1" x2="23" y2="23"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Submit -->
                <button
                    type="submit" id="loginBtn"
                    class="w-full h-10 rounded-xl bg-gradient-to-r from-green-500 to-teal-500
                           text-white text-sm font-semibold
                           hover:from-green-600 hover:to-teal-600
                           active:scale-[0.98] transition-all duration-200 shadow-sm
                           disabled:opacity-60 disabled:cursor-not-allowed flex items-center justify-center gap-2">
                    <span id="loginBtnText">Sign In</span>
                    <!-- Spinner (hidden by default) -->
                    <svg id="loginSpinner" class="hidden animate-spin" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M21 12a9 9 0 1 1-6.219-8.56" stroke-linecap="round"/>
                    </svg>
                </button>

            </form>
        </div>

        <p class="text-center text-xs text-gray-400 dark:text-gray-600 mt-6">
            {{ config('app.name', 'Admin Panel') }} &copy; {{ date('Y') }}
        </p>
    </div>

<script>
    // ── Guard: jika token sudah ada, langsung ke dashboard ──
    if (localStorage.getItem('jwt_token')) {
        window.location.replace('/dashboard');
    }

    // ── Sinkronisasi dark mode dari localStorage (agar konsisten) ──
    if (localStorage.getItem('darkMode') === 'true') {
        document.documentElement.classList.add('dark');
    }

    // ── Show/hide password toggle ──
    document.getElementById('pwToggle').addEventListener('click', function () {
        const pw   = document.getElementById('password');
        const open = document.getElementById('eyeOpen');
        const shut = document.getElementById('eyeClose');
        const isHidden = pw.type === 'password';
        pw.type = isHidden ? 'text' : 'password';
        open.classList.toggle('hidden', isHidden);
        shut.classList.toggle('hidden', !isHidden);
    });

    // ── Form submit ──
    document.getElementById('loginForm').addEventListener('submit', async function (e) {
        e.preventDefault();

        const username   = document.getElementById('username').value.trim();
        const password   = document.getElementById('password').value;
        const errorAlert = document.getElementById('errorAlert');
        const loginBtn   = document.getElementById('loginBtn');
        const btnText    = document.getElementById('loginBtnText');
        const spinner    = document.getElementById('loginSpinner');

        // Reset state
        errorAlert.classList.add('hidden');
        loginBtn.disabled = true;
        btnText.textContent = 'Signing in...';
        spinner.classList.remove('hidden');

        try {
            const res  = await fetch('/api/login', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({ username, password })
            });
            const data = await res.json();

            if (res.ok && data.success) {
                // Simpan token & user ke localStorage
                localStorage.setItem('jwt_token', data.authorization.access_token);
                localStorage.setItem('jwt_user',  JSON.stringify(data.user));
                // Redirect ke dashboard utama
                window.location.replace('/dashboard');
            } else {
                showError(data.error || data.message || 'Login gagal. Periksa kembali username dan password.');
            }
        } catch (err) {
            showError('Terjadi kesalahan jaringan. Silakan coba lagi.');
        } finally {
            loginBtn.disabled = false;
            btnText.textContent = 'Sign In';
            spinner.classList.add('hidden');
        }
    });

    function showError(msg) {
        document.getElementById('errorText').textContent = msg;
        document.getElementById('errorAlert').classList.remove('hidden');
    }
</script>

</body>
</html>
