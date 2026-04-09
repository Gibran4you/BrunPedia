@extends('layouts.dashboard')

@section('title', 'Manajemen User - Admin')

@section('page-title', '👥 Manajemen User')

@section('content')
    <div x-data="usersPageData()" @load="loadUsers()">
        <!-- Header -->
        <h1 class="text-2xl font-bold text-gray-900 mb-6">👥 Daftar User</h1>

        <!-- Filter Bar -->
        <div class="bg-white rounded-lg shadow-md p-4 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <input 
                    type="text" 
                    placeholder="Cari nama atau email..." 
                    x-model="searchQuery"
                    @input.debounce="searchUsers()"
                    class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
                <select 
                    x-model="selectedRole"
                    @change="searchUsers()"
                    class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
                    <option value="">Semua Role</option>
                    <option value="user">User</option>
                    <option value="seller">Seller</option>
                    <option value="admin">Admin</option>
                </select>
                <button 
                    @click="searchUsers()"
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

        <!-- Users Table -->
        <div x-show="!isLoading" class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">ID</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Nama</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Email</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Role</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Terdaftar</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <template x-for="user in users" :key="user.id">
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 text-sm font-mono text-gray-600" x-text="user.id"></td>
                                <td class="px-6 py-4 text-sm font-semibold text-gray-900" x-text="user.name"></td>
                                <td class="px-6 py-4 text-sm text-gray-600 truncate" :title="user.email" x-text="user.email"></td>
                                <td class="px-6 py-4 text-sm">
                                    <span 
                                        class="inline-block px-3 py-1 rounded-full text-xs font-bold"
                                        :class="user.role === 'admin' ? 'bg-purple-100 text-purple-800' : (user.role === 'seller' ? 'bg-amber-100 text-amber-800' : 'bg-blue-100 text-blue-800')"
                                        x-text="user.role ? user.role.charAt(0).toUpperCase() + user.role.slice(1) : 'User'"
                                    ></span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600" x-text="new Date(user.created_at).toLocaleDateString('id-ID')"></td>
                                <td class="px-6 py-4 text-sm space-x-2 flex flex-wrap gap-2">
                                    <button 
                                        @click="editUser(user.id)"
                                        class="text-blue-600 hover:text-blue-700 font-semibold transition"
                                    >
                                        ✏️ Edit
                                    </button>
                                    <template x-if="user.role === 'user'">
                                        <button 
                                            @click="promoteToSeller(user.id, user.name)"
                                            class="text-amber-600 hover:text-amber-700 font-semibold transition"
                                        >
                                            🎯 Seller
                                        </button>
                                    </template>
                                    <template x-if="user.role === 'seller'">
                                        <button 
                                            @click="promoteToAdmin(user.id, user.name)"
                                            class="text-yellow-600 hover:text-yellow-700 font-semibold transition"
                                        >
                                            ⭐ Admin
                                        </button>
                                        <button 
                                            @click="demoteUser(user.id, user.name)"
                                            class="text-gray-600 hover:text-gray-700 font-semibold transition"
                                        >
                                            👤 User
                                        </button>
                                    </template>
                                    <template x-if="user.role === 'admin'">
                                        <button 
                                            @click="demoteUser(user.id, user.name)"
                                            class="text-gray-600 hover:text-gray-700 font-semibold transition"
                                        >
                                            👤 User
                                        </button>
                                    </template>
                                    <button 
                                        @click="deleteUser(user.id, user.name)"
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
                <div x-show="users.length === 0" class="px-6 py-8 text-center text-gray-500">
                    👥 Tidak ada user yang ditemukan.
                </div>
            </div>

            <!-- Pagination Info -->
            <div class="p-6 border-t border-gray-200">
                <p class="text-sm text-gray-600 text-center">
                    Menampilkan <span x-text="users.length"></span> dari total data
                </p>
            </div>
        </div>

        <!-- Edit Modal -->
        <div x-data="editUserModalData()" x-show="isOpen" @click="$event.target === $el && closeModal()">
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
                        <h3 class="text-lg font-semibold text-gray-900">✏️ Edit User</h3>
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
                                placeholder="Masukkan nama user"
                            >
                        </div>

                        <!-- Email -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
                            <input 
                                type="email"
                                x-model="formData.email"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                placeholder="Masukkan email user"
                            >
                        </div>

                        <!-- Role -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Role *</label>
                            <select 
                                x-model="formData.role"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                            >
                                <option value="user">User</option>
                                <option value="seller">Seller</option>
                                <option value="admin">Admin</option>
                            </select>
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
        <div x-data="deleteUserModalData()" x-show="isOpen" @click="$event.target === $el && closeModal()">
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
                    <h3 class="text-center text-lg font-medium text-gray-900 mb-2">Hapus User?</h3>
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

        <!-- Promote to Seller Modal -->
        <div x-data="promoteToSellerModalData()" x-show="isOpen" @click="$event.target === $el && closeModal()">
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
                    <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-amber-100 mb-4">
                        <span class="text-2xl">🎯</span>
                    </div>

                    <!-- Title & Message -->
                    <h3 class="text-center text-lg font-medium text-gray-900 mb-2">Jadikan Penjual?</h3>
                    <p class="text-center text-sm text-gray-500 mb-6">
                        <span x-text="itemName"></span> akan dijadikan Penjual dan dapat mengelola produk sendiri.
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
                            @click="confirmPromote()"
                            :disabled="isLoading"
                            class="flex-1 px-4 py-2 bg-amber-600 hover:bg-amber-700 disabled:bg-amber-400 text-white rounded-lg font-medium transition flex items-center justify-center gap-2"
                        >
                            <span x-show="!isLoading">Jadikan Seller</span>
                            <span x-show="isLoading" class="inline-block animate-spin">⏳</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Demote User Modal -->
        <div x-data="demoteUserModalData()" x-show="isOpen" @click="$event.target === $el && closeModal()">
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
                    <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-gray-100 mb-4">
                        <span class="text-2xl">👤</span>
                    </div>

                    <!-- Title & Message -->
                    <h3 class="text-center text-lg font-medium text-gray-900 mb-2">Turunkan Peran?</h3>
                    <p class="text-center text-sm text-gray-500 mb-6">
                        <span x-text="itemName"></span> akan dikembalikan menjadi user biasa.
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
                            @click="confirmDemote()"
                            :disabled="isLoading"
                            class="flex-1 px-4 py-2 bg-gray-600 hover:bg-gray-700 disabled:bg-gray-400 text-white rounded-lg font-medium transition flex items-center justify-center gap-2"
                        >
                            <span x-show="!isLoading">Turunkan</span>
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
function usersPageData() {
    return {
        users: [],
        isLoading: false,
        searchQuery: '',
        selectedRole: '',

        async loadUsers() {
            await this.searchUsers();
        },

        async searchUsers() {
            this.isLoading = true;
            try {
                const response = await apiCall('/admin/api/users/search', 'POST', {
                    q: this.searchQuery,
                    role: this.selectedRole
                });
                this.users = response.data || [];
            } catch (error) {
                showNotification('Gagal memuat data user', 'error');
            } finally {
                this.isLoading = false;
            }
        },

        resetSearch() {
            this.searchQuery = '';
            this.selectedRole = '';
            this.loadUsers();
        },

        editUser(userId) {
            document.dispatchEvent(new CustomEvent('open-edit-user-modal', {
                detail: { userId }
            }));
        },

        deleteUser(userId, name) {
            document.dispatchEvent(new CustomEvent('open-delete-user-modal', {
                detail: { userId, name }
            }));
        },

        promoteToAdmin(userId, name) {
            document.dispatchEvent(new CustomEvent('open-promote-to-admin-modal', {
                detail: { userId, name }
            }));
        },

        promoteToSeller(userId, name) {
            document.dispatchEvent(new CustomEvent('open-promote-to-seller-modal', {
                detail: { userId, name }
            }));
        },

        demoteUser(userId, name) {
            document.dispatchEvent(new CustomEvent('open-demote-user-modal', {
                detail: { userId, name }
            }));
        }
    };
}

