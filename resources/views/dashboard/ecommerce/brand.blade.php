@extends('layouts.dashboard')

@section('title', 'Brand Management')

@section('content')


<!-- Header Section -->
<div class="md:flex-row md:items-center justify-between gap-4 mb-6 fu text-gray-800 dark:text-gray-100">
  <div class="bg-white rounded-2xl shadow-sm border border-gray-300 px-10 py-4 flex items-center justify-between">

    <!-- Left: Page Title -->
    <h1 class="text-xl font-bold text-black">Brand Management</h1>

    <!-- Right: Breadcrumb -->
    <div class="flex items-center gap-2 text-sm text-gray-500">
      <a href="#" class="hover:text-gray-700 transition-colors">Home</a>
      <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span>
      <span class="bg-gray-100 text-gray-700 font-medium px-3 py-1 rounded-full">Brand Management</span>
    </div>
  </div>
</div>

<!-- ── SEARCH + ADD BUTTON ── -->
<div class="bg-white rounded-2xl mb-10 border border-gray-300 shadow-sm px-5 py-4 flex items-center justify-between gap-4">

<!-- Search -->
<div class="flex items-center gap-2 border border-gray-300 rounded-xl px-4 py-2.5 w-64">
    <svg class="w-4 h-4 text-gray-400 flex-shrink-0" viewBox="0 0 24 24" fill="none"
        stroke="currentColor" stroke-width="2" stroke-linecap="round">
    <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
    </svg>
    <span class="text-sm text-gray-400">Search Brand</span>
</div>

<!-- Add Button -->
<button class="bg-[#1e6b52] text-white font-semibold text-sm px-5 py-2.5 rounded-xl flex items-center gap-2 hover:opacity-90 transition-opacity">
    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
    <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
    </svg>
    Add Brand
</button>
</div>

