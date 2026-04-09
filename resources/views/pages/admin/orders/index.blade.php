@extends('layouts.dashboard')

@section('title', 'Manajemen Order - Admin')

@section('page-title', 'Manajemen Order')

@section('content')
    <div x-data="ordersPageData()" @load="loadOrders()">
        <!-- Header -->
        <h1 class="text-2xl font-bold text-gray-900 mb-6">📦 Daftar Pesanan</h1>

        <!-- Filter Bar -->
        <div class="bg-white rounded-lg shadow-md p-4 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <input 
                    type="text" 
                    placeholder="Cari ID atau nama user..." 
                    x-model="searchQuery"
                    @input.debounce="searchOrders()"
                    class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
                <select 
                    x-model="selectedStatus"
                    @change="searchOrders()"
                    class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
                    <option value="">Semua Status</option>
                    <option value="pending">Pending</option>
                    <option value="completed">Completed</option>
                    <option value="cancelled">Cancelled</option>
                </select>
                <button 
                    @click="searchOrders()"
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

        <!-- Orders Table -->
        <div x-show="!isLoading" class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">ID Order</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">User</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Total</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Item</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Status</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Tanggal</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <template x-for="order in orders" :key="order.id">
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 text-sm font-mono text-gray-600" x-text="'#' + order.id"></td>
                                <td class="px-6 py-4 text-sm font-semibold text-gray-900" x-text="order.user?.name || 'N/A'"></td>
                                <td class="px-6 py-4 text-sm font-bold text-gray-900" x-text="'Rp ' + formatCurrency(order.total_price)"></td>
                                <td class="px-6 py-4 text-sm text-gray-600" x-text="(order.items?.length || 0) + ' item'"></td>
                                <td class="px-6 py-4 text-sm">
                                    <span 
                                        class="inline-block px-3 py-1 rounded-full text-xs font-bold"
                                        :class="order.status === 'completed' ? 'bg-green-100 text-green-800' : (order.status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800')"
                                        x-text="order.status ? order.status.charAt(0).toUpperCase() + order.status.slice(1) : 'Unknown'"
                                    ></span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600" x-text="new Date(order.created_at).toLocaleDateString('id-ID')"></td>
                                <td class="px-6 py-4 text-sm space-x-2">
                                    <button 
                                        @click="viewOrder(order.id)"
                                        class="text-blue-600 hover:text-blue-700 font-semibold transition"
                                    >
                                        👁️ Lihat
                                    </button>
                                    <button 
                                        @click="editStatus(order.id, order.status)"
                                        class="text-purple-600 hover:text-purple-700 font-semibold transition"
                                    >
                                        ✏️ Edit
                                    </button>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>

                <!-- Empty State -->
                <div x-show="orders.length === 0" class="px-6 py-8 text-center text-gray-500">
                    📦 Tidak ada order yang ditemukan.
                </div>
            </div>

            <!-- Pagination Info -->
            <div class="p-6 border-t border-gray-200">
                <p class="text-sm text-gray-600 text-center">
                    Menampilkan <span x-text="orders.length"></span> dari total data
                </p>
            </div>
        </div>

        <!-- View Order Modal -->
        <div x-data="viewOrderModalData()" x-show="isOpen" @click="$event.target === $el && closeModal()">
            <!-- Backdrop -->
            <div class="fixed inset-0 bg-black/50 z-40"></div>

            <!-- Modal -->
            <div class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4">
                <div 
                    @click.stop
                    class="bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-96 overflow-y-auto"
                    x-transition:enter="ease-out duration-300"
                    x-transition:enter-start="opacity-0 scale-95"
                    x-transition:enter-end="opacity-100 scale-100"
                >
                    <!-- Header -->
                    <div class="sticky top-0 px-6 py-4 border-b border-gray-200 bg-white flex justify-between items-center">
                        <h3 class="text-lg font-semibold text-gray-900">👁️ Detail Order</h3>
                        <button 
                            @click="closeModal()"
                            class="text-gray-400 hover:text-gray-600"
                        >
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>

                    <!-- Content -->
                    <div class="p-6 space-y-4">
                        <!-- Order Info -->
                        <div class="bg-gray-50 rounded-lg p-4 space-y-2">
                            <p class="text-sm"><span class="font-bold text-gray-700">Order ID:</span> <span x-text="'#' + (orderDetail?.id || '')"></span></p>
                            <p class="text-sm"><span class="font-bold text-gray-700">User:</span> <span x-text="orderDetail?.user?.name || 'N/A'"></span></p>
                            <p class="text-sm"><span class="font-bold text-gray-700">Email:</span> <span x-text="orderDetail?.user?.email || 'N/A'"></span></p>
                            <p class="text-sm"><span class="font-bold text-gray-700">Status:</span> 
                                <span 
                                    class="inline-block px-2 py-1 rounded text-xs font-bold"
                                    :class="orderDetail?.status === 'completed' ? 'bg-green-100 text-green-800' : (orderDetail?.status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800')"
                                    x-text="orderDetail?.status ? orderDetail.status.charAt(0).toUpperCase() + orderDetail.status.slice(1) : 'Unknown'"
                                ></span>
                            </p>
                            <p class="text-sm"><span class="font-bold text-gray-700">Tanggal:</span> <span x-text="new Date(orderDetail?.created_at).toLocaleDateString('id-ID')"></span></p>
                        </div>

                        <!-- Items -->
                        <div>
                            <h4 class="font-bold text-gray-900 mb-2">📚 Item yang Dipesan:</h4>
                            <div class="space-y-2">
                                <template x-for="item in orderDetail?.items || []" :key="item.id">
                                    <div class="bg-gray-50 rounded-lg p-3 flex justify-between items-center">
                                        <div>
                                            <p class="font-semibold text-gray-900" x-text="item.book?.title || item.product_name || 'Item Unknown'"></p>
                                            <p class="text-xs text-gray-600" x-text="'Rp ' + formatCurrency(item.price)"></p>
                                        </div>
                                        <p class="text-sm font-bold text-gray-900" x-text="'x' + item.quantity"></p>
                                    </div>
                                </template>
                            </div>
                        </div>

                        <!-- Total -->
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                            <p class="text-lg font-bold text-gray-900">Total: <span x-text="'Rp ' + formatCurrency(orderDetail?.total_price || 0)" class="text-blue-600"></span></p>
                        </div>

                        <!-- Close Button -->
                        <button 
                            @click="closeModal()"
                            class="w-full px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg font-medium transition"
                        >
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Status Modal -->
        <div x-data="editStatusModalData()" x-show="isOpen" @click="$event.target === $el && closeModal()">
            <!-- Backdrop -->
            <div class="fixed inset-0 bg-black/50 z-40"></div>

            <!-- Modal -->
            <div class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4">
                <div 
                    @click.stop
                    class="bg-white rounded-lg shadow-xl max-w-sm w-full"
                    x-transition:enter="ease-out duration-300"
                    x-transition:enter-start="opacity-0 scale-95"
                    x-transition:enter-end="opacity-100 scale-100"
                >
                    <!-- Header -->
                    <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                        <h3 class="text-lg font-semibold text-gray-900">✏️ Ubah Status</h3>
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
                        <!-- Status Select -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Status Baru *</label>
                            <select 
                                x-model="formData.status"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                            >
                                <option value="pending">Pending</option>
                                <option value="completed">Completed</option>
                                <option value="cancelled">Cancelled</option>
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
    </div>