function editUserModalData() {
    return {
        isOpen: false,
        isLoading: false,
        userId: null,
        formData: {
            name: '',
            email: '',
            role: ''
        },
        errors: [],

        init() {
            document.addEventListener('open-edit-user-modal', async (e) => {
                const { userId } = e.detail;
                this.userId = userId;
                this.errors = [];
                
                try {
                    const response = await apiCall(`/admin/api/users/${userId}`, 'GET');
                    this.formData = {
                        name: response.name,
                        email: response.email,
                        role: response.role || 'user'
                    };
                    this.isOpen = true;
                } catch (error) {
                    showNotification('Gagal memuat data user', 'error');
                }
            });
        },

        closeModal() {
            this.isOpen = false;
            this.isLoading = false;
            this.userId = null;
            this.formData = { name: '', email: '', role: '' };
            this.errors = [];
        },

        async submitForm() {
            this.isLoading = true;
            this.errors = [];

            try {
                await apiCall(`/admin/api/users/${this.userId}`, 'PUT', this.formData);

                this.closeModal();
                showNotification('User berhasil diperbarui!', 'success');

                document.querySelector('[x-data="usersPageData()"]')?.__x?.loadUsers?.();
            } catch (error) {
                this.errors = [error.message || 'Terjadi kesalahan'];
                showNotification('Gagal menyimpan data user', 'error');
            } finally {
                this.isLoading = false;
            }
        }
    };
}

