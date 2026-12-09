<!-- Mobile Sidebar Backdrop -->
<div
    x-show="sidebarOpen"
    x-transition:enter="transition-opacity ease-linear duration-200"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition-opacity ease-linear duration-200"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    @click="sidebarOpen = false"
    class="fixed inset-0 z-40 bg-gray-900/50 md:hidden"
    style="display: none;"
></div>

<!-- Sidebar -->
<aside
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0'"
    class="fixed inset-y-0 left-0 z-50 w-64 shrink-0 bg-white border-r border-gray-200 flex flex-col transform transition-transform duration-200 ease-in-out md:static md:translate-x-0"
>
    <!-- Brand Logo -->
    <div class="h-16 flex items-center justify-between md:justify-center px-6 border-b border-gray-200 shrink-0">
        <a href="{{ route('dashboard') }}" class="text-lg font-bold italic tracking-tight text-[#0B63F6]">
            E-learning
        </a>

        <button
            type="button"
            @click="sidebarOpen = false"
            class="md:hidden inline-flex items-center justify-center p-1.5 rounded-md text-gray-400 hover:text-gray-600 hover:bg-gray-100 focus:outline-none"
            aria-label="Close sidebar"
        >
            <svg class="h-5 w-5" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <!-- Navigation Links -->
    @php
        $baseItemClass = 'flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-colors duration-150';
        $activeItemClass = 'bg-[#0B63F6] text-white shadow-sm';
        $inactiveItemClass = 'text-gray-600 hover:bg-gray-100 hover:text-gray-900';
    @endphp

    <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
        <!-- <a
            href="{{ route('dashboard') }}"
            class="{{ $baseItemClass }} {{ request()->routeIs('dashboard') ? $activeItemClass : $inactiveItemClass }}"
        >
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5M5.25 9.75V20.25a.75.75 0 00.75.75h4.5v-5.25a1.5 1.5 0 011.5-1.5h0a1.5 1.5 0 011.5 1.5V21h4.5a.75.75 0 00.75-.75V9.75" />
            </svg>
            <span>{{ __('Dashboard') }}</span>
        </a> -->

        @php
            $isAdmin = auth()->user()?->isAdmin();
            $courseUrl = $isAdmin ? route('admin.courses.index') : route('courses.index');
            $isCourseActive = $isAdmin ? request()->routeIs('admin.*') : request()->routeIs('courses.*');
        @endphp

        <a
            href="{{ $courseUrl }}"
            class="{{ $baseItemClass }} {{ $isCourseActive ? $activeItemClass : $inactiveItemClass }}"
        >
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 6h6m-6 4h4" />
            </svg>
            <span>Course</span>
        </a>
    </nav>
</aside>