@endsection

@section('scripts')
<script>
function ordersPageData() {
    return {
        orders: [],
        isLoading: false,
        searchQuery: '',
        selectedStatus: '',

        async loadOrders() {
            await this.searchOrders();
        },

        async searchOrders() {
            this.isLoading = true;
            try {
                const response = await apiCall('/admin/api/orders/search', 'POST', {
                    q: this.searchQuery,
                    status: this.selectedStatus
                });
                this.orders = response.data || [];
            } catch (error) {
                showNotification('Gagal memuat data order', 'error');
            } finally {
                this.isLoading = false;
            }
        },

        resetSearch() {
            this.searchQuery = '';
            this.selectedStatus = '';
            this.loadOrders();
        },

        formatCurrency(value) {
            return new Intl.NumberFormat('id-ID').format(value);
        },

        viewOrder(orderId) {
            document.dispatchEvent(new CustomEvent('open-view-order-modal', {
                detail: { orderId }
            }));
        },

        editStatus(orderId, status) {
            document.dispatchEvent(new CustomEvent('open-edit-status-modal', {
                detail: { orderId, status }
            }));
        }
    };
}

function viewOrderModalData() {
    return {
        isOpen: false,
        isLoading: false,
        orderId: null,
        orderDetail: null,

        init() {
            document.addEventListener('open-view-order-modal', async (e) => {
                const { orderId } = e.detail;
                this.orderId = orderId;
                this.isLoading = true;
                
                try {
                    const response = await apiCall(`/admin/api/orders/${orderId}`, 'GET');
                    this.orderDetail = response;
                    this.isOpen = true;
                } catch (error) {
                    showNotification('Gagal memuat detail order', 'error');
                } finally {
                    this.isLoading = false;
                }
            });
        },

        closeModal() {
            this.isOpen = false;
            this.orderId = null;
            this.orderDetail = null;
        },

        formatCurrency(value) {
            return new Intl.NumberFormat('id-ID').format(value);
        }
    };
}

function editStatusModalData() {
    return {
        isOpen: false,
        isLoading: false,
        orderId: null,
        formData: { status: '' },
        errors: [],

        init() {
            document.addEventListener('open-edit-status-modal', (e) => {
                const { orderId, status } = e.detail;
                this.orderId = orderId;
                this.formData.status = status;
                this.errors = [];
                this.isOpen = true;
            });
        },

        closeModal() {
            this.isOpen = false;
            this.isLoading = false;
            this.orderId = null;
            this.formData = { status: '' };
            this.errors = [];
        },

        async submitForm() {
            this.isLoading = true;
            this.errors = [];

            try {
                await apiCall(`/admin/api/orders/${this.orderId}`, 'PUT', this.formData);

                this.closeModal();
                showNotification('Status order berhasil diperbarui!', 'success');

                document.querySelector('[x-data="ordersPageData()"]')?.__x?.loadOrders?.();
            } catch (error) {
                this.errors = [error.message || 'Terjadi kesalahan'];
                showNotification('Gagal memperbarui status', 'error');
            } finally {
                this.isLoading = false;
            }
        }
    };
}
</script>
@endsection

