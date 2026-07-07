<!-- Dashboard -->
<a href="/mahasiswa/dashboard"
    class="flex items-center space-x-3 px-4 py-3 rounded-xl transition-all duration-200 text-sm font-medium {{ request()->is('mahasiswa/dashboard') ? 'bg-primary-50 text-primary-600 dark:bg-slate-800/80 dark:text-primary-400' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800/50' }}">
    <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round"
            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
    </svg>
    <span :class="sidebarCollapsed ? 'md:hidden' : 'block'">Dashboard</span>
</a>

<!-- Cari Dosen -->
<a href="{{ route('mahasiswa.dosen.index') }}"
    class="flex items-center space-x-3 px-4 py-3 rounded-xl transition-all duration-200 text-sm font-medium {{ request()->routeIs('mahasiswa.dosen.index') ? 'bg-primary-50 text-primary-600 dark:bg-slate-800/80 dark:text-primary-400' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800/50' }}">
    <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
    </svg>
    <span :class="sidebarCollapsed ? 'md:hidden' : 'block'">Cari Dosen</span>
</a>

<!-- Mata Kuliah -->
<a href="{{ route('mahasiswa.mata-kuliah') }}"
    class="flex items-center space-x-3 px-4 py-3 rounded-xl transition-all duration-200 text-sm font-medium {{ request()->routeIs('mahasiswa.mata-kuliah') ? 'bg-primary-50 text-primary-600 dark:bg-slate-800/80 dark:text-primary-400' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800/50' }}">
    <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round"
            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
    </svg>
    <span :class="sidebarCollapsed ? 'md:hidden' : 'block'">Mata Kuliah</span>
</a>

<!-- Review Saya -->
<a href="{{ route('mahasiswa.review.index') }}"
    class="flex items-center space-x-3 px-4 py-3 rounded-xl transition-all duration-200 text-sm font-medium {{ request()->routeIs('mahasiswa.review.index') ? 'bg-primary-50 text-primary-600 dark:bg-slate-800/80 dark:text-primary-400' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800/50' }}">
    <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round"
            d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.907c.961 0 1.36 1.243.58 1.8L16.037 12.8a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.385-1.8.58-1.8h4.907a1 1 0 00.95-.69l1.519-4.674z" />
    </svg>
    <span :class="sidebarCollapsed ? 'md:hidden' : 'block'">Review Saya</span>
</a>

<!-- Forum -->
<a href="{{ route('mahasiswa.diskusi.index') }}"
    class="flex items-center space-x-3 px-4 py-3 rounded-xl transition-all duration-200 text-sm font-medium {{ request()->routeIs('mahasiswa.diskusi.index') ? 'bg-primary-50 text-primary-600 dark:bg-slate-800/80 dark:text-primary-400' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800/50' }}">
    <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round"
            d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l4-4z" />
    </svg>
    <span :class="sidebarCollapsed ? 'md:hidden' : 'block'">Forum</span>
</a>

<!-- Bookmark -->
<a href="{{ route('mahasiswa.bookmark.index') }}"
    class="flex items-center space-x-3 px-4 py-3 rounded-xl transition-all duration-200 text-sm font-medium {{ request()->routeIs('mahasiswa.bookmark.index') ? 'bg-primary-50 text-primary-600 dark:bg-slate-800/80 dark:text-primary-400' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800/50' }}">
    <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
    </svg>
    <span :class="sidebarCollapsed ? 'md:hidden' : 'block'">Bookmark</span>
</a>

<!-- Semester Planner -->
<a href="{{ route('mahasiswa.semester-plan.index') }}"
    class="flex items-center space-x-3 px-4 py-3 rounded-xl transition-all duration-200 text-sm font-medium {{ request()->routeIs('mahasiswa.semester-plan.index') ? 'bg-primary-50 text-primary-600 dark:bg-slate-800/80 dark:text-primary-400' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800/50' }}">
    <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round"
            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 00-2 2z" />
    </svg>
    <span :class="sidebarCollapsed ? 'md:hidden' : 'block'">Semester Planner</span>
</a>

<!-- Profil -->
<a href="/profile/edit"
    class="flex items-center space-x-3 px-4 py-3 rounded-xl transition-all duration-200 text-sm font-medium {{ request()->is('profile/edit') ? 'bg-primary-50 text-primary-600 dark:bg-slate-800/80 dark:text-primary-400' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800/50' }}">
    <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round"
            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
    </svg>
    <span :class="sidebarCollapsed ? 'md:hidden' : 'block'">Profil</span>
</a>
