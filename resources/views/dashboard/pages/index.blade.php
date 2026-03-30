@extends('layouts.dashboard')

@section('title', 'Page Management')

@section('content')


<!-- Header Section -->
<div class="md:flex-row md:items-center justify-between gap-4 mb-6 fu text-gray-800 dark:text-gray-100">
  <div class="bg-white rounded-2xl shadow-sm border border-gray-300 px-10 py-4 flex items-center justify-between">

    <!-- Left: Page Title -->
    <h1 class="text-xl font-bold text-black">Page Management</h1>

    <!-- Right: Breadcrumb -->
    <div class="flex items-center gap-2 text-sm text-gray-500">
      <a href="#" class="hover:text-gray-700 transition-colors">Home</a>
      <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span>
      <span class="bg-gray-100 text-gray-700 font-medium px-3 py-1 rounded-full">Page Management</span>
    </div>
  </div>
</div>

<!-- FILTER dan SEARCH -->
<div class="bg-white rounded-2xl mb-10 border border-gray-200 shadow-sm px-6 py-6">

    <div class="grid grid-cols-4 gap-6">

        <!-- SEARCH -->
        <div class="flex flex-col">
            <label class="text-xs text-gray-500 mb-1">Search</label>

            <div class="flex items-center gap-2 border border-gray-300 rounded-xl px-4 py-2.5 hover:border-gray-400 transition">
                <svg class="w-4 h-4 text-gray-400" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"/>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>

                <input 
                    type="text"
                    placeholder="Search..."
                    class="w-full text-sm text-gray-600 outline-none bg-transparent"
                />
            </div>
        </div>

        <!-- FILTER Status -->
        <div class="flex flex-col">
            <div class="flex flex-col relative dropdown-wrapper">
                <label class="text-xs text-gray-500 mb-1">
                    Status
                </label>

                <button 
                    onclick="toggleDropdown('statusDropdown','chevronStatus')" 
                    class="flex items-center justify-between border border-gray-300 rounded-xl px-4 py-2.5 text-sm text-gray-600 bg-white hover:border-gray-400 transition"
                >

                    <span id="filterLabelStatus">Select Status</span>

                    <svg id="chevronStatus"
                        class="w-4 h-4 text-gray-400 transition-transform duration-200"
                        viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2">
                        <path d="M6 9l6 6 6-6"/>
                    </svg>
                </button>

                <!-- DROPDOWN -->
                <div id="statusDropdown"
                    class="hidden absolute dropdown-menu top-full left-0 mt-2 w-full bg-white border border-gray-200 rounded-xl shadow-lg overflow-hidden z-50">

                    <div onclick="selectOption('filterLabelStatus','Draft','statusDropdown')"
                        class="px-4 py-2.5 text-sm text-gray-600 hover:bg-gray-100 cursor-pointer">
                        Draft
                    </div>

                    <div onclick="selectOption('filterLabelStatus','Published','statusDropdown')"
                        class="px-4 py-2.5 text-sm text-gray-600 hover:bg-gray-100 cursor-pointer">
                        Published
                    </div>

                    <div onclick="selectOption('filterLabelStatus','Archived','statusDropdown')"
                        class="px-4 py-2.5 text-sm text-gray-600 hover:bg-gray-100 cursor-pointer">
                        Archived
                    </div>

                </div>
            </div>
        </div>

        <!-- FILTER Template -->
        <div class="flex flex-col">
            <div class="flex flex-col relative dropdown-wrapper">
                <label class="text-xs text-gray-500 mb-1">
                    Template
                </label>

                <button 
                    onclick="toggleDropdown('templateDropdown','chevronTemplate')" 
                    class="flex items-center justify-between border border-gray-300 rounded-xl px-4 py-2.5 text-sm text-gray-600 bg-white hover:border-gray-400 transition"
                >

                    <span id="filterLabelTemplate">Select Template</span>

                    <svg id="chevronTemplate"
                        class="w-4 h-4 text-gray-400 transition-transform duration-200"
                        viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2">
                        <path d="M6 9l6 6 6-6"/>
                    </svg>
                </button>

                <!-- DROPDOWN -->
                <div id="templateDropdown"
                    class="hidden absolute dropdown-menu top-full left-0 mt-2 w-full bg-white border border-gray-200 rounded-xl shadow-lg overflow-hidden z-50">

                    <div onclick="selectOption('filterLabelTemplate','Default','templateDropdown')"
                        class="px-4 py-2.5 text-sm text-gray-600 hover:bg-gray-100 cursor-pointer">
                        Default
                    </div>

                    <div onclick="selectOption('filterLabelTemplate','Landing Page','templateDropdown')"
                        class="px-4 py-2.5 text-sm text-gray-600 hover:bg-gray-100 cursor-pointer">
                        Landing Page
                    </div>

                    <div onclick="selectOption('filterLabelTemplate','About Page','templateDropdown')"
                        class="px-4 py-2.5 text-sm text-gray-600 hover:bg-gray-100 cursor-pointer">
                        About Page
                    </div>

                    <div onclick="selectOption('filterLabelTemplate','Contact Page','templateDropdown')"
                        class="px-4 py-2.5 text-sm text-gray-600 hover:bg-gray-100 cursor-pointer">
                        Contact Page
                    </div>

                    <div onclick="selectOption('filterLabelTemplate','Services Page','templateDropdown')"
                        class="px-4 py-2.5 text-sm text-gray-600 hover:bg-gray-100 cursor-pointer">
                        Services Page
                    </div>

                </div>
            </div>
        </div>

        <!-- FILTER Parent Page -->
        <div class="flex flex-col">
            <div class="flex flex-col relative dropdown-wrapper">
                <label class="text-xs text-gray-500 mb-1">
                    Parent Page
                </label>

                <button 
                    onclick="toggleDropdown('parentPageDropdown','chevronParentPage')" 
                    class="flex items-center justify-between border border-gray-300 rounded-xl px-4 py-2.5 text-sm text-gray-600 bg-white hover:border-gray-400 transition"
                >

                    <span id="filterLabelParentPage">Select Parent Page</span>

                    <svg id="chevronParentPage"
                        class="w-4 h-4 text-gray-400 transition-transform duration-200"
                        viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2">
                        <path d="M6 9l6 6 6-6"/>
                    </svg>
                </button>

                <!-- DROPDOWN -->
                <div id="parentPageDropdown"
                    class="hidden absolute dropdown-menu top-full left-0 mt-2 w-full bg-white border border-gray-200 rounded-xl shadow-lg overflow-hidden z-50">

                    <div onclick="selectOption('filterLabelParentPage','Home','parentPageDropdown')"
                        class="px-4 py-2.5 text-sm text-gray-600 hover:bg-gray-100 cursor-pointer">
                        Home
                    </div>

                    <div onclick="selectOption('filterLabelParentPage','About','parentPageDropdown')"
                        class="px-4 py-2.5 text-sm text-gray-600 hover:bg-gray-100 cursor-pointer">
                        About
                    </div>

                    <div onclick="selectOption('filterLabelParentPage','Contact','parentPageDropdown')"
                        class="px-4 py-2.5 text-sm text-gray-600 hover:bg-gray-100 cursor-pointer">
                        Contact
                    </div>

                </div>
            </div>
        </div>

        <!-- FILTER Show in Menu -->
        <div class="flex flex-col">
            <div class="flex flex-col relative dropdown-wrapper">
                <label class="text-xs text-gray-500 mb-1">
                    Show in Menu
                </label>

                <button 
                    onclick="toggleDropdown('showInMenuDropdown','chevronShowInMenu')" 
                    class="flex items-center justify-between border border-gray-300 rounded-xl px-4 py-2.5 text-sm text-gray-600 bg-white hover:border-gray-400 transition"
                >

                    <span id="filterLabelShowInMenu">Select Show in Menu</span>

                    <svg id="chevronShowInMenu"
                        class="w-4 h-4 text-gray-400 transition-transform duration-200"
                        viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2">
                        <path d="M6 9l6 6 6-6"/>
                    </svg>
                </button>

                <!-- DROPDOWN -->
                <div id="showInMenuDropdown"
                    class="hidden absolute dropdown-menu top-full left-0 mt-2 w-full bg-white border border-gray-200 rounded-xl shadow-lg overflow-hidden z-50">

                    <div onclick="selectOption('filterLabelShowInMenu','Yes','showInMenuDropdown')"
                        class="px-4 py-2.5 text-sm text-gray-600 hover:bg-gray-100 cursor-pointer">
                        Yes
                    </div>

                    <div onclick="selectOption('filterLabelShowInMenu','No','showInMenuDropdown')"
                        class="px-4 py-2.5 text-sm text-gray-600 hover:bg-gray-100 cursor-pointer">
                        No
                    </div>

                </div>
            </div>
        </div>

        <!-- FILTER Sort By -->
        <div class="flex flex-col">
            <div class="flex flex-col relative dropdown-wrapper">
                <label class="text-xs text-gray-500 mb-1">
                    Sort By
                </label>

                <button 
                    onclick="toggleDropdown('sortDropdown','chevronSort')" 
                    class="flex items-center justify-between border border-gray-300 rounded-xl px-4 py-2.5 text-sm text-gray-600 bg-white hover:border-gray-400 transition"
                >

                    <span id="filterLabelSort">Select Sort By</span>

                    <svg id="chevronSort"
                        class="w-4 h-4 text-gray-400 transition-transform duration-200"
                        viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2">
                        <path d="M6 9l6 6 6-6"/>
                    </svg>
                </button>

                <!-- DROPDOWN -->
                <div id="sortDropdown"
                    class="hidden absolute dropdown-menu top-full left-0 mt-2 w-full bg-white border border-gray-200 rounded-xl shadow-lg overflow-hidden z-50">

                    <div onclick="selectOption('filterLabelSort','Name','sortDropdown')"
                        class="px-4 py-2.5 text-sm text-gray-600 hover:bg-gray-100 cursor-pointer">
                        Name
                    </div>

                    <div onclick="selectOption('filterLabelSort','Price','sortDropdown')"
                        class="px-4 py-2.5 text-sm text-gray-600 hover:bg-gray-100 cursor-pointer">
                        Price
                    </div>

                </div>
            </div>
        </div>

        <!-- FILTER Sort Direction -->
        <div class="flex flex-col">
            <div class="flex flex-col relative dropdown-wrapper">
                <label class="text-xs text-gray-500 mb-1">
                    Sort Direction
                </label>

                <button 
                    onclick="toggleDropdown('sortDirectionDropdown','chevronSortDirection')" 
                    class="flex items-center justify-between border border-gray-300 rounded-xl px-4 py-2.5 text-sm text-gray-600 bg-white hover:border-gray-400 transition"
                >

                    <span id="filterLabelSortDirection">Select Sort Direction</span>

                    <svg id="chevronSortDirection"
                        class="w-4 h-4 text-gray-400 transition-transform duration-200"
                        viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2">
                        <path d="M6 9l6 6 6-6"/>
                    </svg>
                </button>

                <!-- DROPDOWN -->
                <div id="sortDirectionDropdown"
                    class="hidden absolute dropdown-menu top-full left-0 mt-2 w-full bg-white border border-gray-200 rounded-xl shadow-lg overflow-hidden z-50">

                    <div onclick="selectOption('filterLabelSortDirection','Ascending','sortDirectionDropdown')"
                        class="px-4 py-2.5 text-sm text-gray-600 hover:bg-gray-100 cursor-pointer">
                        Ascending
                    </div>

                    <div onclick="selectOption('filterLabelSortDirection','Descending','sortDirectionDropdown')"
                        class="px-4 py-2.5 text-sm text-gray-600 hover:bg-gray-100 cursor-pointer">
                        Descending
                    </div>

                </div>
            </div>
        </div>

        <!-- ROW 3 RESET -->
        <button class="col-start-1 bg-[#1e6b52] border border-gray-300 text-white text-sm font-medium px-4 py-2.5 rounded-xl transition">
            Search
        </button>

        <!-- ROW 3 RESET -->
        <button class="col-start-2 border border-gray-300 text-gray-600 text-sm font-medium px-4 py-2.5 rounded-xl hover:bg-gray-100 transition">
            Reset Filter
        </button>

        <!-- ROW 3 BUTTON -->
        <a href="{{ url('/dashboard/pages/create') }}" class="bg-[#1e6b52] text-white font-semibold text-sm px-5 py-2.5 rounded-xl flex items-center justify-center gap-2 hover:bg-[#185643] transition">
            <button >

                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2.5">
                    <line x1="12" y1="5" x2="12" y2="19"/>
                    <line x1="5" y1="12" x2="19" y2="12"/>
                </svg>
            </button>
            Add Data
        </a>

    </div>

