@extends('layouts.dashboard')

@section('title', 'Profile Management')

@section('content')


<!-- Header Section -->
<div class="md:flex-row md:items-center justify-between gap-4 mb-6 fu text-gray-800 dark:text-gray-100">
  <div class="bg-white rounded-2xl shadow-sm border border-gray-300 px-10 py-4 flex items-center justify-between">

    <!-- Left: Page Title -->
    <h1 class="text-xl font-bold text-black">Profile Management</h1>

    <!-- Right: Breadcrumb -->
    <div class="flex items-center gap-2 text-sm text-gray-500">
      <a href="#" class="hover:text-gray-700 transition-colors">Home</a>
      <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span>
      <span class="bg-gray-100 text-gray-700 font-medium px-3 py-1 rounded-full">Profile Management</span>
    </div>
  </div>
</div>

<div class="mx-auto space-y-4 bg-white border border-gray-200 rounded-2xl shadow-sm">

  <!-- ══════════════════════════════════════
       ROW 1 — Change Profile + Change Password
  ══════════════════════════════════════ -->
  <div class="grid grid-cols-1 md:grid-cols-2 gap-4 px-4 py-4">

    <!-- Change Profile -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
      <h2 class="font-bold text-gray-800 text-[15px]">Change Profile</h2>
      <p class="text-xs text-gray-400 mt-0.5 mb-6">Change your profile picture from here</p>

      <!-- Avatar -->
      <div class="flex flex-col items-center gap-4">
        <div class="w-24 h-24 rounded-full overflow-hidden border-4 border-gray-100 shadow-sm bg-gradient-to-br from-teal-400 to-cyan-600 flex items-center justify-center text-5xl select-none">
          🧑‍🎤
        </div>

        <!-- Buttons -->
        <div class="flex items-center gap-2">
          <button class="bg-[#1e6b52] text-white text-sm font-semibold px-5 py-2 rounded-lg hover:opacity-90 transition-opacity">
            Upload
          </button>
          <button class="border border-gray-200 text-gray-600 text-sm font-semibold px-5 py-2 rounded-lg hover:bg-gray-50 transition-colors">
            Reset
          </button>
        </div>

        <p class="text-[11px] text-gray-400">Allowed JPG, GIF or PNG. Max size of 800K</p>
      </div>
    </div>

    <!-- Change Password -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
      <h2 class="font-bold text-gray-800 text-[15px]">Change Password</h2>
      <p class="text-xs text-gray-400 mt-0.5 mb-6">To change your password please confirm here</p>

      <div class="space-y-4">
        <!-- Current Password -->
        <div>
          <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">Current Password</label>
          <div class="relative">
            <input id="pwd-current" type="password" value="12345678"
              class="w-full border border-gray-200 rounded-xl px-4 pr-11 py-2.5 text-sm text-gray-700 outline-none focus:border-[#1e6b52] transition-colors bg-white"/>
            <button type="button" onclick="togglePwd('pwd-current', this)"
              class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition-colors">
              <!-- Eye icon -->
              <svg class="eye-off w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94"/>
                <path d="M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19"/>
                <line x1="1" y1="1" x2="23" y2="23"/>
              </svg>
              <svg class="eye-on hidden w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                <circle cx="12" cy="12" r="3"/>
              </svg>
            </button>
          </div>
        </div>

        <!-- New Password -->
        <div>
          <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">New Password</label>
          <div class="relative">
            <input id="pwd-new" type="password" value="12345678"
              class="w-full border border-gray-200 rounded-xl px-4 pr-11 py-2.5 text-sm text-gray-700 outline-none focus:border-[#1e6b52] transition-colors bg-white"/>
            <button type="button" onclick="togglePwd('pwd-new', this)"
              class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition-colors">
              <svg class="eye-off w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94"/>
                <path d="M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19"/>
                <line x1="1" y1="1" x2="23" y2="23"/>
              </svg>
              <svg class="eye-on hidden w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                <circle cx="12" cy="12" r="3"/>
              </svg>
            </button>
          </div>
        </div>

        <!-- Confirm Password -->
        <div>
          <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">Confirm Password</label>
          <div class="relative">
            <input id="pwd-confirm" type="password" value="12345678"
              class="w-full border border-gray-200 rounded-xl px-4 pr-11 py-2.5 text-sm text-gray-700 outline-none focus:border-[#1e6b52] transition-colors bg-white"/>
            <button type="button" onclick="togglePwd('pwd-confirm', this)"
              class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition-colors">
              <svg class="eye-off w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94"/>
                <path d="M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19"/>
                <line x1="1" y1="1" x2="23" y2="23"/>
              </svg>
              <svg class="eye-on hidden w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                <circle cx="12" cy="12" r="3"/>
              </svg>
            </button>
          </div>
        </div>
      </div>
    </div>

  </div>

  <!-- ══════════════════════════════════════
       ROW 2 — Personal Details
  ══════════════════════════════════════ -->
  <div class="px-4">
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 ">
        <h2 class="font-bold text-gray-800 text-[15px]">Personal Details</h2>
        <p class="text-xs text-gray-400 mt-0.5 mb-6">To change your personal detail, edit and save from here</p>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

        <!-- First Name -->
        <div>
            <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">First Name</label>
            <input id="first_name" type="text" value=""
            class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-700 outline-none focus:border-[#1e6b52] transition-colors bg-white"/>
        </div>

        <!-- Last Name -->
        <div>
            <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">Last Name</label>
            <input id="last_name" type="text" value=""
            class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-700 outline-none focus:border-[#1e6b52] transition-colors bg-white"/>
        </div>

        <!-- Date of Birth -->
        <div>
            <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">Date of Birth</label>
            <input type="date" value="1990-01-01"
            class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-700 outline-none focus:border-[#1e6b52] transition-colors bg-white"/>
        </div>

        <!-- Gender -->
        <div>
            <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">Gender</label>
            <div class="relative">
            <select class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-700 outline-none focus:border-[#1e6b52] transition-colors bg-white appearance-none cursor-pointer">
                <option selected>Male</option>
                <option>Female</option>
                <option>Other</option>
            </select>
            <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none"
                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M6 9l6 6 6-6"/>
            </svg>
            </div>
        </div>

        <!-- Email -->
        <div>
            <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">Email</label>
            <input id="email" type="email" value=""
            class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-700 outline-none focus:border-[#1e6b52] transition-colors bg-white"/>
        </div>

        <!-- Phone -->
        <div>
            <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">Phone</label>
            <input type="tel" value="+91 12345 65478"
            class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-700 outline-none focus:border-[#1e6b52] transition-colors bg-white"/>
        </div>

        </div>
    </div>
  </div>

  <!-- ══════════════════════════════════════
       FOOTER — Save / Cancel
  ══════════════════════════════════════ -->
  <div class="rounded-2xl shadow-sm px-6 py-4 flex justify-end gap-3">
    <button class="bg-[#1e6b52] text-white text-sm font-semibold px-6 py-2.5 rounded-xl hover:opacity-90 transition-opacity">
      Save
    </button>
    <button class="bg-red-500 text-white text-sm font-semibold px-6 py-2.5 rounded-xl hover:opacity-90 transition-opacity">
      Cancel
    </button>
  </div>

</div>


<script>
(function () {
    const token = localStorage.getItem('jwt_token');

    // 1. Guard
    if (!token) {
        alert("Anda harus login terlebih dahulu");
        window.location.replace('/login');
        return;
    }

    // 2. Render user (topbar + profile)
    function renderUser() {
        try {
            const user = JSON.parse(localStorage.getItem('jwt_user') || '{}');

            const name  = user.name || user.username || 'Admin';
            const email = user.email || '—';
            const initial = (name || 'A')[0].toUpperCase();

            // 🔹 TOPBAR
            const nameEl   = document.getElementById('dropUserName');
            const emailEl  = document.getElementById('dropUserEmail');
            const avatarEl = document.getElementById('userAvatarBg');

            if (nameEl)   nameEl.textContent  = name;
            if (emailEl)  emailEl.textContent = email;
            if (avatarEl) avatarEl.textContent = initial;

            // 🔹 PROFILE PAGE (INI YANG BARU 🔥)
            if (document.getElementById('first_name')) {
                document.getElementById('first_name').value = user.name || '';
            }

            if (document.getElementById('email')) {
                document.getElementById('email').value = user.email || '';
            }

            if (document.getElementById('username')) {
                document.getElementById('username').value = user.username || '';
            }

        } catch (e) {
            console.error(e);
        }
    }

    renderUser();

    // 3. Sync ke server
    fetch('/api/me', {
        method: 'POST', // ✅ UBAH KE GET
        headers: {
            'Authorization': 'Bearer ' + token,
            'Accept': 'application/json'
        }
    })
    .then(res => {
        if (res.status === 401) {
            localStorage.removeItem('jwt_token');
            localStorage.removeItem('jwt_user');
            alert("Session habis, silakan login lagi");
            window.location.replace('/login');
            return;
        }
        return res.json();
    })
    .then(user => {
        if (!user) return;

        localStorage.setItem('jwt_user', JSON.stringify(user));
        renderUser(); // update UI
    })
    .catch(() => {
        console.log("Offline mode");
    });

})();
</script>



@endsection