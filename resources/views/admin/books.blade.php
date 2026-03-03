<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Books - Anime Book Shop</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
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
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                    </svg>
                    Dashboard
                </a>
                <a href="/admin/books" class="flex items-center gap-3 px-4 py-3 rounded-lg bg-[#252525] text-white mb-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                    Books
                </a>
                <a href="/admin/orders" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-400 hover:bg-[#252525] hover:text-white mb-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    Orders
                </a>
                <a href="/admin/admins" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-400 hover:bg-[#252525] hover:text-white mb-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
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
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    Logout
                </button>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto">
            <div class="p-8">
                <!-- Header -->
                <div class="flex justify-between items-center mb-6">
                    <h1 class="text-2xl font-semibold">Book Management</h1>
                    <button onclick="openModal()" class="flex items-center gap-2 bg-white text-black px-4 py-2 rounded-lg font-medium hover:bg-gray-200 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Add New Book
                    </button>
                </div>

                <!-- Search -->
                <div class="mb-6">
                    <div class="relative">
                        <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input type="text" id="searchInput" onkeyup="searchBooks()" placeholder="Search books by name or author..." 
                            class="w-full bg-[#1a1a1a] border border-[#2a2a2a] rounded-lg pl-12 pr-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-[#3a3a3a]">
                    </div>
                </div>

                <!-- Table -->
                <div class="bg-[#1a1a1a] rounded-lg border border-[#2a2a2a] overflow-hidden">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-[#2a2a2a]">
                                <th class="text-left px-6 py-4 text-gray-400 font-medium text-sm">Book</th>
                                <th class="text-left px-6 py-4 text-gray-400 font-medium text-sm">Author</th>
                                <th class="text-left px-6 py-4 text-gray-400 font-medium text-sm">Category</th>
                                <th class="text-left px-6 py-4 text-gray-400 font-medium text-sm">Price</th>
                                <th class="text-left px-6 py-4 text-gray-400 font-medium text-sm">Stock</th>
                                <th class="text-left px-6 py-4 text-gray-400 font-medium text-sm">Flags</th>
                                <th class="text-left px-6 py-4 text-gray-400 font-medium text-sm">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="booksTable">
                            <tr><td colspan="7" class="px-6 py-8 text-center text-gray-500">Loading...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <!-- Add/Edit Modal -->
    <div id="modal" class="fixed inset-0 bg-black/70 flex items-center justify-center z-50 hidden overflow-y-auto py-8">
        <div class="bg-[#1a1a1a] rounded-xl p-6 w-full max-w-2xl border border-[#2a2a2a] mx-4 my-auto">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-semibold" id="modalTitle">Add New Book</h2>
                <button onclick="closeModal()" class="text-gray-400 hover:text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <form id="bookForm">
                <input type="hidden" id="bookId">
                <input type="hidden" id="anime_id">
                
                <!-- CORE ANIME SELECTION - THIS IS THE IMPORTANT PART -->
                <div id="coreSelection" class="mb-6 p-4 bg-[#252525] rounded-lg border border-[#3a3a3a]">
                    <label class="block text-white text-sm mb-2 font-medium">Select Core Anime *</label>
                    <select id="coreAnimeSelect" onchange="fillFromCore(this.value)" class="w-full bg-[#1a1a1a] border border-[#2a2a2a] rounded-lg px-4 py-3 text-white focus:outline-none focus:border-[#3a3a3a]" required>
                        <option value="">-- Select an anime from core system --</option>
                    </select>
                    <p class="text-xs text-gray-500 mt-2">You must select an anime from the core system</p>
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <!-- Book Name -->
                    <div>
                        <label class="block text-gray-400 text-sm mb-2">Book Name *</label>
                        <input type="text" id="title" required placeholder="Enter book name" 
                            class="w-full bg-[#252525] border border-[#2a2a2a] rounded-lg px-4 py-3 text-white placeholder-gray-600 focus:outline-none focus:border-[#3a3a3a]">
                    </div>
                    
                    <!-- Author -->
                    <div>
                        <label class="block text-gray-400 text-sm mb-2">Author Name *</label>
                        <input type="text" id="author_name" required placeholder="Enter author name" 
                            class="w-full bg-[#252525] border border-[#2a2a2a] rounded-lg px-4 py-3 text-white placeholder-gray-600 focus:outline-none focus:border-[#3a3a3a]">
                    </div>
                    
                    <!-- Volume -->
                    <div>
                        <label class="block text-gray-400 text-sm mb-2">Volume</label>
                        <input type="number" id="volume" min="1" placeholder="e.g. 1, 2, 3" 
                            class="w-full bg-[#252525] border border-[#2a2a2a] rounded-lg px-4 py-3 text-white placeholder-gray-600 focus:outline-none focus:border-[#3a3a3a]">
                    </div>
                    
                    <!-- Category -->
                    <div>
                        <label class="block text-gray-400 text-sm mb-2">Category</label>
                        <input type="text" id="category" placeholder="e.g. Action, Fantasy" 
                            class="w-full bg-[#252525] border border-[#2a2a2a] rounded-lg px-4 py-3 text-white placeholder-gray-600 focus:outline-none focus:border-[#3a3a3a]">
                    </div>
                    
                    <!-- Price -->
                    <div>
                        <label class="block text-gray-400 text-sm mb-2">Price ($) *</label>
                        <input type="number" step="0.01" id="price" required placeholder="0.00" 
                            class="w-full bg-[#252525] border border-[#2a2a2a] rounded-lg px-4 py-3 text-white placeholder-gray-600 focus:outline-none focus:border-[#3a3a3a]">
                    </div>
                    
                    <!-- Stock -->
                    <div>
                        <label class="block text-gray-400 text-sm mb-2">Stock *</label>
                        <input type="number" id="stock" required placeholder="0" 
                            class="w-full bg-[#252525] border border-[#2a2a2a] rounded-lg px-4 py-3 text-white placeholder-gray-600 focus:outline-none focus:border-[#3a3a3a]">
                    </div>
                    
                    <!-- Image URL -->
                    <div class="col-span-2">
                        <label class="block text-gray-400 text-sm mb-2">Image URL</label>
                        <input type="url" id="cover_image" placeholder="https://..." 
                            class="w-full bg-[#252525] border border-[#2a2a2a] rounded-lg px-4 py-3 text-white placeholder-gray-600 focus:outline-none focus:border-[#3a3a3a]">
                    </div>
                    
                    <!-- Description -->
                    <div class="col-span-2">
                        <label class="block text-gray-400 text-sm mb-2">Description</label>
                        <textarea id="description" rows="3" placeholder="Enter book description" 
                            class="w-full bg-[#252525] border border-[#2a2a2a] rounded-lg px-4 py-3 text-white placeholder-gray-600 focus:outline-none focus:border-[#3a3a3a] resize-none"></textarea>
                    </div>
                    
                   <!-- Feature Flags -->
                    <div class="col-span-2">
                        <label class="block text-gray-400 text-sm mb-3">Feature Flags</label>
                        <div class="grid grid-cols-2 gap-3">
                            <label class="flex items-center gap-2 cursor-pointer bg-[#252525] px-4 py-2 rounded-lg border border-[#2a2a2a] hover:border-[#3a3a3a]">
                                <input type="checkbox" id="is_winner" class="w-5 h-5 rounded bg-[#252525] border-[#3a3a3a] text-amber-500 focus:ring-amber-500">
                                <span class="text-gray-300 text-sm">🏆 Winner</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer bg-[#252525] px-4 py-2 rounded-lg border border-[#2a2a2a] hover:border-[#3a3a3a]">
                                <input type="checkbox" id="is_bestseller" class="w-5 h-5 rounded bg-[#252525] border-[#3a3a3a] text-orange-500 focus:ring-orange-500">
                                <span class="text-gray-300 text-sm">🔥 Bestseller</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer bg-[#252525] px-4 py-2 rounded-lg border border-[#2a2a2a] hover:border-[#3a3a3a]">
                                <input type="checkbox" id="in_newyear_promo" class="w-5 h-5 rounded bg-[#252525] border-[#3a3a3a] text-red-500 focus:ring-red-500">
                                <span class="text-gray-300 text-sm">🎉 New Year Sale</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer bg-[#252525] px-4 py-2 rounded-lg border border-[#2a2a2a] hover:border-[#3a3a3a]">
                                <input type="checkbox" id="is_gift_pick" class="w-5 h-5 rounded bg-[#252525] border-[#3a3a3a] text-pink-500 focus:ring-pink-500">
                                <span class="text-gray-300 text-sm">🎁 Gift Pick</span>
                            </label>
                        </div>
                    </div>

                </div>
                
                <div class="flex gap-3 mt-6">
                    <button type="submit" id="submitBtn" class="bg-white text-black px-6 py-2.5 rounded-lg font-medium hover:bg-gray-200 transition">
                        Add Book
                    </button>
                    <button type="button" onclick="closeModal()" class="bg-[#252525] text-white px-6 py-2.5 rounded-lg font-medium hover:bg-[#2a2a2a] transition">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
        const token = localStorage.getItem('token');
        
        if (!token) {
            window.location.href = '/admin/login';
        }

        const user = JSON.parse(localStorage.getItem('user') || '{}');
        document.getElementById('userName').textContent = user.name || 'Admin';
        document.getElementById('userEmail').textContent = user.email || 'admin@animeshop.com';
        document.getElementById('userInitial').textContent = (user.name || 'A').charAt(0).toUpperCase();

        function logout() {
            localStorage.clear();
            window.location.href = '/admin/login';
        }

        let allBooks = [];
        let coreAnimeData = [];

        function getHeaders(includeContentType = true) {
            const headers = {
                'Authorization': `Bearer ${token}`,
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            };
            if (includeContentType) {
                headers['Content-Type'] = 'application/json';
            }
            return headers;
        }

        async function openModal(id = null) {
            document.getElementById('modal').classList.remove('hidden');
            
            if (id) {
                // EDIT MODE
                const book = allBooks.find(b => (b._id || b.id) == id);
                document.getElementById('modalTitle').textContent = 'Edit Book';
                document.getElementById('submitBtn').textContent = 'Update Book';
                
                // Hide core selection in edit mode
                document.getElementById('coreSelection').style.display = 'none';
                
                if (book) {
                    document.getElementById('bookId').value = book._id || book.id;
                    document.getElementById('anime_id').value = book.anime_id || '';
                    document.getElementById('title').value = book.title || '';
                    document.getElementById('author_name').value = book.author_name || '';
                    document.getElementById('volume').value = book.volume || '';
                    document.getElementById('price').value = book.price || '';
                    document.getElementById('stock').value = book.stock || '';
                    document.getElementById('category').value = book.category || '';
                    document.getElementById('cover_image').value = book.cover_image || '';
                    document.getElementById('description').value = book.description || '';
                    
                    document.getElementById('is_winner').checked = book.is_winner || false;
                    document.getElementById('is_bestseller').checked = book.is_bestseller || false;
                    document.getElementById('in_newyear_promo').checked = book.in_newyear_promo || false;
                    document.getElementById('is_gift_pick').checked = book.is_gift_pick || false;
                }
            } else {
                // ADD MODE
                document.getElementById('modalTitle').textContent = 'Add New Book';
                document.getElementById('submitBtn').textContent = 'Add Book';
                document.getElementById('bookForm').reset();
                document.getElementById('bookId').value = '';
                document.getElementById('anime_id').value = '';
                
                // Show core selection
                document.getElementById('coreSelection').style.display = 'block';
                
                // Load core anime
                await loadCoreAnime();
            }
        }

        async function loadCoreAnime() {
            try {
                const res = await fetch('/api/books/core-anime', {
                    headers: getHeaders(false)
                });
                const result = await res.json();
                coreAnimeData = result.data || [];
                
                const select = document.getElementById('coreAnimeSelect');
                select.innerHTML = '<option value="">-- Select an anime from core system --</option>' +
                    coreAnimeData.map((anime, idx) => 
                        `<option value="${idx}">${anime.title || 'Untitled'}</option>`
                    ).join('');
            } catch (e) {
                console.error('Failed to load core anime:', e);
                alert('Failed to load core anime list');
            }
        }

        function fillFromCore(index) {
            if (index === "") return;
            
            const anime = coreAnimeData[parseInt(index)];
            if (!anime) return;
            
            // Set the anime_id (REQUIRED!)
            document.getElementById('anime_id').value = anime.id || anime._id || '';
            
            // Fill other fields
            document.getElementById('title').value = anime.title || '';
            document.getElementById('description').value = anime.description || '';
            document.getElementById('cover_image').value = anime.image_url || '';
            document.getElementById('category').value = anime.genres || '';
        }

        function closeModal() {
            document.getElementById('modal').classList.add('hidden');
        }

        function searchBooks() {
            const query = document.getElementById('searchInput').value.toLowerCase();
            const filtered = allBooks.filter(book => 
                (book.title || '').toLowerCase().includes(query) || 
                (book.author_name || '').toLowerCase().includes(query)
            );
            renderBooks(filtered);
        }

        function renderBooks(books) {
            const tbody = document.getElementById('booksTable');
            
            if (!books.length) {
                tbody.innerHTML = '<tr><td colspan="7" class="px-6 py-8 text-center text-gray-500">No books found</td></tr>';
                return;
            }

            tbody.innerHTML = books.map(book => {
                const bookId = book._id || book.id;
                const isNewArrival = book.is_new_arrival || false;
                const isBestseller = book.is_bestseller || false;
                const isWinner = book.is_winner || false;
                const inNewYearPromo = book.in_newyear_promo || false;
                const isGiftPick = book.is_gift_pick || false; 
                
                return `
                    <tr class="border-b border-[#2a2a2a] hover:bg-[#252525]">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-4">
                                <img src="${book.cover_image || 'https://via.placeholder.com/48x64/1a1a1a/666?text=Book'}" 
                                     class="w-12 h-16 object-cover rounded bg-[#252525]" 
                                     onerror="this.src='https://via.placeholder.com/48x64/1a1a1a/666?text=Book'">
                                <div>
                                    <p class="font-medium">${book.title || 'Untitled'}${book.volume ? ' Vol. ' + book.volume : ''}</p>
                                    <p class="text-sm text-gray-500 truncate max-w-[200px]">${book.description || 'No description'}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-gray-300">${book.author_name || '-'}</td>
                        <td class="px-6 py-4">
                            <span class="bg-[#252525] px-3 py-1 rounded-full text-sm text-gray-300">${book.category || '-'}</span>
                        </td>
                        <td class="px-6 py-4">$${parseFloat(book.price || 0).toFixed(2)}</td>
                        <td class="px-6 py-4">${book.stock || 0}</td>
                        <td class="px-6 py-4">
                            <div class="flex gap-1 flex-wrap">
                                ${isWinner ? '<span title="Winner">🏆</span>' : ''}
                                ${isBestseller ? '<span title="Bestseller">🔥</span>' : ''}
                                ${inNewYearPromo ? '<span title="New Year Sale">🎉</span>' : ''}
                                ${isNewArrival ? '<span title="New Arrival">🆕</span>' : ''}
                                ${isGiftPick ? '<span title="Gift Pick">🎁</span>' : ''}
                                ${!isWinner && !isBestseller && !inNewYearPromo && !isNewArrival && !isGiftPick ? '<span class="text-gray-500">-</span>' : ''}
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <button onclick="openModal('${bookId}')" class="p-2 text-gray-400 hover:text-white hover:bg-[#252525] rounded-lg transition" title="Edit">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </button>
                                <button onclick="deleteBook('${bookId}')" class="p-2 text-gray-400 hover:text-red-500 hover:bg-[#252525] rounded-lg transition" title="Delete">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
            }).join('');
        }

        async function loadBooks() {
            try {
                const res = await fetch('/api/books', {
                    headers: getHeaders(false)
                });
                
                const contentType = res.headers.get('content-type');
                if (!contentType || !contentType.includes('application/json')) {
                    const text = await res.text();
                    console.error('Non-JSON response:', text.substring(0, 200));
                    throw new Error('Session expired or server error');
                }
                
                const result = await res.json();
                const data = result.data ?? result;
                allBooks = Array.isArray(data) ? data : (data.data ?? []);
                renderBooks(allBooks);
            } catch (e) {
                console.error(e);
                document.getElementById('booksTable').innerHTML = 
                    '<tr><td colspan="7" class="px-6 py-8 text-center text-red-500">Failed to load books</td></tr>';
            }
        }

        document.getElementById('bookForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const submitBtn = document.getElementById('submitBtn');
            const originalText = submitBtn.textContent;
            submitBtn.textContent = 'Saving...';
            submitBtn.disabled = true;
            
            const id = document.getElementById('bookId').value;
            
            // Check if anime_id is set (required for new books)
            const animeId = document.getElementById('anime_id').value;
            if (!id && !animeId) {
                alert('ERROR: Please select an anime from the dropdown first!');
                submitBtn.textContent = originalText;
                submitBtn.disabled = false;
                return;
            }
            
            const payload = {
                title: document.getElementById('title').value,
                author_name: document.getElementById('author_name').value,
                volume: parseInt(document.getElementById('volume').value) || null,
                price: parseFloat(document.getElementById('price').value),
                stock: parseInt(document.getElementById('stock').value),
                category: document.getElementById('category').value || null,
                cover_image: document.getElementById('cover_image').value || null,
                description: document.getElementById('description').value || null,
                is_winner: document.getElementById('is_winner').checked,
                is_bestseller: document.getElementById('is_bestseller').checked,
                in_newyear_promo: document.getElementById('in_newyear_promo').checked,
                is_gift_pick: document.getElementById('is_gift_pick').checked,
            };

            // Only add anime_id for new books
            if (!id && animeId) {
                payload.anime_id = parseInt(animeId);
            }

            const url = id ? `/api/books/${id}` : '/api/books';
            const method = id ? 'PUT' : 'POST';

            try {
                const res = await fetch(url, {
                    method,
                    headers: getHeaders(),
                    body: JSON.stringify(payload),
                });

                const result = await res.json();
                
                if (!res.ok) {
                    const errorMsg = result.errors?.anime_id?.[0] || result.message || 'Validation failed';
                    alert('Failed to save book: ' + errorMsg);
                    submitBtn.textContent = originalText;
                    submitBtn.disabled = false;
                    return;
                }

                closeModal();
                await loadBooks();
            } catch (e) {
                console.error(e);
                alert('Network error');
            } finally {
                submitBtn.textContent = originalText;
                submitBtn.disabled = false;
            }
        });

        async function deleteBook(id) {
            if (!confirm('Are you sure you want to delete this book?')) return;

            try {
                const res = await fetch(`/api/books/${id}`, {
                    method: 'DELETE',
                    headers: getHeaders(false),
                });

                if (!res.ok) {
                    const result = await res.json();
                    throw new Error(result.message || 'Failed to delete');
                }

                await loadBooks();
            } catch (e) {
                alert('Delete failed: ' + e.message);
            }
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeModal();
        });

        loadBooks();
    </script>
</body>
</html>