function deleteUserModalData() {
    return {
        isOpen: false,
        isLoading: false,
        userId: null,
        itemName: '',

        init() {
            document.addEventListener('open-delete-user-modal', (e) => {
                const { userId, name } = e.detail;
                this.userId = userId;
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
                await apiCall(`/admin/api/users/${this.userId}`, 'DELETE');
                
                this.closeModal();
                showNotification('User berhasil dihapus!', 'success');

                document.querySelector('[x-data="usersPageData()"]')?.__x?.loadUsers?.();
            } catch (error) {
                showNotification('Gagal menghapus user: ' + error.message, 'error');
            } finally {
                this.isLoading = false;
            }
        }
    };
}

function promoteToAdminModalData() {
    return {
        isOpen: false,
        isLoading: false,
        userId: null,
        itemName: '',

        init() {
            document.addEventListener('open-promote-to-admin-modal', (e) => {
                const { userId, name } = e.detail;
                this.userId = userId;
                this.itemName = name;
                this.isOpen = true;
            });
        },

        closeModal() {
            this.isOpen = false;
            this.isLoading = false;
        },

        async confirmPromote() {
            this.isLoading = true;

            try {
                await apiCall(`/admin/api/users/${this.userId}/promote`, 'POST');
                
                this.closeModal();
                showNotification('User dijadikan Admin!', 'success');

                document.querySelector('[x-data="usersPageData()"]')?.__x?.loadUsers?.();
            } catch (error) {
                showNotification('Gagal mempromosikan user: ' + error.message, 'error');
            } finally {
                this.isLoading = false;
            }
        }
    };
}

function promoteToSellerModalData() {
    return {
        isOpen: false,
        isLoading: false,
        userId: null,
        itemName: '',

        init() {
            document.addEventListener('open-promote-to-seller-modal', (e) => {
                const { userId, name } = e.detail;
                this.userId = userId;
                this.itemName = name;
                this.isOpen = true;
            });
        },

        closeModal() {
            this.isOpen = false;
            this.isLoading = false;
        },

        async confirmPromote() {
            this.isLoading = true;

            try {
                await apiCall(`/admin/api/users/${this.userId}/promote-seller`, 'POST');
                
                this.closeModal();
                showNotification('User dijadikan Seller!', 'success');

                document.querySelector('[x-data="usersPageData()"]')?.__x?.loadUsers?.();
            } catch (error) {
                showNotification('Gagal mempromosikan user ke seller: ' + error.message, 'error');
            } finally {
                this.isLoading = false;
            }
        }
    };
}

function demoteUserModalData() {
    return {
        isOpen: false,
        isLoading: false,
        userId: null,
        itemName: '',

        init() {
            document.addEventListener('open-demote-user-modal', (e) => {
                const { userId, name } = e.detail;
                this.userId = userId;
                this.itemName = name;
                this.isOpen = true;
            });
        },

        closeModal() {
            this.isOpen = false;
            this.isLoading = false;
        },

        async confirmDemote() {
            this.isLoading = true;

            try {
                await apiCall(`/admin/api/users/${this.userId}/demote`, 'POST');
                
                this.closeModal();
                showNotification('User berhasil diturunkan menjadi user biasa!', 'success');

                document.querySelector('[x-data="usersPageData()"]')?.__x?.loadUsers?.();
            } catch (error) {
                showNotification('Gagal menurunkan user: ' + error.message, 'error');
            } finally {
                this.isLoading = false;
            }
        }
    };
}
</script>
@endsection

