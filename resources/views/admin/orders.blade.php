<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders - Anime Book Shop</title>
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
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                    Dashboard
                </a>
                <a href="/admin/books" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-400 hover:bg-[#252525] hover:text-white mb-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    Books
                </a>
                <a href="/admin/orders" class="flex items-center gap-3 px-4 py-3 rounded-lg bg-[#252525] text-white mb-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    Orders
                </a>
                <a href="/admin/admins" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-400 hover:bg-[#252525] hover:text-white mb-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    Admins
                </a>
            </nav>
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
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    Logout
                </button>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto p-8">
            <h1 class="text-2xl font-semibold mb-6">Order Management</h1>

            <!-- Search & Filter -->
            <div class="mb-6 flex flex-col sm:flex-row gap-4">
                <input type="text" id="searchInput" placeholder="Search by Order ID..." 
                    class="px-4 py-2 bg-[#1a1a1a] border border-[#2a2a2a] rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-purple-500 flex-1">
                
                <select id="statusFilter" onchange="applyFilters()" 
                    class="px-4 py-2 bg-[#1a1a1a] border border-[#2a2a2a] rounded-lg text-white focus:outline-none focus:border-purple-500">
                    <option value="">All Status</option>
                    <option value="pending">Pending</option>
                    <option value="processing">Processing</option>
                    <option value="shipped">Shipped</option>
                    <option value="completed">Completed</option>
                    <option value="cancelled">Cancelled</option>
                </select>
                
                <button onclick="applyFilters()" 
                    class="px-6 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg font-medium transition-colors">
                    Search
                </button>
            </div>

            <!-- Table -->
            <div class="bg-[#1a1a1a] rounded-xl border border-[#2a2a2a] overflow-hidden">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-[#2a2a2a]">
                            <th class="text-left px-6 py-4 text-gray-400 font-medium text-sm">Order ID</th>
                            <th class="text-left px-6 py-4 text-gray-400 font-medium text-sm">Customer</th>
                            <th class="text-left px-6 py-4 text-gray-400 font-medium text-sm">Date</th>
                            <th class="text-left px-6 py-4 text-gray-400 font-medium text-sm">Total</th>
                            <th class="text-left px-6 py-4 text-gray-400 font-medium text-sm">Status</th>
                            <th class="text-left px-6 py-4 text-gray-400 font-medium text-sm">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="ordersTable">
                        <tr><td colspan="6" class="px-6 py-8 text-center text-gray-500">Loading...</td></tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div id="pagination" class="mt-6 flex items-center justify-between">
                <p class="text-gray-400 text-sm" id="paginationInfo">Showing 0 of 0 orders</p>
                <div class="flex gap-2" id="paginationButtons"></div>
            </div>
        </main>
    </div>

    <!-- View Order Modal -->
    <div id="viewModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
        <div class="bg-[#1a1a1a] rounded-xl border border-[#2a2a2a] max-w-2xl w-full max-h-[90vh] overflow-y-auto">
            <div class="p-6 border-b border-[#2a2a2a] flex justify-between items-center">
                <h2 class="text-xl font-semibold" id="viewModalTitle">Order Details</h2>
                <button onclick="closeModal('viewModal')" class="text-gray-400 hover:text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <div class="p-6" id="viewModalContent"></div>
        </div>
    </div>

    <!-- Edit Order Modal -->
    <div id="editModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
        <div class="bg-[#1a1a1a] rounded-xl border border-[#2a2a2a] max-w-2xl w-full max-h-[90vh] overflow-y-auto">
            <div class="p-6 border-b border-[#2a2a2a] flex justify-between items-center">
                <h2 class="text-xl font-semibold">Edit Order</h2>
                <button onclick="closeModal('editModal')" class="text-gray-400 hover:text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <div class="p-6">
                <form id="editForm" onsubmit="saveEdit(event)">
                    <input type="hidden" id="editOrderId">
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-gray-400 text-sm mb-2">Customer ID</label>
                            <input type="text" id="editUserId" 
                                class="w-full px-4 py-2 bg-[#252525] border border-[#2a2a2a] rounded-lg text-white focus:outline-none focus:border-purple-500">
                        </div>
                        
                        <div>
                            <label class="block text-gray-400 text-sm mb-2">Status</label>
                            <select id="editStatus" 
                                class="w-full px-4 py-2 bg-[#252525] border border-[#2a2a2a] rounded-lg text-white focus:outline-none focus:border-purple-500">
                                <option value="pending">Pending</option>
                                <option value="processing">Processing</option>
                                <option value="shipped">Shipped</option>
                                <option value="completed">Completed</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-gray-400 text-sm mb-2">Total Price ($)</label>
                            <input type="number" step="0.01" id="editTotalPrice" 
                                class="w-full px-4 py-2 bg-[#252525] border border-[#2a2a2a] rounded-lg text-white focus:outline-none focus:border-purple-500">
                        </div>
                    </div>
                    
                    <div class="mt-6 flex gap-3">
                        <button type="button" onclick="closeModal('editModal')" 
                            class="flex-1 px-4 py-2 bg-[#252525] text-gray-300 rounded-lg hover:bg-[#333] transition-colors">
                            Cancel
                        </button>
                        <button type="submit" 
                            class="flex-1 px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg font-medium transition-colors">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
        <div class="bg-[#1a1a1a] rounded-xl border border-[#2a2a2a] max-w-md w-full p-6">
            <div class="text-center mb-6">
                <div class="w-12 h-12 bg-red-500/10 text-red-500 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                </div>
                <h3 class="text-xl font-semibold text-white mb-2">Delete Order?</h3>
                <p class="text-gray-400">Are you sure you want to delete this order? This action cannot be undone.</p>
            </div>
            <div class="flex gap-3">
                <button onclick="closeModal('deleteModal')" 
                    class="flex-1 px-4 py-2 bg-[#252525] text-gray-300 rounded-lg hover:bg-[#333] transition-colors">
                    Cancel
                </button>
                <button onclick="confirmDelete()" 
                    class="flex-1 px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg font-medium transition-colors">
                    Delete
                </button>
            </div>
        </div>
    </div>

    <script>
        const token = localStorage.getItem('token');
        if (!token) window.location.href = '/admin/login';

        const user = JSON.parse(localStorage.getItem('user') || '{}');
        document.getElementById('userName').textContent = user.name || 'Admin';
        document.getElementById('userEmail').textContent = user.email || '';
        document.getElementById('userInitial').textContent = (user.name || 'A').charAt(0).toUpperCase();

        function logout() { localStorage.clear(); window.location.href = '/admin/login'; }

        const statusColors = {
            pending: 'bg-yellow-500/10 text-yellow-500 border-yellow-500/30',
            processing: 'bg-blue-500/10 text-blue-500 border-blue-500/30',
            completed: 'bg-green-500/10 text-green-500 border-green-500/30',
            shipped: 'bg-purple-500/10 text-purple-500 border-purple-500/30',
            cancelled: 'bg-red-500/10 text-red-500 border-red-500/30',
        };

        let currentPage = 1;
        let currentStatus = '';
        let currentSearch = '';
        let deleteOrderId = null;

        async function loadOrders(page = 1, status = '', search = '') {
            try {
                currentPage = page;
                currentStatus = status;
                currentSearch = search;

                const params = new URLSearchParams();
                params.append('page', page);
                if (status) params.append('status', status);
                if (search) params.append('search', search);

                const res = await fetch(`/api/orders?${params.toString()}`, { 
                    headers: { 
                        'Authorization': `Bearer ${token}`,
                        'Accept': 'application/json'
                    } 
                });
                
                const data = await res.json();

                if (!data.success) {
                    throw new Error(data.message || 'Failed to load orders');
                }

                const orders = data.data.data || [];
                const pagination = data.data;
                
                renderOrders(orders);
                renderPagination(pagination);
                
            } catch (e) { 
                console.error('Error loading orders:', e);
                document.getElementById('ordersTable').innerHTML = `<tr><td colspan="6" class="px-6 py-8 text-center text-red-500">Error: ${e.message}</td></tr>`;
            }
        }

        function renderOrders(orders) {
            const tbody = document.getElementById('ordersTable');
            
            if (orders.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" class="px-6 py-8 text-center text-gray-500">No orders found</td></tr>';
                return;
            }

            tbody.innerHTML = orders.map(order => {
                const orderId = order.id || order._id;
                const userId = order.user_id || 'Guest';
                const date = order.created_at ? new Date(order.created_at).toLocaleDateString() : 'N/A';
                const price = parseFloat(order.total_price || 0).toFixed(2);
                const status = order.status || 'pending';
                
                return `
                <tr class="border-b border-[#2a2a2a] hover:bg-[#252525]">
                    <td class="px-6 py-4 font-medium">#ORD-${String(orderId).slice(-6)}</td>
                    <td class="px-6 py-4 text-gray-300">${userId}</td>
                    <td class="px-6 py-4 text-gray-300">${date}</td>
                    <td class="px-6 py-4 font-medium">$${price}</td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 rounded-full text-xs border ${statusColors[status] || ''}">${status}</span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex gap-2">
                            <button onclick="viewOrder('${orderId}')" class="p-2 text-gray-400 hover:text-white hover:bg-[#252525] rounded-lg transition-colors" title="View">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            </button>
                            <button onclick="editOrder('${orderId}')" class="p-2 text-blue-400 hover:text-blue-300 hover:bg-blue-400/10 rounded-lg transition-colors" title="Edit">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            </button>
                            <button onclick="deleteOrder('${orderId}')" class="p-2 text-red-400 hover:text-red-300 hover:bg-red-400/10 rounded-lg transition-colors" title="Delete">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </div>
                    </td>
                </tr>
                `;
            }).join('');
        }

        function renderPagination(pagination) {
            const info = document.getElementById('paginationInfo');
            const buttons = document.getElementById('paginationButtons');
            
            const from = pagination.from || 0;
            const to = pagination.to || 0;
            const total = pagination.total || 0;
            
            info.textContent = `Showing ${from} to ${to} of ${total} orders`;

            let html = '';
            
            if (pagination.current_page > 1) {
                html += `<button onclick="loadOrders(${pagination.current_page - 1}, currentStatus, currentSearch)" class="px-4 py-2 bg-[#252525] text-gray-300 rounded-lg hover:bg-[#333] transition-colors">Previous</button>`;
            }
            
            for (let i = 1; i <= pagination.last_page; i++) {
                if (i === pagination.current_page) {
                    html += `<button class="px-4 py-2 bg-purple-600 text-white rounded-lg">${i}</button>`;
                } else {
                    html += `<button onclick="loadOrders(${i}, currentStatus, currentSearch)" class="px-4 py-2 bg-[#252525] text-gray-300 rounded-lg hover:bg-[#333] transition-colors">${i}</button>`;
                }
            }
            
            if (pagination.current_page < pagination.last_page) {
                html += `<button onclick="loadOrders(${pagination.current_page + 1}, currentStatus, currentSearch)" class="px-4 py-2 bg-[#252525] text-gray-300 rounded-lg hover:bg-[#333] transition-colors">Next</button>`;
            }
            
            buttons.innerHTML = html;
        }

        function applyFilters() {
            const status = document.getElementById('statusFilter').value;
            const search = document.getElementById('searchInput').value;
            loadOrders(1, status, search);
        }

        function closeModal(modalId) {
            document.getElementById(modalId).classList.add('hidden');
        }

        async function viewOrder(id) {
            try {
                const res = await fetch(`/api/orders/${id}`, {
                    headers: { 'Authorization': `Bearer ${token}` }
                });
                
                const data = await res.json();
                if (!data.success) throw new Error(data.message);
                
                const order = data.data;
                const items = order.items || [];
                
                document.getElementById('viewModalTitle').textContent = `Order #ORD-${String(order.id || order._id).slice(-6)}`;
                
                let itemsHtml = items.length ? items.map(item => `
                    <div class="flex justify-between py-2 border-b border-[#2a2a2a]">
                        <div>
                            <p class="text-white font-medium">${item.book?.title || 'Unknown Book'}</p>
                            <p class="text-gray-400 text-sm">Qty: ${item.quantity}</p>
                        </div>
                        <p class="text-white">$${parseFloat(item.book?.price || 0).toFixed(2)}</p>
                    </div>
                `).join('') : '<p class="text-gray-500 italic">No items</p>';
                
                document.getElementById('viewModalContent').innerHTML = `
                    <div class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div><p class="text-gray-400 text-sm">Customer</p><p class="text-white font-medium">${order.user_id || 'Guest'}</p></div>
                            <div><p class="text-gray-400 text-sm">Status</p><span class="px-3 py-1 rounded-full text-xs border ${statusColors[order.status] || ''}">${order.status}</span></div>
                            <div><p class="text-gray-400 text-sm">Date</p><p class="text-white">${new Date(order.created_at).toLocaleString()}</p></div>
                            <div><p class="text-gray-400 text-sm">Total</p><p class="text-white font-bold text-lg">$${parseFloat(order.total_price || 0).toFixed(2)}</p></div>
                        </div>
                        <div class="border-t border-[#2a2a2a] pt-4">
                            <h3 class="font-semibold mb-3">Items</h3>
                            ${itemsHtml}
                        </div>
                    </div>
                `;
                
                document.getElementById('viewModal').classList.remove('hidden');
            } catch (e) {
                alert('Failed to load order: ' + e.message);
            }
        }

        async function editOrder(id) {
            try {
                const res = await fetch(`/api/orders/${id}`, {
                    headers: { 'Authorization': `Bearer ${token}` }
                });
                
                const data = await res.json();
                if (!data.success) throw new Error(data.message);
                
                const order = data.data;
                
                document.getElementById('editOrderId').value = order.id || order._id;
                document.getElementById('editUserId').value = order.user_id || '';
                document.getElementById('editStatus').value = order.status || 'pending';
                document.getElementById('editTotalPrice').value = order.total_price || 0;
                
                document.getElementById('editModal').classList.remove('hidden');
            } catch (e) {
                alert('Failed to load order: ' + e.message);
            }
        }

        async function saveEdit(e) {
            e.preventDefault();
            const id = document.getElementById('editOrderId').value;
            
            const body = {
                user_id: document.getElementById('editUserId').value,
                status: document.getElementById('editStatus').value,
                total_price: parseFloat(document.getElementById('editTotalPrice').value)
            };
            
            try {
                const res = await fetch(`/api/orders/${id}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'Authorization': `Bearer ${token}`
                    },
                    body: JSON.stringify(body)
                });
                
                const data = await res.json();
                if (!data.success) throw new Error(data.message);
                
                closeModal('editModal');
                loadOrders(currentPage, currentStatus, currentSearch);
                alert('Order updated successfully');
            } catch (e) {
                alert('Failed to update: ' + e.message);
            }
        }

        function deleteOrder(id) {
            deleteOrderId = id;
            document.getElementById('deleteModal').classList.remove('hidden');
        }

        async function confirmDelete() {
            if (!deleteOrderId) return;
            
            try {
                const res = await fetch(`/api/orders/${deleteOrderId}`, {
                    method: 'DELETE',
                    headers: { 'Authorization': `Bearer ${token}` }
                });
                
                const data = await res.json();
                if (!data.success) throw new Error(data.message);
                
                closeModal('deleteModal');
                loadOrders(currentPage, currentStatus, currentSearch);
                alert('Order deleted successfully');
            } catch (e) {
                alert('Failed to delete: ' + e.message);
            }
            
            deleteOrderId = null;
        }

        document.getElementById('searchInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') applyFilters();
        });

        ['viewModal', 'editModal', 'deleteModal'].forEach(id => {
            document.getElementById(id).addEventListener('click', function(e) {
                if (e.target === this) closeModal(id);
            });
        });

        loadOrders();
    </script>
</body>
</html>