<!-- ═══════════════════════ TOPBAR ═══════════════════════ -->
<header id="topbar" class="bg-white dark:bg-gray-900 border-b border-gray-100 dark:border-gray-800 shadow-[0_1px_8px_rgba(0,0,0,.06)] dark:shadow-none h-14 flex items-center px-4 gap-3 z-30 transition-colors duration-300 w-full relative">

  <!-- ── LEFT ── -->
  <div class="flex items-center gap-3">

    <!-- Sidebar toggle -->
    <button id="sidebarToggle" onclick="toggleSidebar()"
      class="w-9 h-9 flex items-center justify-center rounded-xl text-gray-500 dark:text-gray-400
             hover:bg-gray-100 dark:hover:bg-gray-800 hover:text-gray-800 dark:hover:text-gray-200 transition-colors cursor-pointer"
      title="Toggle Sidebar">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
           stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
        <rect x="3" y="3" width="18" height="18" rx="3"/>
        <line x1="9" y1="3" x2="9" y2="21"/>
      </svg>
    </button>

    <!-- Search bar -->
    <div class="relative flex items-center">
      <span class="absolute left-3 text-gray-400 dark:text-gray-500 pointer-events-none">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none"
             stroke="currentColor" stroke-width="2" stroke-linecap="round">
          <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
        </svg>
      </span>
      <input id="searchInput" type="text" placeholder="Search..."
        class="pl-9 pr-4 h-9 w-44 sm:w-56 bg-gray-50 dark:bg-gray-800 border border-gray-100 dark:border-gray-700
               rounded-xl text-sm text-gray-700 dark:text-gray-200 placeholder:text-gray-400 focus:outline-none
               focus:bg-white dark:focus:bg-gray-900 focus:border-gray-300 dark:focus:border-gray-600 transition-all duration-200"/>
      <!-- Keyboard shortcut hint — hidden on mobile -->
      <kbd class="absolute right-3 hidden sm:inline-flex items-center
                  text-[10px] text-gray-300 dark:text-gray-600 font-mono border border-gray-200 dark:border-gray-700
                  rounded px-1 py-0.5 bg-white dark:bg-gray-800 pointer-events-none">⌘K</kbd>
    </div>
  </div>

  <!-- ── SPACER ── -->
  <div class="flex-1"></div>

  <!-- ── RIGHT ACTIONS ── -->
  <div class="flex items-center gap-1">

    <!-- Dark mode toggle -->
    <button id="darkToggle" onclick="toggleDark()"
      title="Toggle dark mode"
      class="w-9 h-9 flex items-center justify-center rounded-xl text-gray-500 dark:text-gray-400
             hover:bg-gray-100 dark:hover:bg-gray-800 hover:text-gray-800 dark:hover:text-gray-200 transition-colors cursor-pointer">
      <!-- Moon icon (shown in light mode) -->
      <svg id="moonIcon" width="18" height="18" viewBox="0 0 24 24" fill="none"
           stroke="currentColor" stroke-width="2" stroke-linecap="round">
        <path d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/>
      </svg>
      <!-- Sun icon (shown in dark mode) -->
      <svg id="sunIcon" width="18" height="18" viewBox="0 0 24 24" fill="none"
           stroke="currentColor" stroke-width="2" stroke-linecap="round"
           class="hidden">
        <circle cx="12" cy="12" r="5"/>
        <line x1="12" y1="1"  x2="12" y2="3"/>
        <line x1="12" y1="21" x2="12" y2="23"/>
        <line x1="4.22"  y1="4.22"  x2="5.64"  y2="5.64"/>
        <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/>
        <line x1="1"  y1="12" x2="3"  y2="12"/>
        <line x1="21" y1="12" x2="23" y2="12"/>
        <line x1="4.22"  y1="19.78" x2="5.64"  y2="18.36"/>
        <line x1="18.36" y1="5.64"  x2="19.78" y2="4.22"/>
      </svg>
    </button>

    <!-- Language selector -->
    <div class="relative">
      <button onclick="toggleDrop('langDrop')"
        title="Language"
        class="w-9 h-9 flex items-center justify-center rounded-xl
               hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors cursor-pointer text-[22px] leading-none">
        🇬🇧
      </button>
      <!-- Dropdown -->
      <div id="langDrop"
        class="hidden drop-anim absolute right-0 top-11 w-36 bg-white dark:bg-gray-800 border border-gray-100 dark:border-gray-700
               rounded-2xl shadow-[0_8px_24px_rgba(0,0,0,.10)] overflow-hidden z-50 transition-all">
        <button class="lang-btn w-full flex items-center gap-2.5 px-4 py-2.5 text-sm
                        text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors"
                onclick="setLang('UK','English')">
          <span class="flag text-base">🇬🇧</span> English
        </button>
        <button class="lang-btn w-full flex items-center gap-2.5 px-4 py-2.5 text-sm
                        text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors"
                onclick="setLang('ID','Indonesia')">
          <span class="flag text-base">🇮🇩</span> Indonesia
        </button>
      </div>
    </div>

    <!-- User avatar -->
    <div class="relative ml-1">
      <button onclick="toggleDrop('userDrop')"
        title="Account"
        class="w-9 h-9 rounded-full overflow-hidden border-2 border-gray-200 dark:border-gray-700
               hover:border-green-400 dark:hover:border-green-500 transition-colors cursor-pointer flex-shrink-0">
        <div id="userAvatarBg" class="w-full h-full bg-gradient-to-br from-green-600 to-teal-700
                    flex items-center justify-center text-white font-bold text-sm"
             id="userAvatarInitial">A</div>
      </button>
      <!-- User dropdown -->
      <div id="userDrop"
        class="hidden drop-anim absolute right-0 top-11 w-52 bg-white dark:bg-gray-800 border border-gray-100 dark:border-gray-700
               rounded-2xl shadow-[0_8px_24px_rgba(0,0,0,.10)] overflow-hidden z-50">
        <div class="px-4 py-4 border-b border-gray-50 dark:border-gray-700">
          <p id="dropUserName" class="font-semibold text-gray-800 dark:text-gray-100 text-sm">Admin</p>
          <p id="dropUserEmail" class="text-xs text-gray-400 dark:text-gray-500 mt-0.5">—</p>
        </div>
        <div class="py-1">
          <a href="#" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
            Profile
          </a>
          <a href="#" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
            Settings
          </a>
        </div>
        <div class="py-1 border-t border-gray-50 dark:border-gray-700">
          <button onclick="handleLogout()"
            class="w-full flex items-center gap-2.5 px-4 py-2.5 text-sm text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
            Logout
          </button>
        </div>
      </div>
    </div>

  </div><!-- /right -->
