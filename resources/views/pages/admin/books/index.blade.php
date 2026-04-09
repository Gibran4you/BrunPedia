@extends('layouts.dashboard')

@section('title', 'Manajemen Buku - Admin')

@section('page-title', '📚 Manajemen Buku')

@section('content')
    <div x-data="booksPageData()" @load="loadBooks()">
        <!-- Header & Actions -->
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-900">📚 Daftar Buku</h1>
            <button 
                @click="openAddModal()"
                class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-semibold transition"
            >
                + Tambah Buku
            </button>
        </div>

        <!-- Filter Bar -->
        <div class="bg-white rounded-lg shadow-md p-4 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <input 
                    type="text" 
                    placeholder="Cari buku..." 
                    x-model="searchQuery"
                    @input.debounce="searchBooks()"
                    class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
                <select 
                    x-model="selectedCategory"
                    @change="searchBooks()"
                    class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
                <button 
                    @click="searchBooks()"
                    class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 font-semibold transition"
                >
                    🔍 Cari
                </button>
                <button 
                    @click="resetSearch()"
                    class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 font-semibold transition"
                >
                    ↻ Reset
                </button>
            </div>
        </div>

        <!-- Loading State -->
        <div x-show="isLoading" class="text-center py-12">
            <div class="inline-block">
                <div class="animate-spin text-4xl">⏳</div>
                <p class="text-gray-600 mt-2">Memuat data...</p>
            </div>
        </div>

        <!-- Books Table -->
        <div x-show="!isLoading" class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-900">Sampul</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Judul</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Author</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Kategori</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Harga</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Stok</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <template x-for="book in books" :key="book.id">
                            <tr class="hover:bg-gray-50 transition">
                                    <td class="px-4 py-4">
                                        <a :href="'/books/' + book.id" target="_blank" rel="noopener" :title="book.title">
                                            <img :src="book.cover_image ? '/storage/' + book.cover_image : (book.image ? '/storage/' + book.image : '/images/default-cover.png')" alt="" class="w-12 h-16 md:w-16 md:h-20 object-cover rounded" />
                                        </a>
                                    </td>
                                    <td class="px-6 py-4 text-sm font-semibold text-gray-900 max-w-xs truncate" :title="book.title" x-text="book.title"></td>
                                    <td class="px-6 py-4 text-sm text-gray-600" x-text="book.author"></td>
                                    <td class="px-6 py-4 text-sm text-gray-600" x-text="book.categoryDetail?.name || 'N/A'"></td>
                                    <td class="px-6 py-4 text-sm font-bold text-gray-900" x-text="'Rp ' + formatCurrency(book.price)"></td>
                                    <td class="px-6 py-4 text-sm">
                                        <span 
                                            class="inline-block px-3 py-1 rounded-full text-xs font-bold text-white"
                                            :class="book.stock > 5 ? 'bg-green-500' : (book.stock > 0 ? 'bg-yellow-500' : 'bg-red-500')"
                                            x-text="book.stock"
                                        ></span>
                                    </td>
                                    <td class="px-6 py-4 text-sm space-x-2">
                                    <button 
                                        @click="editBook(book.id)"
                                        class="text-blue-600 hover:text-blue-700 font-semibold transition"
                                    >
                                        ✏️ Edit
                                    </button>
                                    <button 
                                        @click="deleteBook(book.id, book.title)"
                                        class="text-red-600 hover:text-red-700 font-semibold transition"
                                    >
                                        🗑️ Hapus
                                    </button>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>

                <!-- Empty State -->
                <div x-show="books.length === 0" class="px-6 py-8 text-center text-gray-500">
                    📚 Tidak ada buku yang ditemukan.
                </div>
            </div>

            <!-- Pagination Info -->
            <div class="p-6 border-t border-gray-200">
                <p class="text-sm text-gray-600 text-center">
                    Menampilkan <span x-text="books.length"></span> dari total data
                </p>
            </div>
        </div>

        <!-- Add/Edit Modal -->
        <div x-data="formModalData('bookModal')" x-show="isOpen" @click="$event.target === $el && closeModal()">
            <!-- Backdrop -->
            <div class="fixed inset-0 bg-black/50 z-40"></div>

            <!-- Modal -->
            <div class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4">
                <div 
                    @click.stop
                    class="bg-white rounded-lg shadow-xl max-w-lg w-full"
                    x-transition:enter="ease-out duration-300"
                    x-transition:enter-start="opacity-0 scale-95"
                    x-transition:enter-end="opacity-100 scale-100"
                >
                    <!-- Header -->
                    <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                        <h3 class="text-lg font-semibold text-gray-900">
                            <span x-text="isEditing ? '✏️ Edit Buku' : '➕ Tambah Buku'"></span>
                        </h3>
                        <button 
                            @click="closeModal()"
                            class="text-gray-400 hover:text-gray-600"
                        >
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>

                    <!-- Form -->
                    <form @submit.prevent="submitForm()" class="p-6 space-y-4">
                        <!-- Title -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Judul Buku *</label>
                            <input 
                                type="text"
                                x-model="formData.title"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                placeholder="Masukkan judul buku"
                            >
                        </div>

                        <!-- Author -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Penulis *</label>
                            <input 
                                type="text"
                                x-model="formData.author"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                placeholder="Masukkan nama penulis"
                            >
                        </div>

                        <!-- Category -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Kategori *</label>
                            <select 
                                x-model="formData.category_id"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                            >
                                <option value="">Pilih Kategori</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Price -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Harga (Rp) *</label>
                            <input 
                                type="number"
                                x-model.number="formData.price"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                placeholder="Masukkan harga"
                                min="0"
                            >
                        </div>

                        <!-- Stock -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Stok *</label>
                            <input 
                                type="number"
                                x-model.number="formData.stock"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                placeholder="Masukkan jumlah stok"
                                min="0"
                            >
                        </div>

                        <!-- Description -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                            <textarea 
                                x-model="formData.description"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                placeholder="Masukkan deskripsi buku"
                                rows="3"
                            ></textarea>
                        </div>

                        <!-- Cover Image -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Sampul Buku</label>
                            <div class="flex gap-4">
                                <div class="flex-1">
                                    <input 
                                        type="file"
                                        @change="handleImageUpload"
                                        accept="image/*"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm"
                                        placeholder="Pilih gambar sampul"
                                    >
                                    <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG, GIF (Max 5MB)</p>
                                </div>
                                <div x-show="imagePreview" class="w-24">
                                    <img :src="imagePreview" alt="Preview" class="w-full h-32 object-cover rounded-lg border border-gray-300">
                                </div>
                            </div>
                        </div>

                        <!-- Errors -->
                        <div x-show="errors.length > 0" class="bg-red-50 border border-red-200 rounded-lg p-4">
                            <template x-for="error in errors" :key="error">
                                <div class="text-sm text-red-700 flex items-center gap-2">
                                    <span>⚠️</span>
                                    <span x-text="error"></span>
                                </div>
                            </template>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex gap-3 pt-4">
                            <button 
                                type="button"
                                @click="closeModal()"
                                class="flex-1 px-4 py-2 text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg font-medium transition"
                            >
                                Batal
                            </button>
                            <button 
                                type="submit"
                                :disabled="isLoading"
                                class="flex-1 px-4 py-2 bg-blue-600 hover:bg-blue-700 disabled:bg-blue-400 text-white rounded-lg font-medium transition flex items-center justify-center gap-2"
                            >
                                <span x-show="!isLoading">Simpan</span>
                                <span x-show="isLoading" class="inline-block animate-spin">⏳</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Delete Modal -->
        <div x-data="deleteModalData('bookDeleteModal')" x-show="isOpen" @click="$event.target === $el && closeModal()">
            <!-- Backdrop -->
            <div class="fixed inset-0 bg-black/50 z-40"></div>

            <!-- Modal -->
            <div class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4">
                <div 
                    @click.stop
                    class="bg-white rounded-lg shadow-xl max-w-sm w-full p-6"
                    x-transition:enter="ease-out duration-300"
                    x-transition:enter-start="opacity-0 scale-95"
                    x-transition:enter-end="opacity-100 scale-100"
                >
                    <!-- Icon -->
                    <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 mb-4">
                        <span class="text-2xl">🗑️</span>
                    </div>

                    <!-- Title & Message -->
                    <h3 class="text-center text-lg font-medium text-gray-900 mb-2">Hapus Buku?</h3>
                    <p class="text-center text-sm text-gray-500 mb-6">
                        <span x-text="itemName"></span> akan dihapus. Tindakan ini tidak dapat dibatalkan.
                    </p>

                    <!-- Action Buttons -->
                    <div class="flex gap-3">
                        <button 
                            @click="closeModal()"
                            class="flex-1 px-4 py-2 text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg font-medium transition"
                        >
                            Batal
                        </button>
                        <button 
                            @click="confirmDelete()"
                            :disabled="isLoading"
                            class="flex-1 px-4 py-2 bg-red-600 hover:bg-red-700 disabled:bg-red-400 text-white rounded-lg font-medium transition flex items-center justify-center gap-2"
                        >
                            <span x-show="!isLoading">Hapus</span>
                            <span x-show="isLoading" class="inline-block animate-spin">⏳</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
