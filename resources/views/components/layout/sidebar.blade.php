<aside id="sidebar" class="w-[260px] bg-white dark:bg-gray-900 border-r border-gray-100 dark:border-gray-800 transition-all duration-300 transform translate-x-0 h-screen overflow-hidden select-none flex flex-col z-40 fixed md:relative" :class="{ '-translate-x-full': !sidebarOpen }">

  <!-- ── LOGO ── -->
  <div class="flex items-center gap-3 px-5 py-5 border-b border-gray-100 dark:border-gray-800">
    <div class="w-9 h-9 rounded-full bg-[#1a2332] flex items-center justify-center flex-shrink-0">
      <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
        <circle cx="10" cy="10" r="7" stroke="#c8f2df" stroke-width="1.8"/>
        <circle cx="10" cy="10" r="3" fill="#c8f2df"/>
      </svg>
    </div>
    <span class="text-[20px] font-bold text-[#1a2332] dark:text-gray-100 tracking-tight">NiceDash</span>
  </div>

  <!-- ── SCROLLABLE NAV ── -->
  <div class="flex-1 overflow-y-auto py-2 [&::-webkit-scrollbar]:w-1 [&::-webkit-scrollbar-thumb]:bg-gray-200 dark:[&::-webkit-scrollbar-thumb]:bg-gray-700 [&::-webkit-scrollbar-thumb]:rounded-full">

    <!-- DASHBOARDS -->
    <p class="text-[11px] font-bold tracking-[0.8px] text-gray-400 dark:text-gray-500 uppercase px-5 pt-4 pb-2">Dashboards</p>

    <!-- Dashboard -->
    <a href="{{ url('/dashboard') }}" id="nav-dashboard"
      class="nav-btn w-full flex items-center gap-3 px-3 py-2.5 mx-2 rounded-xl text-[14px] font-medium
             {{ request()->is('dashboard') ? 'bg-brand text-white' : 'text-gray-600 dark:text-gray-400 hover:bg-brand-lt dark:hover:bg-gray-800 hover:text-brand dark:hover:text-brand' }}
             transition-colors animate-slide-in [animation-delay:40ms]"
      style="width:calc(100% - 16px)">
      <span class="w-[22px] h-[22px] flex items-center justify-center flex-shrink-0">
        <svg class="w-[18px] h-[18px] {{ request()->is('dashboard') ? 'stroke-white' : 'stroke-gray-400 dark:stroke-gray-500' }} fill-none stroke-[1.7] transition-colors" viewBox="0 0 24 24">
          <rect x="3" y="12" width="4" height="9" rx="1"/>
          <rect x="10" y="7" width="4" height="14" rx="1"/>
          <rect x="17" y="3" width="4" height="18" rx="1"/>
        </svg>
      </span>
      <span>Dashboard</span>
    </a>

    <!-- Front Pages — dropdown - E-commerce -->
    <button onclick="toggleSub('sub-frontpages','chevron-fp')"
      class="nav-btn w-full flex items-center gap-3 px-3 py-2.5 mx-2 rounded-xl text-[14px] font-medium
      {{ request()->is('dashboard/ecommerce*') ? 'bg-brand-lt dark:bg-gray-800 text-brand' : 'text-gray-600 dark:text-gray-400 hover:bg-brand-lt dark:hover:bg-gray-800 hover:text-brand' }}
             text-gray-600 dark:text-gray-400 hover:bg-brand-lt dark:hover:bg-gray-800 hover:text-brand dark:hover:text-brand transition-colors animate-slide-in [animation-delay:130ms]"
      style="width:calc(100% - 16px)">
      <span class="nav-icon w-[22px] h-[22px] flex items-center justify-center flex-shrink-0">
        <svg class="w-[18px] h-[18px] fill-none stroke-[1.7] stroke-gray-400 dark:stroke-gray-500 transition-colors" viewBox="0 0 24 24">
          <rect x="3" y="3" width="7" height="7" rx="1"/>
          <rect x="14" y="3" width="7" height="7" rx="1"/>
          <rect x="3" y="14" width="7" height="7" rx="1"/>
          <rect x="14" y="14" width="7" height="7" rx="1"/>
        </svg>
      </span>
      <span class="flex-1 text-left">E-Commerce</span>
      <svg id="chevron-fp"
           class="w-4 h-4 text-gray-400 transition-transform duration-200"
           viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M6 9l6 6 6-6"/>
      </svg>
    </button>
    <div
        id="sub-frontpages"
        class="overflow-hidden max-h-0 transition-[max-height] duration-200 ease-in-out">
        <a
            href="{{ url('/dashboard/ecommerce/order') }}"
            class="nav-btn w-full flex items-center gap-3 pl-10 pr-3 py-2 mx-2 rounded-xl text-[13px] font-medium text-gray-500 hover:bg-brand-lt hover:text-brand transition-colors 
            {{ request()->is('dashboard/ecommerce/order') 
                ? 'bg-brand text-white' 
                : 'text-gray-600 hover:bg-brand-lt hover:text-brand'
            }}"
            style="width:calc(100% - 16px)">Orders</a>
        <a
            href="{{ url('/dashboard/ecommerce/product') }}"
            class="nav-btn w-full flex items-center gap-3 pl-10 pr-3 py-2 mx-2 rounded-xl text-[13px] font-medium text-gray-500 hover:bg-brand-lt hover:text-brand transition-colors
            {{ request()->is('dashboard/ecommerce/product') 
                ? 'bg-brand text-white' 
                : 'text-gray-600 hover:bg-brand-lt hover:text-brand'
            }}"
            style="width:calc(100% - 16px)">Products</a>
        <a
            href="{{ url('/dashboard/ecommerce/category') }}"
            class="nav-btn w-full flex items-center gap-3 pl-10 pr-3 py-2 mx-2 rounded-xl text-[13px] font-medium text-gray-500 hover:bg-brand-lt hover:text-brand transition-colors
            {{ request()->is('dashboard/ecommerce/category') 
                ? 'bg-brand text-white' 
                : 'text-gray-600 hover:bg-brand-lt hover:text-brand'
            }}"
            style="width:calc(100% - 16px)">Categories</a>
        <a
            href="{{ url('/dashboard/ecommerce/brand') }}"
            id="brand-link"
            class="nav-btn w-full flex items-center gap-3 pl-10 pr-3 py-2 mx-2 rounded-xl text-[13px] font-medium text-gray-500 hover:bg-brand-lt hover:text-brand transition-colors
            {{ request()->is('dashboard/ecommerce/brand') 
                ? 'bg-brand text-white' 
                : 'text-gray-600 hover:bg-brand-lt hover:text-brand'
            }}"
            style="width:calc(100% - 16px)">Brands</a>
        <a
            href="{{ url('/dashboard/ecommerce/tag') }}"
            id="tag-link"
            class="nav-btn w-full flex items-center gap-3 pl-10 pr-3 py-2 mx-2 rounded-xl text-[13px] font-medium text-gray-500 hover:bg-brand-lt hover:text-brand transition-colors
            {{ request()->is('dashboard/ecommerce/tag') 
                ? 'bg-brand text-white' 
                : 'text-gray-600 hover:bg-brand-lt hover:text-brand'
            }}"
            style="width:calc(100% - 16px)">Tags</a>
    </div>

    <!-- Front Pages — dropdown - Blogs -->
    <button onclick="toggleSub('sub-blogs','chevron-blogs')"
      class="nav-btn w-full flex items-center gap-3 px-3 py-2.5 mx-2 rounded-xl text-[14px] font-medium
      {{ request()->is('dashboard/blogs*') ? 'bg-brand-lt dark:bg-gray-800 text-brand' : 'text-gray-600 dark:text-gray-400 hover:bg-brand-lt dark:hover:bg-gray-800 hover:text-brand' }}
             text-gray-600 dark:text-gray-400 hover:bg-brand-lt dark:hover:bg-gray-800 hover:text-brand dark:hover:text-brand transition-colors animate-slide-in [animation-delay:130ms]"
      style="width:calc(100% - 16px)">
      <span class="nav-icon w-[22px] h-[22px] flex items-center justify-center flex-shrink-0">
        <svg class="w-[18px] h-[18px] fill-none stroke-[1.7] stroke-gray-400 dark:stroke-gray-500 transition-colors" viewBox="0 0 24 24">
          <rect x="3" y="3" width="7" height="7" rx="1"/>
          <rect x="14" y="3" width="7" height="7" rx="1"/>
          <rect x="3" y="14" width="7" height="7" rx="1"/>
          <rect x="14" y="14" width="7" height="7" rx="1"/>
        </svg>
      </span>
      <span class="flex-1 text-left">Blogs</span>
      <svg id="chevron-blogs"
           class="w-4 h-4 text-gray-400 transition-transform duration-200"
           viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M6 9l6 6 6-6"/>
      </svg>
    </button>
    <div
        id="sub-blogs"
        class="overflow-hidden max-h-0 transition-[max-height] duration-200 ease-in-out">
        <a
            href="{{ url('/dashboard/blogs') }}"
            class="nav-btn w-full flex items-center gap-3 pl-10 pr-3 py-2 mx-2 rounded-xl text-[13px] font-medium text-gray-500 hover:bg-brand-lt hover:text-brand transition-colors
            {{ request()->is('dashboard/blogs') 
                ? 'bg-brand text-white' 
                : 'text-gray-600 hover:text-brand'
            }}"
            style="width:calc(100% - 16px)">Blog Posts</a>
        <a
            href="{{ url('/dashboard/blogs/category') }}"
            class="nav-btn w-full flex items-center gap-3 pl-10 pr-3 py-2 mx-2 rounded-xl text-[13px] font-medium text-gray-500 hover:bg-brand-lt hover:text-brand transition-colors 
            {{ request()->is('dashboard/blogs/category') 
                ? 'bg-brand text-white' 
                : 'text-gray-600 hover:bg-brand-lt hover:text-brand'
            }}"
            style="width:calc(100% - 16px)">Category Blog</a>
    </div>

    <!-- Pages -->
    <a href="{{ url('/dashboard/pages') }}" id="nav-pages"
       class="nav-btn w-full flex items-center gap-3 px-3 py-2.5 mx-2 rounded-xl text-[14px] font-medium
       {{ request()->is('dashboard/pages*') ? 'bg-brand text-white' : 'text-gray-600 dark:text-gray-400 hover:bg-brand-lt dark:hover:bg-gray-800 hover:text-brand dark:hover:text-brand' }}
       transition-colors animate-slide-in [animation-delay:100ms]"
       style="width:calc(100% - 16px)">
      <span class="nav-icon w-[22px] h-[22px] flex items-center justify-center flex-shrink-0">
        <svg class="w-[18px] h-[18px] {{ request()->is('dashboard/pages*') ? 'stroke-white' : 'stroke-gray-400 dark:stroke-gray-500' }} fill-none stroke-[1.7] transition-colors" viewBox="0 0 24 24">
          <circle cx="12" cy="12" r="10"/>
          <polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/>
        </svg>
      </span>
      <span>Pages</span>
    </a>

    <!-- File Manager -->
    <a href="{{ url('/dashboard/file-manager') }}" id="nav-file-manager"
       class="nav-btn w-full flex items-center gap-3 px-3 py-2.5 mx-2 rounded-xl text-[14px] font-medium
       {{ request()->is('dashboard/file-manager*') ? 'bg-brand text-white' : 'text-gray-600 dark:text-gray-400 hover:bg-brand-lt dark:hover:bg-gray-800 hover:text-brand dark:hover:text-brand' }}
       transition-colors animate-slide-in [animation-delay:100ms]"
       style="width:calc(100% - 16px)">
      <span class="nav-icon w-[22px] h-[22px] flex items-center justify-center flex-shrink-0">
        <svg class="w-[18px] h-[18px] {{ request()->is('dashboard/file-manager*') ? 'stroke-white' : 'stroke-gray-400 dark:stroke-gray-500' }} fill-none stroke-[1.7] transition-colors" viewBox="0 0 24 24">
          <circle cx="12" cy="12" r="10"/>
          <polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/>
        </svg>
      </span>
      <span>File Manager</span>
    </a>

    <!-- Front Pages — dropdown - Reports -->
    <button onclick="toggleSub('sub-reports','chevron-reports')"
      class="nav-btn w-full flex items-center gap-3 px-3 py-2.5 mx-2 rounded-xl text-[14px] font-medium
      {{ request()->is('dashboard/reports*') ? 'bg-brand-lt dark:bg-gray-800 text-brand' : 'text-gray-600 dark:text-gray-400 hover:bg-brand-lt dark:hover:bg-gray-800 hover:text-brand' }}
             text-gray-600 dark:text-gray-400 hover:bg-brand-lt dark:hover:bg-gray-800 hover:text-brand dark:hover:text-brand transition-colors animate-slide-in [animation-delay:130ms]"
      style="width:calc(100% - 16px)">
      <span class="nav-icon w-[22px] h-[22px] flex items-center justify-center flex-shrink-0">
        <svg class="w-[18px] h-[18px] fill-none stroke-[1.7] stroke-gray-400 dark:stroke-gray-500 transition-colors" viewBox="0 0 24 24">
          <rect x="3" y="3" width="7" height="7" rx="1"/>
          <rect x="14" y="3" width="7" height="7" rx="1"/>
          <rect x="3" y="14" width="7" height="7" rx="1"/>
          <rect x="14" y="14" width="7" height="7" rx="1"/>
        </svg>
      </span>
      <span class="flex-1 text-left">Reports</span>
      <svg id="chevron-reports"
           class="w-4 h-4 text-gray-400 transition-transform duration-200"
           viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M6 9l6 6 6-6"/>
      </svg>
    </button>
    <div id="sub-reports" class="overflow-hidden max-h-0 transition-[max-height] duration-200 ease-in-out">
        <a
            href="{{ url('/dashboard/ecommerce/order') }}"
            class="nav-btn w-full flex items-center gap-3 pl-10 pr-3 py-2 mx-2 rounded-xl text-[13px] font-medium text-gray-500 hover:bg-brand-lt hover:text-brand transition-colors 
            {{ request()->is('dashboard/ecommerce/order') 
                ? 'bg-brand text-white' 
                : 'text-gray-600 hover:bg-brand-lt hover:text-brand'
            }}"
            style="width:calc(100% - 16px)">Analytics Report</a>
    </div>

    <!-- Front Pages — dropdown - Settings -->
    <button onclick="toggleSub('sub-settings','chevron-settings')"
      class="nav-btn w-full flex items-center gap-3 px-3 py-2.5 mx-2 rounded-xl text-[14px] font-medium
      {{ request()->is('dashboard/settings*') ? 'bg-brand-lt dark:bg-gray-800 text-brand' : 'text-gray-600 dark:text-gray-400 hover:bg-brand-lt dark:hover:bg-gray-800 hover:text-brand' }}
             text-gray-600 dark:text-gray-400 hover:bg-brand-lt dark:hover:bg-gray-800 hover:text-brand dark:hover:text-brand transition-colors animate-slide-in [animation-delay:130ms]"
      style="width:calc(100% - 16px)">
      <span class="nav-icon w-[22px] h-[22px] flex items-center justify-center flex-shrink-0">
        <svg class="w-[18px] h-[18px] fill-none stroke-[1.7] stroke-gray-400 dark:stroke-gray-500 transition-colors" viewBox="0 0 24 24">
          <rect x="3" y="3" width="7" height="7" rx="1"/>
          <rect x="14" y="3" width="7" height="7" rx="1"/>
          <rect x="3" y="14" width="7" height="7" rx="1"/>
          <rect x="14" y="14" width="7" height="7" rx="1"/>
        </svg>
      </span>
      <span class="flex-1 text-left">Settings</span>
      <svg id="chevron-settings"
           class="w-4 h-4 text-gray-400 transition-transform duration-200"
           viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M6 9l6 6 6-6"/>
      </svg>
    </button>
    <div
        id="sub-settings"
        class="overflow-hidden max-h-0 transition-[max-height] duration-200 ease-in-out">
        <a
            href="{{ url('/dashboard/ecommerce/order') }}"
            class="nav-btn w-full flex items-center gap-3 pl-10 pr-3 py-2 mx-2 rounded-xl text-[13px] font-medium text-gray-500 hover:bg-brand-lt hover:text-brand transition-colors 
            {{ request()->is('dashboard/ecommerce/order') 
                ? 'bg-brand text-white' 
                : 'text-gray-600 hover:bg-brand-lt hover:text-brand'
            }}"
            style="width:calc(100% - 16px)">Sliders</a>
        <a
            href="{{ url('/dashboard/ecommerce/order') }}"
            class="nav-btn w-full flex items-center gap-3 pl-10 pr-3 py-2 mx-2 rounded-xl text-[13px] font-medium text-gray-500 hover:bg-brand-lt hover:text-brand transition-colors 
            {{ request()->is('dashboard/ecommerce/order') 
                ? 'bg-brand text-white' 
                : 'text-gray-600 hover:bg-brand-lt hover:text-brand'
            }}"
            style="width:calc(100% - 16px)">Recommended Products</a>
        <a
            href="{{ url('/dashboard/ecommerce/order') }}"
            class="nav-btn w-full flex items-center gap-3 pl-10 pr-3 py-2 mx-2 rounded-xl text-[13px] font-medium text-gray-500 hover:bg-brand-lt hover:text-brand transition-colors 
            {{ request()->is('dashboard/ecommerce/order') 
                ? 'bg-brand text-white' 
                : 'text-gray-600 hover:bg-brand-lt hover:text-brand'
            }}"
            style="width:calc(100% - 16px)">Profile</a>
    </div>

  </div><!-- /scroll -->
</aside>

<script>
  /* ── Dropdown toggle ── */
  window.toggleSub = function(subId, chevronId) {
    const sub     = document.getElementById(subId);
    const chevron = document.getElementById(chevronId);
    if(!sub || !chevron) return;

    const isOpen  = sub.style.maxHeight && sub.style.maxHeight !== '0px';

    // Close all
    document.querySelectorAll('[id^="sub-"]').forEach(s => s.style.maxHeight = '0px');
    document.querySelectorAll('[id^="chevron-"]').forEach(c => c.style.transform = '');

    if (!isOpen) {
      sub.style.maxHeight = sub.scrollHeight + 'px';
      chevron.style.transform = 'rotate(180deg)';
    }
  }

  // Handle Sidebar Toggle visually
  window.addEventListener('sidebar-toggle', (e) => {
    const sidebar = document.getElementById('sidebar');
    const open = e.detail.open;
    if(open){
        sidebar.classList.remove('-translate-x-full');
    } else {
        sidebar.classList.add('-translate-x-full');
    }
  });
</script>