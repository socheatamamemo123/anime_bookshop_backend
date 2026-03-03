<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admins - Anime Book Shop</title>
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
                <a href="/admin/dashboard" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-400 hover:bg-[#252525] hover:text-white mb-1">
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
                <a href="/admin/admins" class="flex items-center gap-3 px-4 py-3 rounded-lg bg-[#252525] text-white mb-1">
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
            <h1 class="text-2xl font-semibold mb-6">Admin Management</h1>

            <!-- Current Admin Card -->
            <div class="bg-[#1a1a1a] rounded-xl border border-[#2a2a2a] p-6 mb-6">
                <h2 class="text-lg font-medium mb-4">Current Admin</h2>
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-purple-600 rounded-xl flex items-center justify-center">
                        <span class="text-2xl font-bold" id="adminInitial">A</span>
                    </div>
                    <div>
                        <h3 class="text-xl font-semibold" id="adminName">Admin </h3>
                        <p class="text-gray-500" id="adminEmailDisplay">admin@animeshop.com</p>
                        <div class="flex items-center gap-2 mt-2">
                            <span class="text-xs px-3 py-1 rounded-full bg-green-500/10 text-green-500">Active</span>
                            <span class="text-xs px-3 py-1 rounded-full bg-purple-500/10 text-purple-500" id="adminRole">Super Admin</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Info Card -->
            <!-- <div class="bg-[#1a1a1a] rounded-xl border border-[#2a2a2a] p-6">
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 bg-blue-500/10 rounded-lg flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-medium mb-1">Admin Management</h3>
                        <p class="text-gray-500 text-sm">Admin accounts are managed through the Core System. Contact the system administrator to add, modify, or remove admin accounts.</p>
                    </div>
                </div>
            </div>
        </main>
    </div> -->

    <script>
        const token = localStorage.getItem('token');
        if (!token) window.location.href = '/admin/login';

        const user = JSON.parse(localStorage.getItem('user') || '{}');
        
        // Sidebar user info
        document.getElementById('userName').textContent = user.name || 'Admin';
        document.getElementById('userEmail').textContent = user.email || 'admin@animeshop.com';
        document.getElementById('userInitial').textContent = (user.name || 'A').charAt(0).toUpperCase();
        
        // Main content user info
        document.getElementById('adminName').textContent = user.name || 'Admin User';
        document.getElementById('adminEmailDisplay').textContent = user.email || 'admin@animeshop.com';
        document.getElementById('adminInitial').textContent = (user.name || 'A').charAt(0).toUpperCase();
        document.getElementById('adminRole').textContent = user.role === 'super_admin' ? 'Super Admin' : 'Admin';

        function logout() {
            localStorage.clear();
            window.location.href = '/admin/login';
        }
    </script>
</body>
</html>