function booksPageData() {
    return {
        books: [],
        isLoading: false,
        searchQuery: '',
        selectedCategory: '',

        async loadBooks() {
            await this.searchBooks();
        },

        async searchBooks() {
            this.isLoading = true;
            try {
                const response = await apiCall('/admin/api/books/search', 'POST', {
                    q: this.searchQuery,
                    category: this.selectedCategory
                });
                this.books = response.data || [];
                
                // Fetch category details for each book
                for (let book of this.books) {
                    const categories = @json($categories);
                    book.categoryDetail = categories.find(c => c.id == book.category_id);
                }
            } catch (error) {
                showNotification('Gagal memuat data buku', 'error');
            } finally {
                this.isLoading = false;
            }
        },

        resetSearch() {
            this.searchQuery = '';
            this.selectedCategory = '';
            this.loadBooks();
        },

        formatCurrency(value) {
            return new Intl.NumberFormat('id-ID').format(value);
        },

        openAddModal() {
            // Trigger modal open
            document.dispatchEvent(new CustomEvent('open-book-modal', {
                detail: { isEditing: false, formData: {} }
            }));
        },

        async editBook(bookId) {
            try {
                const response = await fetch(`/admin/api/books/${bookId}`, {
                    method: 'GET',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    }
                });

                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}`);
                }

                const data = await response.json();
                document.dispatchEvent(new CustomEvent('open-book-modal', {
                    detail: { isEditing: true, formData: data }
                }));
            } catch (error) {
                console.error('Edit book error:', error);
                showNotification('Gagal memuat data buku. Refresh halaman dan coba lagi.', 'error');
            }
        },

        deleteBook(bookId, title) {
            // Trigger delete modal
            document.dispatchEvent(new CustomEvent('open-delete-modal', {
                detail: { bookId, title }
            }));
        }
    };
}

// For form modal
function formModalData(modalId) {
    const data = {
        isOpen: false,
        isLoading: false,
        isEditing: false,
        imagePreview: '',
        imageFile: null,
        formData: {
            title: '',
            author: '',
            category_id: '',
            price: '',
            stock: '',
            description: '',
            cover_image: ''
        },
        errors: [],
        
        init() {
            document.addEventListener('open-book-modal', (e) => {
                const { isEditing, formData } = e.detail;
                this.isEditing = isEditing;
                this.formData = { ...this.formData, ...formData };
                this.isOpen = true;
                this.errors = [];
                this.imageFile = null;
                
                // Show existing image if editing
                if (isEditing && formData.cover_image) {
                    this.imagePreview = `/storage/${formData.cover_image}`;
                } else {
                    this.imagePreview = '';
                }
            });
        },

        handleImageUpload(event) {
            const file = event.target.files[0];
            if (!file) return;

            // Validate file size (max 5MB)
            if (file.size > 5 * 1024 * 1024) {
                this.errors = ['Ukuran file terlalu besar (max 5MB)'];
                return;
            }

            // Validate file type
            if (!file.type.startsWith('image/')) {
                this.errors = ['File harus berupa gambar'];
                return;
            }

            this.imageFile = file;

            // Create preview
            const reader = new FileReader();
            reader.onload = (e) => {
                this.imagePreview = e.target.result;
            };
            reader.readAsDataURL(file);
        },

        closeModal() {
            this.isOpen = false;
            this.isLoading = false;
            this.imageFile = null;
            this.imagePreview = '';
            this.formData = {
                title: '',
                author: '',
                category_id: '',
                price: '',
                stock: '',
                description: '',
                cover_image: ''
            };
            this.errors = [];
        },

        async submitForm() {
            this.isLoading = true;
            this.errors = [];

            try {
                const url = this.isEditing 
                    ? `/admin/api/books/${this.formData.id}`
                    : `/admin/api/books`;

                // For file uploads, send as POST and use method override for PUT
                const intendedMethod = this.isEditing ? 'PUT' : 'POST';
                const fetchMethod = intendedMethod === 'PUT' ? 'POST' : intendedMethod;

                // Create FormData to handle file upload
                const formData = new FormData();
                formData.append('title', this.formData.title);
                formData.append('author', this.formData.author);
                formData.append('category_id', this.formData.category_id);
                formData.append('price', this.formData.price);
                formData.append('stock', this.formData.stock);
                formData.append('description', this.formData.description);

                // If editing, add method override so Laravel recognizes PUT
                if (intendedMethod === 'PUT') {
                    formData.append('_method', 'PUT');
                }

                if (this.imageFile) {
                    formData.append('cover_image', this.imageFile);
                }

                // Use FormData with fetch instead of apiCall for file upload
                const response = await fetch(url, {
                    method: fetchMethod,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                // Read response as text first to check if it's HTML error
                const responseText = await response.text();
                
                if (!response.ok) {
                    try {
                        const error = JSON.parse(responseText);
                        
                        // Handle validation errors
                        if (error.details) {
                            this.errors = [];
                            for (const [field, messages] of Object.entries(error.details)) {
                                this.errors.push(`${field}: ${messages.join(', ')}`);
                            }
                        } else if (error.error) {
                            this.errors = [error.error];
                        } else {
                            this.errors = ['Terjadi kesalahan saat menyimpan data'];
                        }
                        
                        showNotification(this.errors.join('\n'), 'error');
                    } catch (parseError) {
                        // Response is HTML error page, not JSON
                        console.error('Server error response:', responseText.substring(0, 200));
                        this.errors = ['Terjadi kesalahan pada server. Hubungi administrator.'];
                        showNotification('Terjadi kesalahan pada server. Admin log sudah dicatat. Coba refresh halaman.', 'error');
                    }
                    this.isLoading = false;
                    return;
                }

                // Parse successful response
                const data = JSON.parse(responseText);
                
                this.closeModal();
                showNotification(
                    this.isEditing ? 'Buku berhasil diperbarui!' : 'Buku berhasil ditambahkan!',
                    'success'
                );

                // Reload books
                document.querySelector('[x-data="booksPageData()"]')?.__x?.searchBooks?.();
            } catch (error) {
                console.error('Submit form error:', error);
                this.errors = [error.message || 'Terjadi kesalahan'];
                showNotification('Gagal menyimpan data buku: ' + (error.message || 'Unknown error'), 'error');
            } finally {
                this.isLoading = false;
            }
        }
    };
    
    return data;
}

// For delete modal
function deleteModalData(modalId) {
    return {
        isOpen: false,
        isLoading: false,
        bookId: null,
        itemName: '',
        
        init() {
            document.addEventListener('open-delete-modal', (e) => {
                const { bookId, title } = e.detail;
                this.bookId = bookId;
                this.itemName = title;
                this.isOpen = true;
            });
        },

        closeModal() {
            this.isOpen = false;
            this.isLoading = false;
            this.bookId = null;
            this.itemName = '';
        },

        async confirmDelete() {
            this.isLoading = true;

            try {
                await apiCall(`/admin/api/books/${this.bookId}`, 'DELETE');
                
                this.closeModal();
                showNotification('Buku berhasil dihapus!', 'success');

                // Reload books
                document.querySelector('[x-data="booksPageData()"]')?.__x?.loadBooks?.();
            } catch (error) {
                showNotification('Gagal menghapus buku: ' + error.message, 'error');
            } finally {
                this.isLoading = false;
            }
        }
    };
}
</script>
@endsection