</div>



<!-- ================= TABLE CARD ================= -->
<div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[900px] text-sm">

            <!-- ================= HEADER ================= -->
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-4 text-center font-semibold text-gray-700">
                        Title
                    </th>
                    <th class="px-6 py-4 text-center font-semibold text-gray-700">
                        Slug
                    </th>
                    <th class="px-6 py-4 text-center font-semibold text-gray-700">
                        Template
                    </th>
                    <th class="px-6 py-4 text-center font-semibold text-gray-700">
                        Status
                    </th>
                    <th class="px-6 py-4 text-center font-semibold text-gray-700">
                        View
                    </th>

                    <th class="px-6 py-4 text-center font-semibold text-gray-700">
                        Created By
                    </th>

                    <th class="px-6 py-4 text-center font-semibold text-gray-700">
                        Created At
                    </th>

                    <th class="px-6 py-4 text-center font-semibold text-gray-700">
                        Action
                    </th>

                </tr>
            </thead>

            <!-- ================= BODY ================= -->
            <tbody class="divide-y divide-gray-200">

                <!-- ROW -->
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 text-center font-medium text-gray-800">
                        Home
                    </td>

                    <td class="px-6 py-4 text-center font-medium text-gray-800">
                        home
                    </td>
                    <td class="px-6 py-4 text-center font-medium text-gray-800">
                        Default
                    </td>
                    
                    <td class="px-6 py-4 text-center">
                        <span
                            class="px-3 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-700">
                            Draft
                        </span>
                    </td>

                    <td class="px-6 py-4 text-center font-medium text-gray-800">
                        100
                    </td>

                    <td class="px-6 py-4 text-center font-medium text-gray-800">
                        Admin
                    </td>


                    <td class="px-6 py-4 text-center text-gray-500">
                        20 Feb 2023
                    </td>

                    <!-- ACTION -->
                    <td class="px-4 py-4 text-center">
                        <div class="flex items-center justify-center gap-1.5">
                            <!-- Edit -->
                            <button
                                class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:bg-blue-50 hover:text-blue-500 transition-colors">
                                <svg
                                    width="15"
                                    height="15"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round">
                                    <path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/>
                                    <path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                </svg>
                            </button>
                            <!-- Delete -->
                            <button
                                class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:bg-red-50 hover:text-red-500 transition-colors">
                                <svg
                                    width="15"
                                    height="15"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round">
                                    <polyline points="3 6 5 6 21 6"/>
                                    <path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/>
                                    <path d="M10 11v6M14 11v6"/>
                                    <path d="M9 6V4a1 1 0 011-1h4a1 1 0 011 1v2"/>
                                </svg>
                            </button>
                        </div>
                    </td>

                </tr>

                <!-- ROW -->
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 text-center font-medium text-gray-800">
                        Home
                    </td>

                    <td class="px-6 py-4 text-center font-medium text-gray-800">
                        home
                    </td>
                    <td class="px-6 py-4 text-center font-medium text-gray-800">
                        Default
                    </td>
                    
                    <td class="px-6 py-4 text-center">
                        <span
                            class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">
                            Active
                        </span>
                    </td>

                    <td class="px-6 py-4 text-center font-medium text-gray-800">
                        100
                    </td>

                    <td class="px-6 py-4 text-center font-medium text-gray-800">
                        Admin
                    </td>


                    <td class="px-6 py-4 text-center text-gray-500">
                        20 Feb 2023
                    </td>

                    <!-- ACTION -->
                    <!-- action -->
                    <td class="px-4 py-4 text-center">
                        <div class="flex items-center justify-center gap-1.5">
                            <!-- Edit -->
                            <button
                                class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:bg-blue-50 hover:text-blue-500 transition-colors">
                                <svg
                                    width="15"
                                    height="15"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round">
                                    <path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/>
                                    <path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                </svg>
                            </button>
                            <!-- Delete -->
                            <button
                                class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:bg-red-50 hover:text-red-500 transition-colors">
                                <svg
                                    width="15"
                                    height="15"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round">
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

    <!-- PAGINATION -->
    <div class="border-t border-gray-200 px-6 py-4 flex flex-wrap items-center justify-between gap-4 text-sm text-gray-600">
    
        <!-- Items per page -->
        <div class="flex items-center gap-3">
    
            <span class="text-gray-500">Items per page</span>
    
            <button
                class="flex items-center gap-2 border border-gray-300 rounded-lg px-3 py-1.5 bg-white hover:border-gray-400 transition">
    
                <span class="font-medium text-gray-700">5</span>
    
                <svg class="w-3 h-3 text-gray-400" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2">
                    <path d="M6 9l6 6 6-6"/>
                </svg>
    
            </button>
    
        </div>
    
    
        <!-- Pagination Info -->
        <div class="text-gray-500">
            1 – 5 of 9
        </div>
    
    
        <!-- Navigation -->
        <div class="flex items-center gap-2">
    
            <!-- First -->
            <button
                class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 text-gray-400 bg-gray-50 cursor-not-allowed">
    
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2">
                    <path d="M11 17l-5-5 5-5"/>
                    <path d="M18 17l-5-5 5-5"/>
                </svg>
    
            </button>
    
    
            <!-- Prev -->
            <button
                class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 text-gray-400 bg-gray-50 cursor-not-allowed">
    
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2">
                    <path d="M15 18l-6-6 6-6"/>
                </svg>
    
            </button>
    
    
            <!-- Page -->
            <button
                class="w-8 h-8 flex items-center justify-center rounded-lg bg-[#1e6b52] text-white font-semibold">
                1
            </button>
    
            <button
                class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 hover:bg-gray-50">
                2
            </button>
    
    
            <!-- Next -->
            <button
                class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 hover:bg-gray-50 transition">
    
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2">
                    <path d="M9 18l6-6-6-6"/>
                </svg>
    
            </button>
    
    
            <!-- Last -->
            <button
                class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 hover:bg-gray-50 transition">
    
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2">
                    <path d="M6 17l5-5-5-5"/>
                    <path d="M13 17l5-5-5-5"/>
                </svg>
    
            </button>
    
        </div>
    
    </div>
</div>



@endsection