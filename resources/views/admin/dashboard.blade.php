<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Anime Book Shop</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-[#0f0f0f] text-white">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-[#1a1a1a] border-r border-[#2a2a2a] flex flex-col">
            <div class="p-6">
                <h1 class="text-lg font-semibold">Anime Book Shop</h1>
                <p class="text-gray-500 text-sm">Admin</p>
            </div>

            <nav class="flex-1 px-4">
                <a href="/admin/dashboard" class="flex items-center gap-3 px-4 py-3 rounded-lg bg-[#252525] text-white mb-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                    </svg>
                    Dashboard
                </a>
                <a href="/admin/books" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-400 hover:bg-[#252525] hover:text-white mb-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                    Books
                </a>
                <a href="/admin/orders" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-400 hover:bg-[#252525] hover:text-white mb-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    Orders
                </a>
                <a href="/admin/admins" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-400 hover:bg-[#252525] hover:text-white mb-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    Admins
                </a>
            </nav>

            <!-- User Info -->
            <div class="p-4 border-t border-[#2a2a2a]">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-purple-600 rounded-lg flex items-center justify-center">
                        <span class="text-sm font-medium" id="userInitial">A</span>
                    </div>
                    <div>
                        <p class="text-sm font-medium" id="userName">Admin</p>
                        <p class="text-xs text-gray-500" id="userEmail">admin@animeshop.com</p>
                    </div>
                </div>
                <button onclick="logout()" class="flex items-center gap-2 mt-4 text-gray-400 hover:text-white text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                    Logout
                </button>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto p-8">
            <h1 class="text-2xl font-semibold mb-8">Dashboard Overview</h1>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-[#1a1a1a] rounded-xl p-6 border border-[#2a2a2a]">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Total Books</p>
                            <p class="text-3xl font-bold mt-1" id="totalBooks">0</p>
                        </div>
                        <div class="w-12 h-12 bg-blue-500/10 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                        </div>
                    </div>
                </div>
                <div class="bg-[#1a1a1a] rounded-xl p-6 border border-[#2a2a2a]">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Total Orders</p>
                            <p class="text-3xl font-bold mt-1" id="totalOrders">0</p>
                        </div>
                        <div class="w-12 h-12 bg-green-500/10 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                        </div>
                    </div>
                </div>
                <div class="bg-[#1a1a1a] rounded-xl p-6 border border-[#2a2a2a]">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Revenue</p>
                            <p class="text-3xl font-bold mt-1" id="revenue">$0</p>
                        </div>
                        <div class="w-12 h-12 bg-purple-500/10 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                </div>
                <div class="bg-[#1a1a1a] rounded-xl p-6 border border-[#2a2a2a]">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Growth</p>
                            <p class="text-3xl font-bold mt-1 text-green-500" id="growth">0%</p>
                        </div>
                        <div class="w-12 h-12 bg-green-500/10 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Orders & Low Stock -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-[#1a1a1a] rounded-xl border border-[#2a2a2a] p-6">
                    <h2 class="text-lg font-semibold mb-4">Recent Orders</h2>
                    <div id="recentOrders" class="space-y-4">
                        <p class="text-gray-500">Loading...</p>
                    </div>
                </div>
                <div class="bg-[#1a1a1a] rounded-xl border border-[#2a2a2a] p-6">
                    <h2 class="text-lg font-semibold mb-4">Low Stock Alert</h2>
                    <div id="lowStock" class="space-y-4">
                        <p class="text-gray-500">Loading...</p>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        const token = localStorage.getItem('token');
        if (!token) window.location.href = '/admin/login';

        const user = JSON.parse(localStorage.getItem('user') || '{}');
        document.getElementById('userName').textContent = user.name || 'Admin';
        document.getElementById('userEmail').textContent = user.email || '';
        document.getElementById('userInitial').textContent = (user.name || 'A').charAt(0).toUpperCase();

        function logout() {
            localStorage.clear();
            window.location.href = '/admin/login';
        }

        async function loadDashboard() {
            try {
                const res = await fetch('/api/dashboard', { headers: { 'Authorization': `Bearer ${token}` }});
                if (res.status === 401) { logout(); return; }
                const { data } = await res.json();
                
                document.getElementById('totalBooks').textContent = data.total_books || 0;
                document.getElementById('totalOrders').textContent = data.total_orders || 0;
                document.getElementById('revenue').textContent = `$${(data.revenue || 0).toLocaleString()}`;
                document.getElementById('growth').textContent = `${data.growth || 0}%`;

                // Recent orders
                if (data.recent_orders?.length) {
                    document.getElementById('recentOrders').innerHTML = data.recent_orders.map(o => `
                        <div class="flex items-center justify-between py-3 border-b border-[#2a2a2a] last:border-0">
                            <div>
                                <p class="font-medium">#ORD-${String(o._id).slice(-5)}</p>
                                <p class="text-sm text-gray-500">${o.items?.[0]?.book?.title || 'N/A'}</p>
                            </div>
                            <span class="text-sm px-3 py-1 rounded-full bg-yellow-500/10 text-yellow-500">${o.status}</span>
                        </div>
                    `).join('');
                } else {
                    document.getElementById('recentOrders').innerHTML = '<p class="text-gray-500">No recent orders</p>';
                }

                // Low stock
                if (data.low_stock_books?.length) {
                    document.getElementById('lowStock').innerHTML = data.low_stock_books.map(b => `
                        <div class="flex items-center justify-between py-3 border-b border-[#2a2a2a] last:border-0">
                            <p class="font-medium">${b.title}</p>
                            <span class="text-sm px-3 py-1 rounded-full ${b.stock < 10 ? 'bg-red-500/10 text-red-500' : 'bg-yellow-500/10 text-yellow-500'}">${b.stock} left</span>
                        </div>
                    `).join('');
                } else {
                    document.getElementById('lowStock').innerHTML = '<p class="text-gray-500">All books in stock</p>';
                }
            } catch (e) { console.error(e); }
        }
        loadDashboard();
    </script>
</body>
</html>
