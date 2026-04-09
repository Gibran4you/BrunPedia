<!-- Form Modal Component with Alpine.js -->
<div x-data="formModalData('{{ $modalId ?? 'formModal' }}')">
    <!-- Backdrop -->
    <div 
        x-show="isOpen"
        @click="closeModal()"
        class="fixed inset-0 bg-black/50 transition-opacity z-40"
    ></div>

    <!-- Modal -->
    <div 
        x-show="isOpen"
        class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4"
    >
        <div 
            @click.stop
            class="bg-white rounded-lg shadow-xl max-w-lg w-full"
            x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
        >
            <!-- Header -->
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-900">
                    <span x-text="isEditing ? '✏️ Edit ' + itemName : '➕ Tambah ' + itemName"></span>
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
                <!-- Dynamic form fields -->
                {{ $slot }}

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

<script>
function formModalData(modalId) {
    return {
        isOpen: false,
        isLoading: false,
        isEditing: false,
        itemName: 'Item',
        formData: {},
        errors: [],
        submitUrl: '',
        onSuccess: null,

        openModal() {
            this.isOpen = true;
            this.errors = [];
        },

        closeModal() {
            this.isOpen = false;
            this.isLoading = false;
            this.isEditing = false;
            this.formData = {};
            this.errors = [];
        },

        async submitForm() {
            this.isLoading = true;
            this.errors = [];

            try {
                const response = await apiCall(
                    this.submitUrl,
                    this.isEditing ? 'PUT' : 'POST',
                    this.formData
                );

                this.closeModal();
                showNotification(
                    this.isEditing ? 'Data berhasil diperbarui!' : 'Data berhasil ditambahkan!',
                    'success'
                );

                if (this.onSuccess) {
                    this.onSuccess(response);
                }
            } catch (error) {
                this.errors = [error.message || 'Terjadi kesalahan saat menyimpan data'];
                showNotification('Terjadi kesalahan!', 'error');
            } finally {
                this.isLoading = false;
            }
        }
    };
}
</script>
