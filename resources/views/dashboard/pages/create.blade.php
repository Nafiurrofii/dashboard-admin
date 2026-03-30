@extends('layouts.dashboard')

@section('title', 'Create Page Management')

@section('content')


<!-- Header Section -->
<div class="md:flex-row md:items-center justify-between gap-4 mb-6 fu text-gray-800 dark:text-gray-100">
  <div class="bg-white rounded-2xl shadow-sm border border-gray-300 px-10 py-4 flex items-center justify-between">

    <!-- Left: Page Title -->
    <h1 class="text-xl font-bold text-black">Create Page Management</h1>

    <!-- Right: Breadcrumb -->
    <div class="flex items-center gap-2 text-sm text-gray-500">
      <a href="#" class="hover:text-gray-700 transition-colors">Home</a>
      <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span>
      <span class="bg-gray-100 text-gray-700 font-medium px-3 py-1 rounded-full">Create Page Management</span>
    </div>
  </div>
</div>



<div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-5 gap-6 items-start">

  <!-- left -->
  <div class="lg:col-span-3 bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
    <div class="p-6">
      <!-- PREVIEW -->
      <div id="left-tab-preview">
        <!-- Account Details section -->
        <div class="mb-6 pb-6 border-b border-gray-100">
          <h3 class="font-semibold text-gray-800 text-[15px] mb-4">Account Details</h3>
          <div class="space-y-4">

            <div>
              <label class="block text-[13px] font-medium text-gray-600 mb-1.5">Title</label>
              <input type="text" value="John Deo"
                class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm text-gray-700 bg-white"/>
            </div>

            <div>
              <label class="block text-[13px] font-medium text-gray-600 mb-1.5">Slug</label>
              <input type="text" value="John Deo"
                class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm text-gray-700 bg-white"/>
            </div>

            <div>
              <label class="block text-[13px] font-medium text-gray-600 mb-1.5">Content</label>
              <input type="text" value="John Deo"
                class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm text-gray-700 bg-white"/>
            </div>

            <div>
              <label class="block text-[13px] font-medium text-gray-600 mb-1.5">Excerpt</label>
              <input type="text" value="John Deo"
                class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm text-gray-700 bg-white"/>
            </div>

          </div>
        </div>

        <!-- Personal Info section -->
        <div class="mb-6">
          <h3 class="font-semibold text-gray-800 text-[15px] mb-4">Personal Info</h3>
          <div class="space-y-4">

            <div>
              <label class="block text-[13px] font-medium text-gray-600 mb-1.5">SEO Title</label>
              <input type="text" value="John Deo"
                class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm text-gray-700 bg-white"/>
            </div>

            <div>
              <label class="block text-[13px] font-medium text-gray-600 mb-1.5">SEO Description</label>
              <input type="text" value="John Deo"
                class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm text-gray-700 bg-white"/>
            </div>

            <div>
              <label class="block text-[13px] font-medium text-gray-600 mb-1.5">SEO Keywords</label>
              <input type="text" value="John Deo"
                class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm text-gray-700 bg-white"/>
            </div>

            <div>
              <label class="block text-[13px] font-medium text-gray-600 mb-1.5">OG Title</label>
              <input type="text" value="John Deo"
                class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm text-gray-700 bg-white"/>
            </div>

            <div>
              <label class="block text-[13px] font-medium text-gray-600 mb-1.5">OG Description</label>
              <input type="text" value="John Deo"
                class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm text-gray-700 bg-white"/>
            </div>

            <div>
              <label class="block text-[13px] font-medium text-gray-600 mb-1.5">OG Image</label>
              <input type="text" value="John Deo"
                class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm text-gray-700 bg-white"/>
            </div>

            <div>
              <label class="block text-[13px] font-medium text-gray-600 mb-1.5">Twitter Title</label>
              <input type="text" value="John Deo"
                class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm text-gray-700 bg-white"/>
            </div>

            <div>
              <label class="block text-[13px] font-medium text-gray-600 mb-1.5">Twitter Description</label>
              <input type="text" value="John Deo"
                class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm text-gray-700 bg-white"/>
            </div>

            <div>
              <label class="block text-[13px] font-medium text-gray-600 mb-1.5">Twitter Image</label>
              <input type="text" value="John Deo"
                class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm text-gray-700 bg-white"/>
            </div>

            <div>
              <label class="block text-[13px] font-medium text-gray-600 mb-1.5">Canonical URL</label>
              <input type="text" value="John Deo"
                class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm text-gray-700 bg-white"/>
            </div>

            <div>
              <label class="block text-[13px] font-medium text-gray-600 mb-1.5">Robots</label>
              <input type="text" value="John Deo"
                class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm text-gray-700 bg-white"/>
            </div>

            <div>
              <label class="block text-[13px] font-medium text-gray-600 mb-1.5">Schema Markup (JSON)</label>
              <input type="text" value="John Deo"
                class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm text-gray-700 bg-white"/>
            </div>

          </div>
        </div>
      </div>

    </div>
  </div>


  
  <!-- right -->
  <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">

    <!-- Tab Content -->
    <div class="p-6">

      <!-- PREVIEW -->
      <div id="right-tab-preview">

        <!-- Personal Info -->
        <div class="mb-6">
          <h3 class="font-semibold text-gray-800 text-[15px] mb-4">Personal Info</h3>
          <div class="space-y-4">

            <div>
              <label class="block text-[13px] font-medium text-gray-600 mb-1.5">Status</label>
              <div class="relative">
                <select class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm text-gray-700 bg-white appearance-none cursor-pointer">
                  <option value="">Select country</option>
                  <option>Indonesia</option>
                  <option>India</option>
                  <option>United States</option>
                </select>
                <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none"
                     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6 6-6"/></svg>
              </div>
            </div>

            <div>
              <label class="block text-[13px] font-medium text-gray-600 mb-1.5">Publish Date</label>
              <input type="date"
                class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm text-gray-700 bg-white"/>
            </div>

            <div>
              <label class="block text-[13px] font-medium text-gray-600 mb-1.5">Parent Page</label>
              <div class="relative">
                <select class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm text-gray-700 bg-white appearance-none cursor-pointer">
                  <option value="">Select country</option>
                  <option>Indonesia</option>
                  <option>India</option>
                </select>
                <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none"
                     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6 6-6"/></svg>
              </div>
            </div>

            <div>
              <label class="block text-[13px] font-medium text-gray-600 mb-1.5">Template</label>
              <div class="relative">
                <select class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm text-gray-700 bg-white appearance-none cursor-pointer">
                  <option value="">Select country</option>
                  <option>Indonesia</option>
                  <option>India</option>
                </select>
                <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none"
                     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6 6-6"/></svg>
              </div>
            </div>

            <div>
              <label class="block text-[13px] font-medium text-gray-600 mb-1.5">Sort Order</label>
              <input type="number" placeholder="123 4567 123"
                class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm text-gray-700 bg-white placeholder:text-gray-400"/>
            </div>
          </div>
        </div>

        <!-- Personal Info -->
        <div class="mb-6">
          <h3 class="font-semibold text-gray-800 text-[15px] mb-4">Personal Info</h3>
          <div class="space-y-4">

            <div>
              <label class="block text-[13px] font-medium text-gray-600 mb-1.5">Status</label>
              <div class="relative">
                <select class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm text-gray-700 bg-white appearance-none cursor-pointer">
                  <option value="">Select country</option>
                  <option>Indonesia</option>
                  <option>India</option>
                  <option>United States</option>
                </select>
                <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none"
                     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6 6-6"/></svg>
              </div>
            </div>


          </div>
        </div>

        <!-- Actions -->
        <div class="flex gap-3">
          <button class="bg-[#1e6b52] text-white text-sm font-semibold px-6 py-2.5 rounded-lg hover:opacity-90 transition-opacity">Submit</button>
          <button class="bg-red-500 text-white text-sm font-semibold px-6 py-2.5 rounded-lg hover:opacity-90 transition-opacity">Cancel</button>
        </div>
      </div>

    </div>
  </div>
  

</div>

















@endsection