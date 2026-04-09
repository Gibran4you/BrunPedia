<!-- Delete Confirmation Modal Component -->
<div x-data="deleteModalData('{{ $modalId ?? 'deleteModal' }}')">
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
            class="bg-white rounded-lg shadow-xl max-w-sm w-full p-6"
            x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
        >
            <!-- Icon -->
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 mb-4">
                <span class="text-2xl">🗑️</span>
            </div>

            <!-- Title & Message -->
            <h3 class="text-center text-lg font-medium text-gray-900 mb-2">Hapus <span x-text="itemName"></span>?</h3>
            <p class="text-center text-sm text-gray-500 mb-6">
                <span x-text="message"></span>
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

<script>
function deleteModalData(modalId) {
    return {
        isOpen: false,
        isLoading: false,
        itemName: 'Item',
        message: 'Tindakan ini tidak dapat dibatalkan.',
        deleteUrl: '',
        onSuccess: null,

        openModal(itemName, deleteUrl, onSuccess = null) {
            this.itemName = itemName;
            this.deleteUrl = deleteUrl;
            this.onSuccess = onSuccess;
            this.isOpen = true;
        },

        closeModal() {
            this.isOpen = false;
            this.isLoading = false;
            this.itemName = 'Item';
            this.deleteUrl = '';
            this.onSuccess = null;
        },

        async confirmDelete() {
            this.isLoading = true;

            try {
                await apiCall(this.deleteUrl, 'DELETE');
                
                this.closeModal();
                showNotification('Data berhasil dihapus!', 'success');

                if (this.onSuccess) {
                    this.onSuccess();
                }
            } catch (error) {
                showNotification('Gagal menghapus data: ' + error.message, 'error');
            } finally {
                this.isLoading = false;
            }
        }
    };
}
</script>
