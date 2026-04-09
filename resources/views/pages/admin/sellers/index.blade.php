@extends('layouts.dashboard')

@section('title', 'Manajemen Penjual - Brun Pedia Admin')

@section('page-title', '👑 Manajemen Penjual')

@section('content')
    <div x-data="sellersPageData()" @load="loadSellers()">
        <!-- Header -->
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-900 mb-4">👑 Daftar Penjual</h2>
        </div>

        <!-- Filter Bar -->
        <div class="bg-white rounded-lg shadow-md p-4 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <input 
                    type="text" 
                    placeholder="Cari nama atau email..." 
                    x-model="searchQuery"
                    @input.debounce="searchSellers()"
                    class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
                <button 
                    @click="searchSellers()"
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

        <!-- Sellers Table -->
        <div x-show="!isLoading" class="bg-white rounded-lg shadow-md overflow-hidden">
            <div x-show="sellers.length > 0">
                <div class="p-6 border-b border-gray-200">
                    <p class="text-sm text-gray-600">Total: <span x-text="sellers.length" class="font-bold"></span></p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">ID</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Nama</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Email</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Terdaftar</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <template x-for="seller in sellers" :key="seller.id">
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 text-sm font-mono text-gray-600" x-text="seller.id"></td>
                                    <td class="px-6 py-4 text-sm font-semibold text-gray-900" x-text="seller.name"></td>
                                    <td class="px-6 py-4 text-sm text-gray-600 truncate" :title="seller.email" x-text="seller.email"></td>
                                    <td class="px-6 py-4 text-sm text-gray-600" x-text="new Date(seller.created_at).toLocaleDateString('id-ID')"></td>
                                    <td class="px-6 py-4 text-sm space-x-2">
                                        <button 
                                            @click="editSeller(seller.id)"
                                            class="text-blue-600 hover:text-blue-700 font-semibold transition"
                                        >
                                            ✏️ Edit
                                        </button>
                                        <button 
                                            @click="deleteSeller(seller.id, seller.name)"
                                            class="text-red-600 hover:text-red-700 font-semibold transition"
                                        >
                                            🗑️ Hapus
                                        </button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination Info -->
                <div class="p-6 border-t border-gray-200">
                    <p class="text-sm text-gray-600 text-center">
                        Menampilkan <span x-text="sellers.length"></span> dari total data
                    </p>
                </div>
            </div>

            <!-- Empty State -->
            <div x-show="sellers.length === 0" class="p-12 text-center">
                <p class="text-gray-600">👑 Belum ada penjual terdaftar</p>
            </div>
        </div>

        <!-- Edit Modal -->
        <div x-data="editSellerModalData()" x-show="isOpen" @click="$event.target === $el && closeModal()">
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
                        <h3 class="text-lg font-semibold text-gray-900">✏️ Edit Penjual</h3>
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
                        <!-- Name -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama *</label>
                            <input 
                                type="text"
                                x-model="formData.name"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                placeholder="Masukkan nama penjual"
                            >
                        </div>

                        <!-- Email -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
                            <input 
                                type="email"
                                x-model="formData.email"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                placeholder="Masukkan email penjual"
                            >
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
        <div x-data="deleteSellerModalData()" x-show="isOpen" @click="$event.target === $el && closeModal()">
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
                    <h3 class="text-center text-lg font-medium text-gray-900 mb-2">Hapus Penjual?</h3>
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
function sellersPageData() {
    return {
        sellers: [],
        isLoading: false,
        searchQuery: '',

        async loadSellers() {
            await this.searchSellers();
        },

        async searchSellers() {
            this.isLoading = true;
            try {
                const response = await apiCall('/admin/api/users/search', 'POST', {
                    q: this.searchQuery,
                    role: 'seller'
                });
                this.sellers = response.data || [];
            } catch (error) {
                showNotification('Gagal memuat data penjual', 'error');
            } finally {
                this.isLoading = false;
            }
        },

        resetSearch() {
            this.searchQuery = '';
            this.loadSellers();
        },

        editSeller(sellerId) {
            document.dispatchEvent(new CustomEvent('open-edit-seller-modal', {
                detail: { sellerId }
            }));
        },

        deleteSeller(sellerId, name) {
            document.dispatchEvent(new CustomEvent('open-delete-seller-modal', {
                detail: { sellerId, name }
            }));
        }
    };
}

function editSellerModalData() {
    return {
        isOpen: false,
        isLoading: false,
        sellerId: null,
        formData: {
            name: '',
            email: ''
        },
        errors: [],

        init() {
            document.addEventListener('open-edit-seller-modal', async (e) => {
                const { sellerId } = e.detail;
                this.sellerId = sellerId;
                this.errors = [];
                
                try {
                    const response = await apiCall(`/admin/api/users/${sellerId}`, 'GET');
                    this.formData = {
                        name: response.name,
                        email: response.email
                    };
                    this.isOpen = true;
                } catch (error) {
                    showNotification('Gagal memuat data penjual', 'error');
                }
            });
        },

        closeModal() {
            this.isOpen = false;
            this.isLoading = false;
            this.sellerId = null;
            this.formData = { name: '', email: '' };
            this.errors = [];
        },

        async submitForm() {
            this.isLoading = true;
            this.errors = [];

            try {
                await apiCall(`/admin/api/users/${this.sellerId}`, 'PUT', {
                    name: this.formData.name,
                    email: this.formData.email,
                    role: 'seller'
                });

                this.closeModal();
                showNotification('Penjual berhasil diperbarui!', 'success');

                document.querySelector('[x-data="sellersPageData()"]')?.__x?.loadSellers?.();
            } catch (error) {
                this.errors = [error.message || 'Terjadi kesalahan'];
                showNotification('Gagal menyimpan data penjual', 'error');
            } finally {
                this.isLoading = false;
            }
        }
    };
}

function deleteSellerModalData() {
    return {
        isOpen: false,
        isLoading: false,
        sellerId: null,
        itemName: '',

        init() {
            document.addEventListener('open-delete-seller-modal', (e) => {
                const { sellerId, name } = e.detail;
                this.sellerId = sellerId;
                this.itemName = name;
                this.isOpen = true;
            });
        },

        closeModal() {
            this.isOpen = false;
            this.isLoading = false;
        },

        async confirmDelete() {
            this.isLoading = true;

            try {
                await apiCall(`/admin/api/users/${this.sellerId}`, 'DELETE');
                
                this.closeModal();
                showNotification('Penjual berhasil dihapus!', 'success');

                document.querySelector('[x-data="sellersPageData()"]')?.__x?.loadSellers?.();
            } catch (error) {
                showNotification('Gagal menghapus penjual: ' + error.message, 'error');
            } finally {
                this.isLoading = false;
            }
        }
    };
}
</script>
@endsection

