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
        body {
            font-family: 'Inter', sans-serif;
        }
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
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                    </svg>
                    Dashboard
                </a>
                <a href="/admin/books" class="flex items-center gap-3 px-4 py-3 rounded-lg bg-[#252525] text-white mb-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                    Books
                </a>
                <a href="/admin/orders" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-400 hover:bg-[#252525] hover:text-white mb-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    Orders
                </a>
                <a href="/admin/admins" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-400 hover:bg-[#252525] hover:text-white mb-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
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
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    Logout
                </button>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto">
            <div class="p-8">
                <div class="flex justify-between items-center mb-6">
                    <h1 class="text-2xl font-semibold">Book Management</h1>
                    <button onclick="openModal()" class="flex items-center gap-2 bg-white text-black px-4 py-2 rounded-lg font-medium hover:bg-gray-200 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Add New Book
                    </button>
                </div>

                <div class="mb-6">
                    <div class="relative">
                        <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <input type="text" id="searchInput" onkeyup="searchBooks()" placeholder="Search books by name or author..."
                            class="w-full bg-[#1a1a1a] border border-[#2a2a2a] rounded-lg pl-12 pr-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-[#3a3a3a]">
                    </div>
                </div>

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
                            <tr>
                                <td colspan="7" class="px-6 py-8 text-center text-gray-500">Loading...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <!-- Modal -->
    <div id="modal" class="fixed inset-0 bg-black/70 flex items-center justify-center z-50 hidden overflow-y-auto py-8">
        <div class="bg-[#1a1a1a] rounded-xl p-6 w-full max-w-2xl border border-[#2a2a2a] mx-4 my-auto">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-semibold" id="modalTitle">Add New Book</h2>
                <button onclick="closeModal()" class="text-gray-400 hover:text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form id="bookForm">
                <input type="hidden" id="bookId">
                <input type="hidden" id="anime_id">
                <input type="hidden" id="is_manual" value="0">

                {{-- ── Mode Toggle (add mode only) ── --}}
                <div id="modeToggle" class="flex gap-1 mb-4 p-1 bg-[#0f0f0f] rounded-lg">
                    <button type="button" id="btnCore" onclick="setMode('core')"
                        class="flex-1 py-2 rounded-md text-sm font-semibold transition-all bg-white text-black">
                        🔗 From Core Anime
                    </button>
                    <button type="button" id="btnManual" onclick="setMode('manual')"
                        class="flex-1 py-2 rounded-md text-sm font-semibold transition-all text-gray-400 hover:text-white">
                        ✏️ Manual Entry
                    </button>
                </div>

                {{-- ── Core mode: anime dropdown ── --}}
                <div id="coreSection" class="mb-4 p-4 bg-[#252525] rounded-lg border border-[#3a3a3a]">
                    <label class="block text-sm font-medium mb-2">Select Core Anime *</label>
                    <select id="coreAnimeSelect" onchange="fillFromCore(this.value)"
                        class="w-full bg-[#1a1a1a] border border-[#2a2a2a] rounded-lg px-4 py-3 text-white focus:outline-none">
                        <option value="">-- Select an anime from core system --</option>
                    </select>
                    <p class="text-xs text-gray-500 mt-2">Title, cover and description will be filled automatically.</p>
                </div>

                {{-- ── Manual mode: title + description ── --}}
                <div id="manualSection" class="hidden mb-4 space-y-3">
                    <div>
                        <label class="block text-gray-400 text-sm mb-2">Book Title *</label>
                        <input type="text" id="manual_title" placeholder="e.g. Attack on Titan"
                            class="w-full bg-[#252525] border border-[#2a2a2a] rounded-lg px-4 py-3 text-white placeholder-gray-600 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-gray-400 text-sm mb-2">Description</label>
                        <textarea id="manual_description" rows="3" placeholder="Enter book description..."
                            class="w-full bg-[#252525] border border-[#2a2a2a] rounded-lg px-4 py-3 text-white placeholder-gray-600 focus:outline-none resize-none"></textarea>
                    </div>
                </div>

                {{-- ── Cover Image (shown for manual add + edit) ── --}}
                <div id="coverSection" class="hidden mb-4">
                    <label class="block text-gray-400 text-sm mb-2">Cover Image</label>
                    <label for="cover_file"
                        class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed border-[#3a3a3a] rounded-lg cursor-pointer bg-[#252525] hover:border-white/40 hover:bg-[#2a2a2a] transition-all group">
                        <div id="uploadPlaceholder" class="flex flex-col items-center gap-2">
                            <svg class="w-8 h-8 text-gray-500 group-hover:text-gray-300 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                            </svg>
                            <span class="text-sm text-gray-500 group-hover:text-gray-300 transition-colors">Click to upload cover</span>
                            <span class="text-xs text-gray-600">PNG, JPG, WEBP up to 2MB</span>
                        </div>
                        <div id="coverPreview" class="hidden flex-col items-center gap-2">
                            <img id="coverPreviewImg" src="" class="h-20 w-14 object-cover rounded border border-[#3a3a3a]">
                            <p id="coverUploadStatus" class="text-xs text-gray-400">Ready to upload on save.</p>
                        </div>
                        <input type="file" id="cover_file" accept="image/png,image/jpeg,image/jpg,image/webp"
                            onchange="previewCover(this)" class="hidden">
                    </label>
                </div>

                {{--
                    ════════════════════════════════════════════════
                    SHARED FIELDS — outside coverSection so they are
                    always visible regardless of mode
                    ════════════════════════════════════════════════
                --}}
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-400 text-sm mb-2">Author Name</label>
                        <input type="text" id="author_name" placeholder="Enter author name"
                            class="w-full bg-[#252525] border border-[#2a2a2a] rounded-lg px-4 py-3 text-white placeholder-gray-600 focus:outline-none">
                        <p id="authorHint" class="text-xs text-gray-500 mt-1">Leave blank to use Core anime author.</p>
                    </div>
                    <div>
                        <label class="block text-gray-400 text-sm mb-2">Volume</label>
                        <input type="number" id="volume" min="1" placeholder="e.g. 1, 2, 3"
                            class="w-full bg-[#252525] border border-[#2a2a2a] rounded-lg px-4 py-3 text-white placeholder-gray-600 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-gray-400 text-sm mb-2">Category</label>
                        <input type="text" id="category" placeholder="e.g. Action, Fantasy"
                            class="w-full bg-[#252525] border border-[#2a2a2a] rounded-lg px-4 py-3 text-white placeholder-gray-600 focus:outline-none">
                        <p id="categoryHint" class="text-xs text-gray-500 mt-1">Leave blank to use Core anime genres.</p>
                    </div>
                    <div>
                        <label class="block text-gray-400 text-sm mb-2">Price ($) *</label>
                        <input type="number" step="0.01" id="price" placeholder="0.00"
                            class="w-full bg-[#252525] border border-[#2a2a2a] rounded-lg px-4 py-3 text-white placeholder-gray-600 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-gray-400 text-sm mb-2">Stock *</label>
                        <input type="number" id="stock" placeholder="0"
                            class="w-full bg-[#252525] border border-[#2a2a2a] rounded-lg px-4 py-3 text-white placeholder-gray-600 focus:outline-none">
                    </div>

                    {{-- Edit mode: description ── --}}
                    <div id="editDescField" class="col-span-2 hidden">
                        <label class="block text-gray-400 text-sm mb-2">Description</label>
                        <textarea id="description" rows="3" placeholder="Enter book description"
                            class="w-full bg-[#252525] border border-[#2a2a2a] rounded-lg px-4 py-3 text-white placeholder-gray-600 focus:outline-none resize-none"></textarea>
                    </div>

                    {{-- Feature Flags ── --}}
                    <div class="col-span-2">
                        <label class="block text-gray-400 text-sm mb-3">Feature Flags</label>
                        <div class="grid grid-cols-3 gap-3">
                            <label class="flex items-center gap-2 cursor-pointer bg-[#252525] px-4 py-2 rounded-lg border border-[#2a2a2a] hover:border-[#3a3a3a]">
                                <input type="checkbox" id="is_winner" class="w-4 h-4 rounded">
                                <span class="text-gray-300 text-sm">🏆 Winner</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer bg-[#252525] px-4 py-2 rounded-lg border border-[#2a2a2a] hover:border-[#3a3a3a]">
                                <input type="checkbox" id="is_bestseller" class="w-4 h-4 rounded">
                                <span class="text-gray-300 text-sm">🔥 Bestseller</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer bg-[#252525] px-4 py-2 rounded-lg border border-[#2a2a2a] hover:border-[#3a3a3a]">
                                <input type="checkbox" id="in_newyear_promo" class="w-4 h-4 rounded">
                                <span class="text-gray-300 text-sm">🎉 BOGO 50%</span>
                            </label>
                        </div>
                    </div>
                </div>

                {{-- ── Submit buttons ── --}}
                <div class="flex gap-3 mt-6">
                    <button type="submit" id="submitBtn"
                        class="bg-white text-black px-6 py-2.5 rounded-lg font-medium hover:bg-gray-200 transition">
                        Add Book
                    </button>
                    <button type="button" onclick="closeModal()"
                        class="bg-[#252525] text-white px-6 py-2.5 rounded-lg font-medium hover:bg-[#2a2a2a] transition">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
        const token = localStorage.getItem('token');
        if (!token) window.location.href = '/admin/login';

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

        function getHeaders(json = true) {
            const h = {
                'Authorization': `Bearer ${token}`,
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            };
            if (json) h['Content-Type'] = 'application/json';
            return h;
        }

        // ── Core vs Manual mode toggle ─────────────────────────────────────────
        function setMode(mode) {
            const isManual = mode === 'manual';
            document.getElementById('is_manual').value = isManual ? '1' : '0';

            document.getElementById('coreSection').classList.toggle('hidden', isManual);
            document.getElementById('manualSection').classList.toggle('hidden', !isManual);
            document.getElementById('coverSection').classList.toggle('hidden', !isManual);
            document.getElementById('authorHint').classList.toggle('hidden', isManual);
            document.getElementById('categoryHint').classList.toggle('hidden', isManual);

            document.getElementById('btnCore').className = `flex-1 py-2 rounded-md text-sm font-semibold transition-all ${!isManual ? 'bg-white text-black' : 'text-gray-400 hover:text-white'}`;
            document.getElementById('btnManual').className = `flex-1 py-2 rounded-md text-sm font-semibold transition-all ${isManual  ? 'bg-white text-black' : 'text-gray-400 hover:text-white'}`;

            if (isManual) {
                document.getElementById('anime_id').value = '';
                document.getElementById('coreAnimeSelect').value = '';
            } else {
                document.getElementById('manual_title').value = '';
                document.getElementById('manual_description').value = '';
                resetCoverFields();
            }
        }

        // ── Cover helpers ──────────────────────────────────────────────────────
        function resetCoverFields() {
            const fi = document.getElementById('cover_file');
            if (fi) fi.value = '';
            document.getElementById('coverPreview').classList.add('hidden');
            document.getElementById('coverPreview').classList.remove('flex');
            document.getElementById('uploadPlaceholder').classList.remove('hidden');
            document.getElementById('coverUploadStatus').textContent = 'Ready to upload on save.';
        }

        function previewCover(input) {
            if (!input.files || !input.files[0]) return;
            const reader = new FileReader();
            reader.onload = e => {
                document.getElementById('coverPreviewImg').src = e.target.result;
                document.getElementById('uploadPlaceholder').classList.add('hidden');
                document.getElementById('coverPreview').classList.remove('hidden');
                document.getElementById('coverPreview').classList.add('flex');
                document.getElementById('coverUploadStatus').textContent = 'Ready to upload on save.';
            };
            reader.readAsDataURL(input.files[0]);
        }

        async function uploadCoverIfNeeded() {
            const fileInput = document.getElementById('cover_file');
            if (fileInput && fileInput.files && fileInput.files[0]) {
                const statusEl = document.getElementById('coverUploadStatus');
                statusEl.textContent = 'Uploading...';
                const formData = new FormData();
                formData.append('cover', fileInput.files[0]);
                try {
                    const res = await fetch('/api/books/upload-cover', {
                        method: 'POST',
                        headers: {
                            'Authorization': `Bearer ${token}`,
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: formData,
                    });
                    const result = await res.json();
                    if (result.success) {
                        statusEl.textContent = '✅ Uploaded!';
                        return result.url;
                    }
                    statusEl.textContent = '❌ ' + (result.message || 'Upload failed');
                    return null;
                } catch (err) {
                    document.getElementById('coverUploadStatus').textContent = '❌ Network error';
                    return null;
                }
            }
            return null;
        }

        // ── Fill from Core anime ───────────────────────────────────────────────
        function fillFromCore(index) {
            if (index === '') return;
            const anime = coreAnimeData[parseInt(index)];
            if (!anime) return;
            document.getElementById('anime_id').value = anime.id || anime._id || '';
            document.getElementById('author_name').value = anime.author || '';
            document.getElementById('category').value = anime.genres || '';
        }

        // ── Modal open/close ───────────────────────────────────────────────────
        async function openModal(id = null) {
            document.getElementById('bookForm').reset();
            document.getElementById('bookId').value = '';
            document.getElementById('anime_id').value = '';
            document.getElementById('is_manual').value = '0';
            resetCoverFields();
            document.getElementById('modal').classList.remove('hidden');

            if (id) {
                // EDIT MODE
                document.getElementById('modalTitle').textContent = 'Edit Book';
                document.getElementById('submitBtn').textContent = 'Update Book';
                document.getElementById('modeToggle').classList.add('hidden');
                document.getElementById('coreSection').classList.add('hidden');
                document.getElementById('manualSection').classList.add('hidden');
                document.getElementById('coverSection').classList.remove('hidden');
                document.getElementById('editDescField').classList.remove('hidden');
                document.getElementById('authorHint').classList.add('hidden');
                document.getElementById('categoryHint').classList.add('hidden');

                const book = allBooks.find(b => (b._id || b.id) == id);
                if (book) {
                    document.getElementById('bookId').value = book._id || book.id;
                    document.getElementById('author_name').value = book.author_name || '';
                    document.getElementById('volume').value = book.volume || '';
                    document.getElementById('price').value = book.price || '';
                    document.getElementById('stock').value = book.stock || '';
                    document.getElementById('category').value = book.category || '';
                    document.getElementById('description').value = book.description || '';
                    document.getElementById('is_winner').checked = book.is_winner || false;
                    document.getElementById('is_bestseller').checked = book.is_bestseller || false;
                    document.getElementById('in_newyear_promo').checked = book.in_newyear_promo || false;
                }
            } else {
                // ADD MODE
                document.getElementById('modalTitle').textContent = 'Add New Book';
                document.getElementById('submitBtn').textContent = 'Add Book';
                document.getElementById('modeToggle').classList.remove('hidden');
                document.getElementById('coverSection').classList.add('hidden');
                document.getElementById('editDescField').classList.add('hidden');
                document.getElementById('authorHint').classList.remove('hidden');
                document.getElementById('categoryHint').classList.remove('hidden');
                setMode('core');
                await loadCoreAnime();
            }
        }

        function closeModal() {
            document.getElementById('modal').classList.add('hidden');
        }

        // ── Load Core anime dropdown ───────────────────────────────────────────
        async function loadCoreAnime() {
            const select = document.getElementById('coreAnimeSelect');
            select.innerHTML = '<option value="">Loading...</option>';
            try {
                const res = await fetch('/api/books/core-anime', {
                    headers: getHeaders(false)
                });
                const result = await res.json();
                if (!res.ok) {
                    select.innerHTML = `<option value="">Error ${res.status}: ${result.message || 'Check Core System'}</option>`;
                    return;
                }
                coreAnimeData = result.data || [];
                if (!coreAnimeData.length) {
                    select.innerHTML = '<option value="">No anime found in Core System</option>';
                    return;
                }
                select.innerHTML = '<option value="">-- Select an anime --</option>' +
                    coreAnimeData.map((anime, i) => `<option value="${i}">${anime.title || 'Untitled'}</option>`).join('');
            } catch (e) {
                select.innerHTML = `<option value="">Network error: ${e.message}</option>`;
                console.error('loadCoreAnime failed:', e);
            }
        }

        // ── Render books table ─────────────────────────────────────────────────
        function renderBooks(books) {
            const tbody = document.getElementById('booksTable');
            if (!books.length) {
                tbody.innerHTML = '<tr><td colspan="7" class="px-6 py-8 text-center text-gray-500">No books found</td></tr>';
                return;
            }
            tbody.innerHTML = books.map(book => {
                const bookId = book._id || book.id;
                const cover = book.cover_url || book.cover_image || '';
                const noFlags = !book.is_winner && !book.is_bestseller && !book.is_new_arrival && !book.in_newyear_promo;
                return `
                <tr class="border-b border-[#2a2a2a] hover:bg-[#252525]">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-4">
                            <img src="${cover}" class="w-12 h-16 object-cover rounded bg-[#252525]"
                                 onerror="this.onerror=null;this.style.background='#2a2a2a';">
                            <div>
                                <p class="font-medium">${book.title || 'Untitled'}${book.volume ? ' Vol. ' + book.volume : ''}</p>
                                <p class="text-sm text-gray-500 truncate max-w-[200px]">${(book.description || '').substring(0, 60)}...</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-gray-300">${book.author_name || '-'}</td>
                    <td class="px-6 py-4"><span class="bg-[#252525] px-3 py-1 rounded-full text-sm text-gray-300">${book.category || '-'}</span></td>
                    <td class="px-6 py-4">$${parseFloat(book.price || 0).toFixed(2)}</td>
                    <td class="px-6 py-4">${book.stock || 0}</td>
                    <td class="px-6 py-4">
                        <div class="flex gap-1 flex-wrap">
                            ${book.is_winner        ? '<span title="Winner">🏆</span>'      : ''}
                            ${book.is_bestseller    ? '<span title="Bestseller">🔥</span>'  : ''}
                            ${book.in_newyear_promo ? '<span title="BOGO 50%">🎉</span>'    : ''}
                            ${book.is_new_arrival   ? '<span title="New Arrival">🆕</span>' : ''}
                            ${noFlags ? '<span class="text-gray-500 text-xs">—</span>' : ''}
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2">
                            <button onclick="openModal('${bookId}')" class="p-2 text-gray-400 hover:text-white hover:bg-[#252525] rounded-lg transition" title="Edit">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </button>
                            <button onclick="deleteBook('${bookId}')" class="p-2 text-gray-400 hover:text-red-500 hover:bg-[#252525] rounded-lg transition" title="Delete">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </div>
                    </td>
                </tr>`;
            }).join('');
        }

        function searchBooks() {
            const q = document.getElementById('searchInput').value.toLowerCase();
            renderBooks(allBooks.filter(b =>
                (b.title || '').toLowerCase().includes(q) ||
                (b.author_name || '').toLowerCase().includes(q)
            ));
        }

        async function loadBooks() {
            try {
                const res = await fetch('/api/books', {
                    headers: getHeaders(false)
                });
                const result = await res.json();

                // Handle various Laravel response shapes
                let data = result;
                if (result.data) data = result.data;
                if (data.data && Array.isArray(data.data)) data = data.data;
                if (!Array.isArray(data)) data = [];

                allBooks = data;
                renderBooks(allBooks);
            } catch (e) {
                document.getElementById('booksTable').innerHTML =
                    '<tr><td colspan="7" class="px-6 py-8 text-center text-red-500">Failed to load books</td></tr>';
            }
        }

        // ── Form submit ────────────────────────────────────────────────────────
        document.getElementById('bookForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const submitBtn = document.getElementById('submitBtn');
            const id = document.getElementById('bookId').value;
            const isManual = document.getElementById('is_manual').value === '1';
            const animeId = document.getElementById('anime_id').value;

            if (!id) {
                if (!isManual && !animeId) {
                    alert('Please select an anime from the Core System dropdown.');
                    return;
                }
                if (isManual && !document.getElementById('manual_title').value.trim()) {
                    alert('Please enter a book title.');
                    return;
                }
            }

            submitBtn.textContent = 'Saving...';
            submitBtn.disabled = true;

            // Resolve cover (only for manual add or any edit)
            let coverImage = null;
            if (id || isManual) {
                coverImage = await uploadCoverIfNeeded();
                const fileInput = document.getElementById('cover_file');
                if (fileInput?.files?.[0] && !coverImage) {
                    submitBtn.textContent = id ? 'Update Book' : 'Add Book';
                    submitBtn.disabled = false;
                    return;
                }
            }

            const payload = {
                author_name: document.getElementById('author_name').value || null,
                volume: parseInt(document.getElementById('volume').value) || null,
                price: parseFloat(document.getElementById('price').value),
                stock: parseInt(document.getElementById('stock').value),
                category: document.getElementById('category').value || null,
                is_winner: document.getElementById('is_winner').checked,
                is_bestseller: document.getElementById('is_bestseller').checked,
                in_newyear_promo: document.getElementById('in_newyear_promo').checked,
            };

            if (id) {
                payload.cover_image = coverImage;
                payload.description = document.getElementById('description').value || null;
            } else if (isManual) {
                payload.is_manual = true;
                payload.title = document.getElementById('manual_title').value;
                payload.cover_image = coverImage;
                payload.description = document.getElementById('manual_description').value || null;
            } else {
                payload.is_manual = false;
                payload.anime_id = parseInt(animeId);
            }

            try {
                const res = await fetch(id ? `/api/books/${id}` : '/api/books', {
                    method: id ? 'PUT' : 'POST',
                    headers: getHeaders(),
                    body: JSON.stringify(payload),
                });
                const result = await res.json();
                if (!res.ok) {
                    alert('Error: ' + (result.errors ? Object.values(result.errors).flat().join('\n') : result.message));
                    return;
                }
                closeModal();
                await loadBooks();
            } catch (err) {
                alert('Network error: ' + err.message);
            } finally {
                submitBtn.textContent = id ? 'Update Book' : 'Add Book';
                submitBtn.disabled = false;
            }
        });

        async function deleteBook(id) {
            if (!confirm('Delete this book?')) return;
            try {
                const res = await fetch(`/api/books/${id}`, {
                    method: 'DELETE',
                    headers: getHeaders(false)
                });
                if (!res.ok) throw new Error((await res.json()).message);
                await loadBooks();
            } catch (e) {
                alert('Delete failed: ' + e.message);
            }
        }

        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') closeModal();
        });

        loadBooks();
    </script>
</body>

</html>