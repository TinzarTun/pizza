<!-- Mobile overlay (darkens background when sidebar open) -->
<div id="mobileOverlay" class="fixed inset-0 bg-black/50 z-30 hidden lg:hidden transition-opacity duration-300"></div>

<!-- Sidebar -->
<aside id="sidebar" class="fixed lg:relative top-0 left-0 z-40 w-64 h-full bg-white shadow-xl transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out sidebar-transition flex flex-col">

    <div class="p-6 border-b border-gray-200 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-red-600 flex items-center gap-2">
                <i class="fas fa-pizza-slice text-red-600"></i> Pizzaro
            </h1>
            <p class="text-xs text-gray-600 mt-1">Admin Panel</p>
        </div>
        <button id="closeSidebarBtn" class="lg:hidden text-gray-500 hover:text-red-600 text-xl">
            <i class="fas fa-times"></i>
        </button>
    </div>

    <nav class="mt-6 flex-1">
        <a href="#" class="nav-link flex items-center gap-3 px-6 py-3 text-gray-900 font-semibold bg-red-50 border-l-4 border-red-600">
            <i class="fas fa-tachometer-alt w-5 text-red-600"></i> Dashboard
        </a>
        <a href="#" class="nav-link flex items-center gap-3 px-6 py-3 text-gray-600 hover:text-gray-900 hover:bg-gray-50 transition-all">
            <i class="fas fa-box w-5"></i> Orders
        </a>
        <a href="#" class="nav-link flex items-center gap-3 px-6 py-3 text-gray-600 hover:text-gray-900 hover:bg-gray-50 transition-all">
            <i class="fas fa-utensils w-5"></i> Menu Items
        </a>
        <a href="#" class="nav-link flex items-center gap-3 px-6 py-3 text-gray-600 hover:text-gray-900 hover:bg-gray-50 transition-all">
            <i class="fas fa-users w-5"></i> Users
        </a>
        <a href="#" class="nav-link flex items-center gap-3 px-6 py-3 text-gray-600 hover:text-gray-900 hover:bg-gray-50 transition-all">
            <i class="fas fa-credit-card w-5"></i> Payments
        </a>
        <a href="#" class="nav-link flex items-center gap-3 px-6 py-3 text-gray-600 hover:text-gray-900 hover:bg-gray-50 transition-all">
            <i class="fas fa-chart-line w-5"></i> Reports
        </a>
        <a href="#" class="nav-link flex items-center gap-3 px-6 py-3 text-gray-600 hover:text-gray-900 hover:bg-gray-50 transition-all">
            <i class="fas fa-cog w-5"></i> Settings
        </a>
    </nav>

    <div class="p-6 border-t border-gray-200 bg-white mt-auto">
        <button class="w-full px-4 py-2 bg-red-600 text-white font-semibold rounded-lg hover:bg-red-700 transition-all flex items-center justify-center gap-2">
            <i class="fas fa-sign-out-alt"></i> Logout
        </button>
    </div>
</aside>
