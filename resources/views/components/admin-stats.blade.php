<!-- Admin Statistics Cards Component -->
@if(isset($totalBooks) || isset($totalUsers) || isset($totalOrders))
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    @if(isset($totalBooks))
        <a href="{{ route('admin.books.index') }}" class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition cursor-pointer">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm mb-1">📚 Total Buku</p>
                    <p class="text-3xl font-bold text-blue-600">{{ $totalBooks }}</p>
                </div>
                <div class="text-5xl opacity-20">📚</div>
            </div>
        </a>
    @endif

    @if(isset($totalCategories))
        <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm mb-1">🏷️ Kategori</p>
                    <p class="text-3xl font-bold text-purple-600">{{ $totalCategories }}</p>
                </div>
                <div class="text-5xl opacity-20">🏷️</div>
            </div>
        </div>
    @endif

    @if(isset($totalUsers))
        <a href="{{ route('admin.users.index') }}" class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition cursor-pointer">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm mb-1">👥 Total User</p>
                    <p class="text-3xl font-bold text-orange-600">{{ $totalUsers }}</p>
                </div>
                <div class="text-5xl opacity-20">👥</div>
            </div>
        </a>
    @endif

    @if(isset($totalOrders))
        <a href="{{ route('admin.orders.index') }}" class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition cursor-pointer">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm mb-1">📦 Total Order</p>
                    <p class="text-3xl font-bold text-green-600">{{ $totalOrders }}</p>
                </div>
                <div class="text-5xl opacity-20">📦</div>
            </div>
        </a>
    @endif

    @if(isset($totalSellers))
        <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm mb-1">🎯 Total Seller</p>
                    <p class="text-3xl font-bold text-amber-600">{{ $totalSellers }}</p>
                </div>
                <div class="text-5xl opacity-20">🎯</div>
            </div>
        </div>
    @endif

    @if(isset($totalRevenue))
        <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm mb-1">💰 Revenue</p>
                    <p class="text-2xl font-bold text-red-600">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
                </div>
                <div class="text-5xl opacity-20">💰</div>
            </div>
        </div>
    @endif
</div>
@endif
