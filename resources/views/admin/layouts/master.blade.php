<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Admin Dashboard - Pizzaro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            background: #F5F5F5;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', sans-serif;
        }
        .sidebar-transition {
            transition: transform 0.3s ease-in-out;
        }
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</head>
<body class="antialiased">

    <div class="flex h-screen overflow-hidden relative bg-gray-100">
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

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col overflow-hidden">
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

            <!-- Main Content -->
            <main class="flex-1 overflow-y-auto p-4 sm:p-6 md:p-8">

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 md:gap-6 mb-8">
                    <!-- Today's Orders -->
                    <div class="bg-white rounded-xl shadow-md p-5 hover:shadow-lg transition-shadow border border-gray-100">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="text-sm font-semibold text-gray-600 uppercase tracking-wide">Today's Orders</h3>
                            <i class="fas fa-shopping-cart text-2xl text-red-500"></i>
                        </div>
                        <p class="text-3xl font-bold text-gray-900 mb-1">47</p>
                        <p class="text-xs text-green-600 flex items-center gap-1"><i class="fas fa-arrow-up"></i> 12% from yesterday</p>
                    </div>
                    <!-- Today's Revenue -->
                    <div class="bg-white rounded-xl shadow-md p-5 hover:shadow-lg transition-shadow">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="text-sm font-semibold text-gray-600 uppercase tracking-wide">Today's Revenue</h3>
                            <i class="fas fa-dollar-sign text-2xl text-green-500"></i>
                        </div>
                        <p class="text-3xl font-bold text-gray-900 mb-1">$1,850</p>
                        <p class="text-xs text-green-600 flex items-center gap-1"><i class="fas fa-arrow-up"></i> 8% from yesterday</p>
                    </div>
                    <!-- Active Users -->
                    <div class="bg-white rounded-xl shadow-md p-5 hover:shadow-lg transition-shadow">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="text-sm font-semibold text-gray-600 uppercase tracking-wide">Active Users</h3>
                            <i class="fas fa-users text-2xl text-blue-500"></i>
                        </div>
                        <p class="text-3xl font-bold text-gray-900 mb-1">234</p>
                        <p class="text-xs text-green-600 flex items-center gap-1"><i class="fas fa-arrow-up"></i> 15% from last week</p>
                    </div>
                    <!-- Avg Order Value -->
                    <div class="bg-white rounded-xl shadow-md p-5 hover:shadow-lg transition-shadow">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="text-sm font-semibold text-gray-600 uppercase tracking-wide">Avg Order Value</h3>
                            <i class="fas fa-chart-simple text-2xl text-purple-500"></i>
                        </div>
                        <p class="text-3xl font-bold text-gray-900 mb-1">$39.36</p>
                        <p class="text-xs text-green-600 flex items-center gap-1"><i class="fas fa-arrow-up"></i> 5% from yesterday</p>
                    </div>
                </div>

                <!-- Recent Orders & Order Status -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 md:gap-8 mb-8">
                    <!-- Recent Orders -->
                    <div class="lg:col-span-2 bg-white rounded-xl shadow-md overflow-hidden">
                        <div class="p-5 border-b border-gray-200 flex justify-between items-center flex-wrap gap-2">
                            <h3 class="text-xl font-bold text-gray-900 flex items-center gap-2"><i class="fas fa-clock text-red-500"></i> Recent Orders</h3>
                            <a href="#" class="text-red-600 text-sm font-semibold hover:underline">View All <i class="fas fa-arrow-right"></i></a>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full min-w-[480px]">
                                <thead class="bg-gray-50 border-b border-gray-200">
                                    <tr>
                                        <th class="px-5 py-3 text-left font-semibold text-gray-900 text-sm">Order ID</th>
                                        <th class="px-5 py-3 text-left font-semibold text-gray-900 text-sm">Customer</th>
                                        <th class="px-5 py-3 text-left font-semibold text-gray-900 text-sm">Amount</th>
                                        <th class="px-5 py-3 text-left font-semibold text-gray-900 text-sm">Status</th>
                                        <th class="px-5 py-3 text-left font-semibold text-gray-900 text-sm">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
                                        <td class="px-5 py-3 font-mono text-sm font-semibold">#12357</td>
                                        <td class="px-5 py-3 flex items-center gap-2"><i class="fas fa-user-circle text-gray-400"></i> Sarah Johnson</td>
                                        <td class="px-5 py-3 font-medium">$54.07</td>
                                        <td class="px-5 py-3"><span class="px-2.5 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs font-semibold"><i class="fas fa-truck mr-1"></i> In Transit</span></td>
                                        <td class="px-5 py-3"><button class="text-red-600 hover:text-red-800 text-sm font-semibold"><i class="far fa-eye mr-1"></i> View</button></td>
                                    </tr>
                                    <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
                                        <td class="px-5 py-3 font-mono text-sm font-semibold">#12356</td>
                                        <td class="px-5 py-3 flex items-center gap-2"><i class="fas fa-user-circle text-gray-400"></i> Mike Chen</td>
                                        <td class="px-5 py-3 font-medium">$32.50</td>
                                        <td class="px-5 py-3"><span class="px-2.5 py-1 bg-orange-100 text-orange-800 rounded-full text-xs font-semibold"><i class="fas fa-fire mr-1"></i> Preparing</span></td>
                                        <td class="px-5 py-3"><button class="text-red-600 hover:text-red-800 text-sm font-semibold"><i class="far fa-eye mr-1"></i> View</button></td>
                                    </tr>
                                    <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
                                        <td class="px-5 py-3 font-mono text-sm font-semibold">#12355</td>
                                        <td class="px-5 py-3 flex items-center gap-2"><i class="fas fa-user-circle text-gray-400"></i> Emma Davis</td>
                                        <td class="px-5 py-3 font-medium">$45.98</td>
                                        <td class="px-5 py-3"><span class="px-2.5 py-1 bg-green-100 text-green-800 rounded-full text-xs font-semibold"><i class="fas fa-check-circle mr-1"></i> Delivered</span></td>
                                        <td class="px-5 py-3"><button class="text-red-600 hover:text-red-800 text-sm font-semibold"><i class="far fa-eye mr-1"></i> View</button></td>
                                    </tr>
                                    <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
                                        <td class="px-5 py-3 font-mono text-sm font-semibold">#12354</td>
                                        <td class="px-5 py-3 flex items-center gap-2"><i class="fas fa-user-circle text-gray-400"></i> John Martinez</td>
                                        <td class="px-5 py-3 font-medium">$28.99</td>
                                        <td class="px-5 py-3"><span class="px-2.5 py-1 bg-green-100 text-green-800 rounded-full text-xs font-semibold"><i class="fas fa-check-circle mr-1"></i> Delivered</span></td>
                                        <td class="px-5 py-3"><button class="text-red-600 hover:text-red-800 text-sm font-semibold"><i class="far fa-eye mr-1"></i> View</button></td>
                                    </tr>
                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="px-5 py-3 font-mono text-sm font-semibold">#12353</td>
                                        <td class="px-5 py-3 flex items-center gap-2"><i class="fas fa-user-circle text-gray-400"></i> Lisa Wong</td>
                                        <td class="px-5 py-3 font-medium">$67.20</td>
                                        <td class="px-5 py-3"><span class="px-2.5 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs font-semibold"><i class="fas fa-truck mr-1"></i> In Transit</span></td>
                                        <td class="px-5 py-3"><button class="text-red-600 hover:text-red-800 text-sm font-semibold"><i class="far fa-eye mr-1"></i> View</button></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Order Status -->
                    <div class="bg-white rounded-xl shadow-md p-5">
                        <h3 class="text-lg font-bold text-gray-900 mb-5 flex items-center gap-2"><i class="fas fa-chart-pie text-red-500"></i> Order Status</h3>
                        <div class="space-y-5">
                            <div>
                                <div class="flex justify-between mb-1.5">
                                    <span class="text-sm font-semibold text-gray-700"><i class="fas fa-check-circle text-green-500 mr-1"></i> Delivered</span>
                                    <span class="text-sm font-bold text-gray-900">65%</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2.5">
                                    <div class="bg-green-600 h-2.5 rounded-full" style="width: 65%"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex justify-between mb-1.5">
                                    <span class="text-sm font-semibold text-gray-700"><i class="fas fa-shipping-fast text-yellow-500 mr-1"></i> In Transit</span>
                                    <span class="text-sm font-bold text-gray-900">20%</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2.5">
                                    <div class="bg-yellow-500 h-2.5 rounded-full" style="width: 20%"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex justify-between mb-1.5">
                                    <span class="text-sm font-semibold text-gray-700"><i class="fas fa-utensils text-orange-500 mr-1"></i> Preparing</span>
                                    <span class="text-sm font-bold text-gray-900">10%</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2.5">
                                    <div class="bg-orange-500 h-2.5 rounded-full" style="width: 10%"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex justify-between mb-1.5">
                                    <span class="text-sm font-semibold text-gray-700"><i class="fas fa-ban text-red-500 mr-1"></i> Cancelled</span>
                                    <span class="text-sm font-bold text-gray-900">5%</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2.5">
                                    <div class="bg-red-600 h-2.5 rounded-full" style="width: 5%"></div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 pt-4 border-t border-gray-100 text-center text-xs text-gray-500">
                            <i class="fas fa-chart-line mr-1"></i> Based on last 30 days
                        </div>
                    </div>
                </div>

                <!-- Top Selling Pizzas -->
                <div class="bg-white rounded-xl shadow-md">
                    <div class="p-5 border-b border-gray-200">
                        <h3 class="text-xl font-bold text-gray-900 flex items-center gap-2"><i class="fas fa-crown text-yellow-500"></i> Top Selling Pizzas</h3>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 p-6">
                        <div class="border border-gray-200 rounded-2xl p-4 text-center hover:shadow-lg transition-all group bg-white">
                            <div class="text-5xl mb-3"><i class="fas fa-pizza-slice text-red-500 group-hover:scale-110 transition"></i></div>
                            <h4 class="font-bold text-gray-900 text-lg">Pepperoni Supreme</h4>
                            <p class="text-2xl font-extrabold text-red-600 my-2">$14.99</p>
                            <p class="text-sm text-gray-500"><i class="fas fa-chart-simple mr-1"></i> Sold: 156 times</p>
                            <button class="mt-3 text-red-600 text-sm font-semibold opacity-70 group-hover:opacity-100">Details <i class="fas fa-chevron-right"></i></button>
                        </div>
                        <div class="border border-gray-200 rounded-2xl p-4 text-center hover:shadow-lg transition-all group bg-white">
                            <div class="text-5xl mb-3"><i class="fas fa-cheese text-yellow-600 group-hover:scale-110 transition"></i></div>
                            <h4 class="font-bold text-gray-900 text-lg">Margherita</h4>
                            <p class="text-2xl font-extrabold text-red-600 my-2">$12.99</p>
                            <p class="text-sm text-gray-500"><i class="fas fa-chart-simple mr-1"></i> Sold: 143 times</p>
                            <button class="mt-3 text-red-600 text-sm font-semibold opacity-70 group-hover:opacity-100">Details <i class="fas fa-chevron-right"></i></button>
                        </div>
                        <div class="border border-gray-200 rounded-2xl p-4 text-center hover:shadow-lg transition-all group bg-white">
                            <div class="text-5xl mb-3"><i class="fas fa-bacon text-amber-700 group-hover:scale-110 transition"></i></div>
                            <h4 class="font-bold text-gray-900 text-lg">Meat Feast</h4>
                            <p class="text-2xl font-extrabold text-red-600 my-2">$16.99</p>
                            <p class="text-sm text-gray-500"><i class="fas fa-chart-simple mr-1"></i> Sold: 121 times</p>
                            <button class="mt-3 text-red-600 text-sm font-semibold opacity-70 group-hover:opacity-100">Details <i class="fas fa-chevron-right"></i></button>
                        </div>
                        <div class="border border-gray-200 rounded-2xl p-4 text-center hover:shadow-lg transition-all group bg-white">
                            <div class="text-5xl mb-3"><i class="fas fa-seedling text-green-600 group-hover:scale-110 transition"></i></div>
                            <h4 class="font-bold text-gray-900 text-lg">Veggie Garden</h4>
                            <p class="text-2xl font-extrabold text-red-600 my-2">$13.99</p>
                            <p class="text-sm text-gray-500"><i class="fas fa-chart-simple mr-1"></i> Sold: 98 times</p>
                            <button class="mt-3 text-red-600 text-sm font-semibold opacity-70 group-hover:opacity-100">Details <i class="fas fa-chevron-right"></i></button>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div class="text-center text-xs text-gray-400 mt-6">
                    <i class="far fa-copyright"></i> 2026 Pizzaro Admin — Real-time insights
                </div>
            </main>
        </div>
    </div>

    <script>
        // Mobile Sidebar Toggle
        (function() {
            const sidebar = document.getElementById('sidebar');
            const openBtn = document.getElementById('openSidebarBtn');
            const closeBtn = document.getElementById('closeSidebarBtn');
            const overlay = document.getElementById('mobileOverlay');

            function openSidebar() {
                if (sidebar) {
                    sidebar.classList.remove('-translate-x-full');
                    sidebar.classList.add('translate-x-0');
                    if (overlay) overlay.classList.remove('hidden');
                    document.body.style.overflow = 'hidden'; // prevent scroll when sidebar open on mobile
                }
            }

            function closeSidebar() {
                if (sidebar) {
                    sidebar.classList.add('-translate-x-full');
                    sidebar.classList.remove('translate-x-0');
                    if (overlay) overlay.classList.add('hidden');
                    document.body.style.overflow = '';
                }
            }

            if (openBtn) openBtn.addEventListener('click', openSidebar);
            if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
            if (overlay) overlay.addEventListener('click', closeSidebar);

            window.addEventListener('resize', function() {
                if (window.innerWidth >= 1024) {

                    if (sidebar) {
                        sidebar.classList.remove('-translate-x-full');
                        sidebar.classList.add('translate-x-0');
                    }
                    if (overlay) overlay.classList.add('hidden');
                    document.body.style.overflow = '';
                } else {

                    if (window.innerWidth < 1024) {

                        if (sidebar && !sidebar.classList.contains('-translate-x-full') && overlay && overlay.classList.contains('hidden')) {

                            if (sidebar.classList.contains('translate-x-0') && !sidebar.classList.contains('-translate-x-full')) {

                                closeSidebar();
                            }
                        }
                    }
                }
            });

            if (window.innerWidth < 1024) {
                closeSidebar();
            } else {
                if (sidebar) {
                    sidebar.classList.remove('-translate-x-full');
                    sidebar.classList.add('translate-x-0');
                }
            }
        })();
    </script>
</body>
</html>
