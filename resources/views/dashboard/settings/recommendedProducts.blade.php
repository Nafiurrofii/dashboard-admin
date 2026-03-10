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


<div class="bg-white rounded-3xl p-4 w-full shadow-2xl">

    <!-- Top row: 2 equal columns -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-3">
        <div class="bg-gray-200 rounded-2xl aspect-square"></div>
        <div class="bg-gray-200 rounded-2xl aspect-square"></div>
    </div>

    <!-- Bottom row: full width -->
    <div class="grid grid-cols-1 gap-3 aspect-video">
        <div class="bg-gray-200 rounded-2xl w-full"></div>

    </div>
</div>


@endsection