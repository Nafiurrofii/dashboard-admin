@extends('layouts.dashboard')

@section('title', 'Create Product Management')

@section('content')


<!-- Header Section -->
<div class="md:flex-row md:items-center justify-between gap-4 mb-6 fu text-gray-800 dark:text-gray-100">
  <div class="bg-white rounded-2xl shadow-sm border border-gray-300 px-10 py-4 flex items-center justify-between">

    <!-- Left: Page Title -->
    <h1 class="text-xl font-bold text-black">Create Product Management</h1>

    <!-- Right: Breadcrumb -->
    <div class="flex items-center gap-2 text-sm text-gray-500">
      <a href="#" class="hover:text-gray-700 transition-colors">Home</a>
      <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span>
      <span class="bg-gray-100 text-gray-700 font-medium px-3 py-1 rounded-full">Create Product Management</span>
    </div>
  </div>
</div>



<div class="bg-white rounded-2xl border border-gray-200 shadow-sm w-full overflow-hidden">

  <!-- ── Header ── -->
  <!-- Tabs -->
  <div class="px-6 pt-6 pb-0">
    <div class="flex gap-8 border-b border-gray-100 text-sm font-medium">
      <button onclick="setTab('preview')" id="tab-preview"
        class="pb-3 border-b-2 border-[#1e6b52] text-[#1e6b52] transition-colors -mb-px">Store Assignment</button>
      <button onclick="setTab('html')" id="tab-html"
        class="pb-3 border-b-2 border-transparent text-gray-400 hover:text-gray-600 transition-colors -mb-px">Basic Info</button>
      <button onclick="setTab('typescript')" id="tab-typescript"
        class="pb-3 border-b-2 border-transparent text-gray-400 hover:text-gray-600 transition-colors -mb-px">SEO & Meta</button>
      <button onclick="setTab('typescript')" id="tab-typescript"
        class="pb-3 border-b-2 border-transparent text-gray-400 hover:text-gray-600 transition-colors -mb-px">Image Cover</button>
      <button onclick="setTab('typescript')" id="tab-typescript"
        class="pb-3 border-b-2 border-transparent text-gray-400 hover:text-gray-600 transition-colors -mb-px">Variants</button>
      <button onclick="setTab('typescript')" id="tab-typescript"
        class="pb-3 border-b-2 border-transparent text-gray-400 hover:text-gray-600 transition-colors -mb-px">Categories</button>
    </div>
  </div>

  <!-- ══════════ PREVIEW TAB ══════════ -->
  <div id="content-preview" class="p-6 space-y-5">

    <!-- Title -->
    <p class="text-gray-800 text-xl">Result</p>
    <p class="text-gray-800 text-sm">Result</p>

    <div class="bg-[#f0f2f7] rounded-2xl p-5 w-full">
      <!-- Checkbox -->
      <label class="flex items-center gap-2.5 cursor-pointer w-fit">
        <input type="checkbox" class="w-4 h-4 rounded border-gray-300"/>
        <span class="text-sm text-gray-600">Kupang</span>
      </label>
    </div>

    <div class="bg-[#f0f2f7] rounded-2xl p-5 w-full">
      <!-- Checkbox -->
      <label class="flex items-center gap-2.5 cursor-pointer w-fit">
        <input type="checkbox" class="w-4 h-4 rounded border-gray-300"/>
        <span class="text-sm text-gray-600">Samarinda</span>
      </label>
    </div>

    <!-- Default Text -->
    <div>
      <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">Default Text</label>
      <input type="text" value="George deo"
        class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-700 bg-white transition-colors"/>
    </div>

    <!-- Email -->
    <div>
      <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">Email</label>
      <input type="email" placeholder=""
        class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-700 bg-white transition-colors"/>
    </div>

    <!-- Password -->
    <div>
      <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">Password</label>
      <input type="password" placeholder=""
        class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-700 bg-white transition-colors"/>
    </div>

    <!-- Textarea -->
    <div>
      <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">Textarea</label>
      <textarea rows="5"
        class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm text-gray-700 bg-white resize-y transition-colors"></textarea>
    </div>

    <!-- Checkboxes + Radios -->
    <div class="grid grid-cols-2 gap-y-3 gap-x-6">
      <!-- Checkboxes -->
      <div class="space-y-3">
        <label class="flex items-center gap-3 text-[13px] text-gray-600 cursor-pointer">
          <input type="checkbox" class="w-4 h-4 rounded border-gray-300"/>
          Check this custom checkbox
        </label>
        <label class="flex items-center gap-3 text-[13px] text-gray-600 cursor-pointer">
          <input type="checkbox" class="w-4 h-4 rounded border-gray-300"/>
          Check this custom checkbox
        </label>
        <label class="flex items-center gap-3 text-[13px] text-gray-600 cursor-pointer">
          <input type="checkbox" class="w-4 h-4 rounded border-gray-300"/>
          Check this custom checkbox
        </label>
      </div>

      <!-- Radios -->
      <div class="space-y-3">
        <label class="flex items-center gap-3 text-[13px] text-gray-600 cursor-pointer">
          <input type="radio" name="custom-radio" class="w-4 h-4"/>
          Toggle this custom radio
        </label>
        <label class="flex items-center gap-3 text-[13px] text-gray-600 cursor-pointer">
          <input type="radio" name="custom-radio" class="w-4 h-4"/>
          Toggle this custom radio
        </label>
        <label class="flex items-center gap-3 text-[13px] text-gray-600 cursor-pointer">
          <input type="radio" name="custom-radio" class="w-4 h-4"/>
          Toggle this custom radio
        </label>
      </div>
    </div>

    <!-- Select -->
    <div>
      <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">Select</label>
      <div class="relative">
        <select class="w-full border border-gray-200 rounded-xl px-4 py-2.5 pr-10 text-sm text-gray-700 bg-white appearance-none cursor-pointer transition-colors">
          <option>One</option>
          <option>Two</option>
          <option selected>Three</option>
          <option>Four</option>
          <option>Five</option>
        </select>
        <svg class="absolute right-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none"
             viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M6 9l6 6 6-6"/>
        </svg>
      </div>
    </div>

    <!-- Submit -->
    <div class="pt-1">
      <button class="bg-[#1e6b52] text-white text-sm font-semibold px-6 py-2.5 rounded-xl hover:opacity-90 transition-opacity">
        Submit
      </button>
    </div>

  </div>

  <!-- ══════════ HTML TAB ══════════ -->
  <div id="content-html" class="hidden p-6">
    <!-- ── General ── -->
        <h2 class="font-bold text-gray-800 text-base mb-4">General</h2>

        <!-- Product Name -->
        <div class="mb-4">
          <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">
            Product Name <span class="text-red-500">*</span>
          </label>
          <input type="text" placeholder="Product name"
            class="w-full border border-gray-300 rounded-lg px-3.5 py-2.5 text-sm text-gray-700 bg-white transition-colors"/>
        </div>

        <!-- SKU -->
        <div class="mb-4">
          <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">
            SKU <span class="text-red-500">*</span>
          </label>
          <input type="text" placeholder="SKU"
            class="w-full border border-gray-300 rounded-lg px-3.5 py-2.5 text-sm text-gray-700 bg-white transition-colors"/>
          <p class="text-[11px] text-gray-400 mt-1.5">A SKU is required and recommended to be unique.</p>
        </div>

        <!-- Description -->
        <div>
          <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">Short Description</label>
          <textarea class="border w-full h-30 border-gray-300 rounded-lg px-3.5 py-2.5 text-sm text-gray-700 bg-white transition-colors" name="" id=""></textarea>
        </div>

        <!-- Description -->
         <div>
          <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">Description</label>
          <div class="">
              <textarea id="editor" class="h-20" name="isi_post"></textarea>
          </div>
        </div>
        
        <!-- Product Name -->
        <div class="mb-4">
          <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">
            Product Name <span class="text-red-500">*</span>
          </label>
          <input type="text" placeholder="Product name"
            class="w-full border border-gray-300 rounded-lg px-3.5 py-2.5 text-sm text-gray-700 bg-white transition-colors"/>
        </div>
        
        <!-- Product Name -->
        <div class="mb-4">
          <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">
            Product Name <span class="text-red-500">*</span>
          </label>
          <input type="text" placeholder="Product name"
            class="w-full border border-gray-300 rounded-lg px-3.5 py-2.5 text-sm text-gray-700 bg-white transition-colors"/>
        </div>
        
        <!-- Product Name -->
        <div class="mb-4">
          <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">
            Product Name <span class="text-red-500">*</span>
          </label>
          <input type="text" placeholder="Product name"
            class="w-full border border-gray-300 rounded-lg px-3.5 py-2.5 text-sm text-gray-700 bg-white transition-colors"/>
        </div>
        
        <!-- Product Name -->
        <div class="mb-4">
          <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">
            Product Name <span class="text-red-500">*</span>
          </label>
          <input type="text" placeholder="Product name"
            class="w-full border border-gray-300 rounded-lg px-3.5 py-2.5 text-sm text-gray-700 bg-white transition-colors"/>
        </div>
        
        <!-- Product Name -->
        <div class="mb-4">
          <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">
            Product Name <span class="text-red-500">*</span>
          </label>
          <input type="text" placeholder="Product name"
            class="w-full border border-gray-300 rounded-lg px-3.5 py-2.5 text-sm text-gray-700 bg-white transition-colors"/>
        </div>



  </div>

  <!-- ══════════ TYPESCRIPT TAB ══════════ -->
  <div id="content-typescript" class="hidden p-6">
    <h1>veienivne</h1>
  </div>

  <!-- ══════════ TYPESCRIPT TAB ══════════ -->
  <div id="content-typescript" class="hidden p-6">
    <h1>veienivne</h1>
  </div>

  <!-- ══════════ TYPESCRIPT TAB ══════════ -->
  <div id="content-typescript" class="hidden p-6">
    <h1>veienivne</h1>
  </div>