</header>
<!-- ═══════════════════════ END TOPBAR ═══════════════════════ -->

<script>
  function toggleSidebar() {
    let evt = new CustomEvent('sidebar-toggle', { detail: { open: !sidebarOpen } });
    window.dispatchEvent(evt);
  }

  function toggleDark() {
    let evt = new CustomEvent('theme-toggle', { detail: { dark: !isDark } });
    window.dispatchEvent(evt);
  }

  function toggleDrop(id) {
    const el = document.getElementById(id);
    if (!el) return;
    const isOpen = !el.classList.contains('hidden');
    
    // close all
    document.querySelectorAll('[id$="Drop"]').forEach(n => n.classList.add('hidden'));

    if(!isOpen) {
        el.classList.remove('hidden');
    }
  }

  // Close on outside click
  document.addEventListener('click', e => {
    if (!e.target.closest('[onclick]') && !e.target.closest('[id$="Drop"]')) {
        document.querySelectorAll('[id$="Drop"]').forEach(n => n.classList.add('hidden'));
    }
  });

  // Search shortcut
  document.addEventListener('keydown', e => {
    if ((e.metaKey || e.ctrlKey) && e.key === 'k') {
      e.preventDefault();
      document.getElementById('searchInput')?.focus();
    }
  });
</script>