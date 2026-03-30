<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — {{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800&display=swap" rel="stylesheet">
    
    <!-- Scripts & Styles (Vite) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Chart.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
    
    <!-- Pjax SPA -->
    <script src="https://cdn.jsdelivr.net/npm/pjax@0.2.8/pjax.min.js"></script>
    
    <!-- Custom theme & animations -->
    <style>
        body { font-family: 'DM Sans', sans-serif; }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(12px) }
            to   { opacity: 1; transform: translateY(0) }
        }
        .fu { animation: fadeUp 0.35s ease both; }
        
        /* Pjax Transition Styles */
        #pjax-container {
            transition: opacity 0.25s ease-out;
        }
        #pjax-container.is-loading {
            opacity: 0.2;
            pointer-events: none;
        }
        .d1 { animation-delay: .04s } 
        .d2 { animation-delay: .08s } 
        .d3 { animation-delay: .12s }
        .d4 { animation-delay: .16s } 
        .d5 { animation-delay: .20s } 
        .d6 { animation-delay: .24s }
        .d7 { animation-delay: .28s } 
        .d8 { animation-delay: .32s }
        
        ::-webkit-scrollbar { width: 4px; height: 4px; }
        ::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 9px; }
    </style>
    @stack('styles')
</head>
<body class="bg-gray-100 dark:bg-gray-950 min-h-screen text-sm text-gray-700 font-sans transition-colors duration-300">

    <div class="flex h-screen overflow-hidden">
        
        <!-- Sidebar -->
        <x-layout.sidebar />

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col relative overflow-hidden h-screen bg-gray-50 dark:bg-gray-950 transition-colors duration-300 w-full" id="mainContent">
            
            <!-- Topbar -->
            <x-layout.topbar />

            <!-- Content -->
            <main class="flex-1 overflow-y-auto w-full">
                <div id="pjax-container" class="p-4 sm:p-6 max-w-screen-xl mx-auto w-full">
                    @yield('content')
                    
                    <!-- Yield scripts inside pjax-container so they re-evaluate on page change -->
                    @stack('scripts')
                </div>
            </main>
            
        </div>
    </div>

    <!-- Layout Scripts -->
    <script>
        // State for Sidebar and Dark Mode
        let isDark = localStorage.getItem('darkMode') === 'true';
        let sidebarOpen = true; 

        function applyTheme() {
            document.documentElement.classList.toggle('dark', isDark);
            
            // Adjust styles based on dark mode if needed
            const topbar = document.getElementById('topbar');
            if (topbar) {
                topbar.classList.toggle('bg-gray-900', isDark);
                topbar.classList.toggle('border-gray-800', isDark);
                topbar.classList.toggle('bg-white', !isDark);
                topbar.classList.toggle('border-gray-100', !isDark);
            }
        }
        
        // Initial Theme Apply
        applyTheme();

        // Listen for Sidebar Toggle
        window.addEventListener('sidebar-toggle', (e) => {
            sidebarOpen = e.detail.open;
            const sidebarBtn = document.getElementById('sidebarToggle');
            if(sidebarBtn) {
                sidebarBtn.classList.toggle('bg-gray-100', sidebarOpen);
                sidebarBtn.classList.toggle('text-gray-800', sidebarOpen);
            }
        });
        
        // Listen for Theme Toggle
        window.addEventListener('theme-toggle', (e) => {
            isDark = e.detail.dark;
            localStorage.setItem('darkMode', isDark);
            applyTheme();
        });
        
        // Global Array to keep track of chart instances and destroy them on navigation
        if(!window.dashboardCharts) window.dashboardCharts = [];
        window.clearCharts = () => {
            if(window.dashboardCharts) {
                window.dashboardCharts.forEach(c => c.destroy());
                window.dashboardCharts = [];
            }
        };

        // Initialize Pjax SPA Navigation
        const pjax = new Pjax({
            selectors: ["#pjax-container", "#sidebar", "title"], // elements to swap
            cacheBust: false,
            switches: {
                // Ensure scripts inside the container are re-evaluated
                "#pjax-container": Pjax.switches.innerHTML,
                "#sidebar": Pjax.switches.innerHTML
            }
        });

        // Hooks for Pjax Transitions
        document.addEventListener("pjax:send", function() {
            document.getElementById('pjax-container').classList.add('is-loading');
            window.clearCharts(); // Clear charts before new page loads
        });

        document.addEventListener("pjax:complete", function() {
            document.getElementById('pjax-container').classList.remove('is-loading');
            
            // Re-apply sidebar visual state manually since DOM was replaced
            const sidebar = document.getElementById('sidebar');
            const sidebarBtn = document.getElementById('sidebarToggle');
            if(sidebar) {
                if(sidebarOpen) sidebar.classList.remove('-translate-x-full');
                else sidebar.classList.add('-translate-x-full');
            }
            if(sidebarBtn) {
                sidebarBtn.classList.toggle('bg-gray-100', sidebarOpen);
                sidebarBtn.classList.toggle('text-gray-800', sidebarOpen);
                sidebarBtn.classList.toggle('dark:bg-gray-800', sidebarOpen);
                sidebarBtn.classList.toggle('dark:text-gray-200', sidebarOpen);
            }
            
            // Fix: trigger re-evaluation of injected scripts manually.
            const pjaxContainer = document.getElementById('pjax-container');
            const scripts = pjaxContainer.querySelectorAll('script');
            scripts.forEach(oldScript => {
                const newScript = document.createElement('script');
                Array.from(oldScript.attributes).forEach(attr => newScript.setAttribute(attr.name, attr.value));
                newScript.appendChild(document.createTextNode(oldScript.innerHTML));
                oldScript.parentNode.replaceChild(newScript, oldScript);
            });
        });
    </script>
    <!-- ── JWT Auth: Guard + User Display + Logout ── -->
    <script>
        (function () {
            const token = localStorage.getItem('jwt_token');

            // 1. Guard: tidak ada token → redirect login
            if (!token) {
                alert("Anda harus login terlebih dahulu");
                window.location.replace('/login');
                return;
            }

            // 2. Tampilkan data user dari localStorage (instant, tanpa request)
            function renderUser() {
                try {
                    const user = JSON.parse(localStorage.getItem('jwt_user') || '{}');
                    const name  = [user.first_name, user.last_name].filter(Boolean).join(' ') || user.username || 'Admin';
                    const email = user.email || '—';
                    const initial = (user.first_name || user.username || 'A')[0].toUpperCase();

                    const nameEl     = document.getElementById('dropUserName');
                    const emailEl    = document.getElementById('dropUserEmail');
                    const avatarEl   = document.getElementById('userAvatarBg');

                    if (nameEl)   nameEl.textContent   = name;
                    if (emailEl)  emailEl.textContent  = email;
                    if (avatarEl) avatarEl.textContent  = initial;
                } catch (e) { /* silent */ }
            }
            renderUser();

            // 3. Refresh user data dari /api/me (untuk memastikan data up-to-date)
            fetch('/api/me', {
                method: 'POST',
                headers: { 'Authorization': 'Bearer ' + token, 'Accept': 'application/json' }
            }).then(res => {
                if (res.status === 401) {
                    // Token kedaluwarsa / tidak valid
                    localStorage.removeItem('jwt_token');
                    localStorage.removeItem('jwt_user');
                    window.location.replace('/login');
                    return;
                }
                return res.json();
            }).then(user => {
                if (!user) return;
                localStorage.setItem('jwt_user', JSON.stringify(user));
                renderUser(); // update tampilan dengan data terbaru
            }).catch(() => { /* offline — biarkan data lokal saja */ });
        })();

        // 4. Fungsi Logout — dipanggil dari tombol di topbar
        window.handleLogout = async function () {
            const token = localStorage.getItem('jwt_token');
            try {
                // Kirim request logout ke server (invalidate token di blacklist)
                await fetch('/api/logout', {
                    method: 'POST',
                    headers: { 'Authorization': 'Bearer ' + token, 'Accept': 'application/json' }
                });
            } catch (e) { /* tetap logout meski request gagal */ }

            localStorage.removeItem('jwt_token');
            localStorage.removeItem('jwt_user');
            window.location.replace('/login');
        };
    </script>
</body>
</html>