</div>

<script>
  function setTab(tab) {
    ['preview','html','typescript'].forEach(t => {
      const content = document.getElementById(`content-${t}`);
      const btn     = document.getElementById(`tab-${t}`);
      const active  = t === tab;
      content.classList.toggle('hidden', !active);
      btn.classList.toggle('border-[#1e6b52]', active);
      btn.classList.toggle('text-[#1e6b52]',   active);
      btn.classList.toggle('border-transparent', !active);
      btn.classList.toggle('text-gray-400',     !active);
    });
  }
</script>





















  <!-- ══ LAYOUT: left (main) + right (sidebar) ══ -->
  <div class="grid grid-cols-1 lg:grid-cols-5 gap-5 items-start">

    <!-- ════════════════════════════════
         LEFT COLUMN (main, 3 cols)
    ════════════════════════════════ -->
    <div class="lg:col-span-3 space-y-5">

      <!-- ── General ── -->
      <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
        <h2 class="font-bold text-gray-800 text-base mb-4">General</h2>

        <!-- Product Name -->
        <div class="mb-4">
          <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">
            Product Name <span class="text-red-500">*</span>
          </label>
          <input type="text" placeholder="Product name"
            class="w-full border border-red-400 rounded-lg px-3.5 py-2.5 text-sm text-gray-700 bg-white transition-colors"/>
          <p class="text-[11px] text-gray-400 mt-1.5">A product name is required and recommended to be unique.</p>
        </div>

        <!-- Description -->
        <div>
          <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">Description</label>

          <!-- Toolbar -->
          <div class="border border-gray-200 rounded-t-lg px-3 py-2 flex flex-wrap items-center gap-0.5 bg-gray-50 border-b-0">
            <!-- Bold, Italic, Underline -->
            <button class="toolbar-btn font-extrabold">B</button>
            <button class="toolbar-btn italic text-[13px]">I</button>
            <button class="toolbar-btn underline text-[13px]">U</button>
            <div class="w-px h-5 bg-gray-200 mx-1"></div>
            <!-- Lists -->
            <button class="toolbar-btn">
              <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"><line x1="9" y1="6" x2="20" y2="6"/><line x1="9" y1="12" x2="20" y2="12"/><line x1="9" y1="18" x2="20" y2="18"/><circle cx="4" cy="6" r="1" fill="currentColor"/><circle cx="4" cy="12" r="1" fill="currentColor"/><circle cx="4" cy="18" r="1" fill="currentColor"/></svg>
            </button>
            <button class="toolbar-btn">
              <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"><line x1="10" y1="6" x2="21" y2="6"/><line x1="10" y1="12" x2="21" y2="12"/><line x1="10" y1="18" x2="21" y2="18"/><path d="M4 6h1v4H4"/><path d="M4 10h2"/><path d="M6 18H4c0-1 2-2 2-3s-1-1.5-2-1"/></svg>
            </button>
            <div class="w-px h-5 bg-gray-200 mx-1"></div>
            <!-- Heading select -->
            <select class="text-xs border border-gray-200 rounded px-2 py-1 bg-white text-gray-600 outline-none cursor-pointer">
              <option>Heading</option>
              <option>H1</option><option>H2</option><option>H3</option>
            </select>
            <div class="w-px h-5 bg-gray-200 mx-1"></div>
            <!-- Link, Image -->
            <button class="toolbar-btn">
              <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 13a5 5 0 007.54.54l3-3a5 5 0 00-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 00-7.54-.54l-3 3a5 5 0 007.07 7.07l1.71-1.71"/></svg>
            </button>
            <button class="toolbar-btn">
              <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
            </button>
            <div class="w-px h-5 bg-gray-200 mx-1"></div>
            <!-- Font color, Highlight -->
            <button class="toolbar-btn">
              <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 20h16"/><path d="M6 16l6-12 6 12"/><path d="M8.5 11h7"/></svg>
            </button>
            <button class="toolbar-btn">
              <svg viewBox="0 0 24 24" class="w-4 h-4" fill="currentColor"><path d="M20.707 5.826l-3.535-3.533a1 1 0 00-1.414 0L7.096 10.91a1 1 0 000 1.414l3.535 3.533a1 1 0 001.414 0l8.662-8.617a1 1 0 000-1.414zM5 16L3 21l5-2-4-3z"/></svg>
            </button>
            <div class="w-px h-5 bg-gray-200 mx-1"></div>
            <!-- Align -->
            <button class="toolbar-btn">
              <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="15" y2="18"/></svg>
            </button>
            <button class="toolbar-btn">
              <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="6" y1="12" x2="18" y2="12"/><line x1="4" y1="18" x2="20" y2="18"/></svg>
            </button>
            <button class="toolbar-btn">
              <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="9" y1="12" x2="21" y2="12"/><line x1="6" y1="18" x2="21" y2="18"/></svg>
            </button>
            <button class="toolbar-btn">
              <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
            </button>
          </div>
          <!-- Editable area -->
          <div contenteditable="true"
            class="border border-gray-200 rounded-b-lg px-3.5 py-3 min-h-[80px] text-sm text-gray-400 focus:outline-none focus:border-[#1e6b52] transition-colors bg-white">
            Type here...
          </div>
          <p class="text-[11px] text-gray-400 mt-1.5">Set a description to the product for better visibility.</p>
        </div>
      </div>

      <!-- ── Media ── -->
      <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
        <h2 class="font-bold text-gray-800 text-base mb-4">Media</h2>
        <div class="dropzone rounded-xl p-8 flex flex-col items-center justify-center text-center cursor-pointer hover:bg-green-50 transition-colors">
          <div class="text-4xl mb-3">🖼️</div>
          <p class="font-semibold text-gray-600 text-sm mb-1">Drop or select file</p>
          <p class="text-xs text-gray-400">
            Drop files here or click to <span class="text-[#1e6b52] font-semibold underline">browse</span> through your machine.
          </p>
        </div>
        <p class="text-[12px] text-gray-500 mt-3 font-medium">Files:</p>
      </div>

      <!-- ── Variation ── -->
      <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
        <h2 class="font-bold text-gray-800 text-base mb-4">Variation</h2>
        <label class="block text-[13px] font-semibold text-gray-700 mb-2">Add Product Variations</label>
        <div class="flex items-center gap-2 flex-wrap">
          <div class="relative">
            <select class="border border-gray-200 rounded-lg px-3.5 py-2.5 pr-8 text-sm text-gray-700 bg-white appearance-none cursor-pointer outline-none focus:border-[#1e6b52]">
              <option>Size</option>
              <option>Color</option>
              <option>Material</option>
              <option>Weight</option>
            </select>
            <svg class="absolute right-2.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none"
                 viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6 6-6"/></svg>
          </div>
          <input type="text" placeholder="Variations"
            class="border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm text-gray-700 bg-white outline-none focus:border-[#1e6b52] w-40"/>
          <button class="w-8 h-8 bg-red-500 text-white rounded-lg flex items-center justify-center font-bold text-base hover:opacity-90 transition-opacity flex-shrink-0">✕</button>
        </div>
        <button class="mt-3 flex items-center gap-1.5 text-[13px] font-semibold text-[#1e6b52] border border-[#1e6b52]/30 bg-[#f0faf6] px-4 py-2 rounded-lg hover:bg-[#e0f5ec] transition-colors">
          <span class="text-base leading-none">+</span> Add another variations
        </button>
      </div>

      <!-- ── Pricing ── -->
      <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
        <h2 class="font-bold text-gray-800 text-base mb-4">Pricing</h2>

        <!-- Base Price -->
        <div class="mb-4">
          <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">
            Base Price <span class="text-red-500">*</span>
          </label>
          <input type="number" placeholder="Base Price"
            class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm text-gray-700 bg-white outline-none focus:border-[#1e6b52] transition-colors"/>
          <p class="text-[11px] text-gray-400 mt-1.5">Set the product price.</p>
        </div>

        <!-- Discount Type -->
        <div class="mb-4">
          <label class="block text-[13px] font-semibold text-gray-700 mb-2">
            Discount Type <span class="text-red-500">*</span>
          </label>
          <div class="flex flex-wrap gap-4">
            <label class="flex items-center gap-2 text-[13px] text-gray-600 cursor-pointer">
              <input type="radio" name="discount" value="none" class="w-4 h-4"/> No Discount
            </label>
            <label class="flex items-center gap-2 text-[13px] text-gray-600 cursor-pointer">
              <input type="radio" name="discount" value="pct" class="w-4 h-4"/> Percentage %
            </label>
            <label class="flex items-center gap-2 text-[13px] text-gray-600 cursor-pointer">
              <input type="radio" name="discount" value="fixed" class="w-4 h-4"/> Fixed Price
            </label>
          </div>
        </div>

        <!-- Tax Class + VAT -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">
              Tax Class <span class="text-red-500">*</span>
            </label>
            <div class="relative">
              <select class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 pr-8 text-sm text-gray-500 bg-white appearance-none cursor-pointer outline-none focus:border-[#1e6b52]">
                <option value="">Tax Class</option>
                <option>Standard Rate</option>
                <option>Reduced Rate</option>
                <option>Zero Rate</option>
              </select>
              <svg class="absolute right-2.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none"
                   viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6 6-6"/></svg>
            </div>
            <p class="text-[11px] text-gray-400 mt-1.5">Set the product tax class.</p>
          </div>
          <div>
            <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">
              VAT Amount (%) <span class="text-red-500">*</span>
            </label>
            <input type="text" placeholder="Product name"
              class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm text-gray-700 bg-white outline-none focus:border-[#1e6b52] transition-colors placeholder:text-gray-400"/>
            <p class="text-[11px] text-gray-400 mt-1.5">Set the product VAT about.</p>
          </div>
        </div>
      </div>

    </div>

    <!-- ════════════════════════════════
         RIGHT COLUMN (sidebar, 2 cols)
    ════════════════════════════════ -->
    <div class="lg:col-span-2 space-y-5">

      <!-- ── Thumbnail ── -->
      <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
        <h2 class="font-bold text-gray-800 text-base mb-3">Thumbnail</h2>
        <div class="dropzone-thumb rounded-xl p-6 flex flex-col items-center justify-center text-center cursor-pointer hover:bg-green-50 transition-colors mb-3">
          <p class="font-semibold text-gray-500 text-sm mb-1">Drop or select file</p>
          <p class="text-xs text-gray-400">
            Drop files here or click to <span class="text-[#1e6b52] font-semibold underline">browse</span> through your machine.
          </p>
        </div>
        <p class="text-[11px] text-gray-400 leading-relaxed">
          Set the product thumbnail image. Only *.png, *.jpg and *.jpeg image files are accepted.
        </p>
        <p class="text-[12px] text-gray-500 mt-2 font-medium">Files:</p>
      </div>

      <!-- ── Status ── -->
      <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
        <div class="flex items-center justify-between mb-3">
          <h2 class="font-bold text-gray-800 text-base">Status</h2>
          <span class="w-2.5 h-2.5 rounded-full bg-green-500 flex-shrink-0"></span>
        </div>
        <div class="relative mb-2">
          <select class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 pr-8 text-sm text-gray-500 bg-white appearance-none cursor-pointer outline-none focus:border-[#1e6b52]">
            <option value="">Select status</option>
            <option>Published</option>
            <option>Draft</option>
            <option>Scheduled</option>
          </select>
          <svg class="absolute right-2.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none"
               viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6 6-6"/></svg>
        </div>
        <p class="text-[11px] text-gray-400">Set the product status.</p>
      </div>

      <!-- ── Product Details ── -->
      <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
        <h2 class="font-bold text-gray-800 text-base mb-4">Product Details</h2>

        <!-- Categories -->
        <div class="mb-4">
          <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">Categories</label>
          <div class="relative mb-1.5">
            <select class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 pr-8 text-sm text-gray-700 bg-white appearance-none cursor-pointer outline-none focus:border-[#1e6b52]">
              <option>Watches</option>
              <option>Electronics</option>
              <option>Clothing</option>
              <option>Accessories</option>
            </select>
            <svg class="absolute right-2.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none"
                 viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6 6-6"/></svg>
          </div>
          <p class="text-[11px] text-gray-400 mb-3">Add product to a category.</p>
          <button class="flex items-center gap-1.5 text-[13px] font-semibold text-[#1e6b52] border border-[#1e6b52]/30 bg-[#f0faf6] px-4 py-2 rounded-lg hover:bg-[#e0f5ec] transition-colors">
            <span class="text-base leading-none">+</span> Create new category
          </button>
        </div>

        <!-- Tags -->
        <div>
          <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">Tags</label>
          <input type="text" placeholder="Tags"
            class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm text-gray-700 bg-white outline-none focus:border-[#1e6b52] transition-colors placeholder:text-gray-400"/>
        </div>
      </div>

      <!-- ── Product Template ── -->
      <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
        <h2 class="font-bold text-gray-800 text-base mb-1">Product Template</h2>
        <label class="block text-[13px] font-semibold text-gray-700 mt-3 mb-1.5">Select a product template</label>
        <div class="relative mb-2">
          <select class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 pr-8 text-sm text-gray-500 bg-white appearance-none cursor-pointer outline-none focus:border-[#1e6b52]">
            <option value="">Select template</option>
            <option>Default Template</option>
            <option>Grid Layout</option>
            <option>List Layout</option>
          </select>
          <svg class="absolute right-2.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none"
               viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6 6-6"/></svg>
        </div>
        <p class="text-[11px] text-gray-400 leading-relaxed">
          Assign a template from your current theme to define how a single product is displayed.
        </p>
      </div>

    </div>
  </div>

  <!-- ══ FOOTER: Add Product / Cancel ══ -->
  <div class="flex items-center gap-3 mt-5">
    <button class="bg-[#1e6b52] text-white text-sm font-semibold px-6 py-2.5 rounded-xl hover:opacity-90 transition-opacity">
      Add Product
    </button>
    <button class="text-sm font-semibold text-gray-600 hover:text-gray-800 transition-colors px-2 py-2.5">
      Cancel
    </button>
  </div>






@endsection