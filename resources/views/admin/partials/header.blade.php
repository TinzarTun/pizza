<!-- Top Header -->
<header class="bg-white shadow-sm sticky top-0 z-30">
    <div class="px-4 sm:px-6 md:px-8 py-3 md:py-4 flex flex-wrap items-center justify-between gap-3">
        <!-- Left -->
        <div class="flex items-center gap-3">
            <button id="openSidebarBtn" class="lg:hidden text-gray-700 text-xl focus:outline-none hover:text-red-600">
                <i class="fas fa-bars"></i>
            </button>
            <h2 class="text-xl md:text-2xl font-bold text-gray-900">Dashboard</h2>
        </div>

        <!-- Right -->
        <div class="flex items-center gap-3 sm:gap-4 flex-wrap">

            <div class="relative">
                <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                <input type="text" placeholder="Search..." class="pl-9 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-red-600 focus:ring-1 focus:ring-red-200 w-36 sm:w-48 md:w-56 transition-all">
            </div>

            <button class="relative">
                <i class="fas fa-bell text-xl text-gray-600 hover:text-gray-900"></i>
                <span class="absolute -top-1 -right-2 bg-red-600 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center">3</span>
            </button>

            <div class="flex items-center gap-2 border-l pl-3 border-gray-200">
                <i class="fas fa-user-circle text-2xl text-gray-600"></i>
                <span class="hidden sm:inline text-sm font-medium text-gray-700">Admin</span>
            </div>
        </div>
    </div>
</header>