<!-- ── TABLE CARD ── -->
<div class="bg-white rounded-2xl border border-gray-300 shadow-sm overflow-hidden">
<div class="overflow-x-auto">
    <table class="w-full min-w-[780px]">

    <!-- HEAD -->
    <thead>
        <tr class="border-b border-gray-100 ">
        <th class="text-left font-semibold text-black pl-7 px-4 py-4">NO</th>
        <th class="text-center font-semibold text-black px-4 py-4">Name</th>
        <th class="text-center font-semibold text-black px-4 py-4">Logo</th>
        <th class="text-center font-semibold text-black px-4 py-4">Benner</th>
        <th class="text-center font-semibold text-black px-4 py-4">Action</th>
        </tr>
    </thead>

    <!-- BODY -->
    <tbody class="divide-y divide-gray-50">

        <!-- Row 2 -->
        <tr class="hover:bg-gray-50/70 transition-colors">
            <td class="px-5 py-4 text-base text-left text-gray-600 pl-7">2</td>
            <td class="px-4 py-4 text-base text-center text-gray-600">mark@gmail.com</td>
            <td class="px-4 py-4 text-center">
                <div class="text-3xl">😊</div>
            </td>
            <td class="px-4 py-4 text-base text-center text-gray-600">mark@gmail.com</td>
            <td class="px-4 py-4 text-center">
                <div class="flex items-center justify-center gap-1.5">
                <button class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:bg-blue-50 hover:text-blue-500 transition-colors">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/>
                    <path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                    </svg>
                </button>
                <button class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:bg-red-50 hover:text-red-500 transition-colors">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <polyline points="3 6 5 6 21 6"/>
                    <path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/>
                    <path d="M10 11v6M14 11v6"/>
                    <path d="M9 6V4a1 1 0 011-1h4a1 1 0 011 1v2"/>
                    </svg>
                </button>
                </div>
            </td>
        </tr>

        <!-- Row 2 -->
        <tr class="hover:bg-gray-50/70 transition-colors">
            <td class="px-5 py-4 text-base text-left text-gray-600 pl-7">2</td>
            <td class="px-4 py-4 text-base text-center">mark@gmail.com</td>
            <td class="px-4 py-4 text-center">
                <div class="text-3xl">😊</div>
            </td>
            <td class="px-4 py-4 text-base text-center text-gray-600">mark@gmail.com</td>
            <td class="px-4 py-4 text-center">
                <div class="flex items-center justify-center gap-1.5">
                <button class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:bg-blue-50 hover:text-blue-500 transition-colors">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/>
                    <path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                    </svg>
                </button>
                <button class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:bg-red-50 hover:text-red-500 transition-colors">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <polyline points="3 6 5 6 21 6"/>
                    <path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/>
                    <path d="M10 11v6M14 11v6"/>
                    <path d="M9 6V4a1 1 0 011-1h4a1 1 0 011 1v2"/>
                    </svg>
                </button>
                </div>
            </td>
        </tr>

        <!-- Row 2 -->
        <tr class="hover:bg-gray-50/70 transition-colors">
            <td class="px-5 py-4 text-base text-left text-gray-600 pl-7">2</td>
            <td class="px-4 py-4 text-base text-center text-gray-600">mark@gmail.com</td>
            <td class="px-4 py-4 text-center">
                <div class="text-3xl">😊</div>
            </td>
            <td class="px-4 py-4 text-base text-center text-gray-600">mark@gmail.com</td>
            <td class="px-4 py-4 text-center">
                <div class="flex items-center justify-center gap-1.5">
                <button class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:bg-blue-50 hover:text-blue-500 transition-colors">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/>
                    <path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                    </svg>
                </button>
                <button class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:bg-red-50 hover:text-red-500 transition-colors">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <polyline points="3 6 5 6 21 6"/>
                    <path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/>
                    <path d="M10 11v6M14 11v6"/>
                    <path d="M9 6V4a1 1 0 011-1h4a1 1 0 011 1v2"/>
                    </svg>
                </button>
                </div>
            </td>
        </tr>

        <!-- Row 2 -->
        <tr class="hover:bg-gray-50/70 transition-colors">
            <td class="px-5 py-4 text-base text-left text-gray-600 pl-7">2</td>
            <td class="px-4 py-4 text-base text-center text-gray-600">mark@gmail.com</td>
            <td class="px-4 py-4 text-center">
                <div class="text-3xl">😊</div>
            </td>
            <td class="px-4 py-4 text-base text-center text-gray-600">mark@gmail.com</td>
            <td class="px-4 py-4 text-center">
                <div class="flex items-center justify-center gap-1.5">
                <button class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:bg-blue-50 hover:text-blue-500 transition-colors">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/>
                    <path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                    </svg>
                </button>
                <button class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:bg-red-50 hover:text-red-500 transition-colors">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <polyline points="3 6 5 6 21 6"/>
                    <path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/>
                    <path d="M10 11v6M14 11v6"/>
                    <path d="M9 6V4a1 1 0 011-1h4a1 1 0 011 1v2"/>
                    </svg>
                </button>
                </div>
            </td>
        </tr>

        <!-- Row 2 -->
        <tr class="hover:bg-gray-50/70 transition-colors">
            <td class="px-5 py-4 text-base text-left text-gray-600 pl-7">2</td>
            <td class="px-4 py-4 text-base text-center text-gray-600">mark@gmail.com</td>
            <td class="px-4 py-4 text-center">
                <div class="text-3xl">😊</div>
            </td>
            <td class="px-4 py-4 text-base text-center text-gray-600">mark@gmail.com</td>
            <td class="px-4 py-4 text-center">
                <div class="flex items-center justify-center gap-1.5">
                <button class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:bg-blue-50 hover:text-blue-500 transition-colors">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/>
                    <path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                    </svg>
                </button>
                <button class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:bg-red-50 hover:text-red-500 transition-colors">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <polyline points="3 6 5 6 21 6"/>
                    <path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/>
                    <path d="M10 11v6M14 11v6"/>
                    <path d="M9 6V4a1 1 0 011-1h4a1 1 0 011 1v2"/>
                    </svg>
                </button>
                </div>
            </td>
        </tr>


    </tbody>
    </table>
</div>

<!-- ── PAGINATION ── -->
<div class="border-t border-gray-100 px-5 py-3 flex flex-wrap items-center justify-end gap-3 text- text-gray-500">
    <span>Items per page:</span>
    <div class="flex items-center gap-1 border border-gray-200 rounded-lg px-2.5 py-1.5 bg-white cursor-pointer">
    <span class="font-semibold text-gray-700">5</span>
    <svg class="w-3 h-3 text-gray-400 ml-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
        <path d="M6 9l6 6 6-6"/>
    </svg>
    </div>
    <span class="text-gray-400">1 – 5 of 9</span>
    <div class="flex items-center gap-1">
    <!-- First -->
    <button class="w-7 h-7 flex items-center justify-center rounded-lg border border-gray-100 text-gray-300 bg-gray-50 cursor-not-allowed text- font-bold">|◀</button>
    <!-- Prev -->
    <button class="w-7 h-7 flex items-center justify-center rounded-lg border border-gray-100 text-gray-300 bg-gray-50 cursor-not-allowed text- font-bold">◀</button>
    <!-- Next -->
    <button class="w-7 h-7 flex items-center justify-center rounded-lg border border-gray-200 text-gray-600 bg-white hover:bg-gray-50 transition-colors cursor-pointer text- font-bold">▶</button>
    <!-- Last -->
    <button class="w-7 h-7 flex items-center justify-center rounded-lg border border-gray-200 text-gray-600 bg-white hover:bg-gray-50 transition-colors cursor-pointer text- font-bold">▶|</button>
    </div>
</div>

</div>



@endsection