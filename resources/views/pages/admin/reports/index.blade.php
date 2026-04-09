@extends('layouts.dashboard')

@section('title', 'Laporan - Brun Pedia Admin')

@section('page-title', '📈 Laporan')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow-md p-6">
        <p class="text-sm text-gray-600 mb-1">Total Penjualan</p>
        <p class="text-3xl font-bold text-blue-600" id="stat-totalRevenue">-</p>
        <p class="text-xs text-gray-500 mt-2">Total pendapatan seluruh waktu</p>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <p class="text-sm text-gray-600 mb-1">Pertumbuhan Bulan Ini</p>
        <p class="text-3xl font-bold text-green-600" id="stat-growth">-</p>
        <p class="text-xs text-gray-500 mt-2">Perbandingan dengan bulan sebelumnya</p>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <p class="text-sm text-gray-600 mb-1">Rata-rata Order</p>
        <p class="text-3xl font-bold text-purple-600" id="stat-averageOrder">-</p>
        <p class="text-xs text-gray-500 mt-2">Rata-rata nilai pesanan</p>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <p class="text-sm text-gray-600 mb-1">Kepuasan Pelanggan</p>
        <p class="text-3xl font-bold text-orange-600" id="stat-customerSatisfaction">-</p>
        <p class="text-xs text-gray-500 mt-2">Nilai rata-rata ulasan (jika tersedia)</p>
    </div>
</div>

<!-- Chart & Recent Orders -->
<div class="bg-white rounded-lg shadow-md p-6 mb-6">
    <h2 class="text-lg font-bold text-gray-900 mb-4">📊 Tren Penjualan</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="h-48 bg-gray-100 rounded-lg p-4 flex flex-col justify-center">
            <p class="text-sm text-gray-600">Pendapatan Bulan Ini</p>
            <p class="text-2xl font-bold text-gray-800" id="stat-currentMonthRevenue">-</p>
            <p class="text-xs text-gray-500 mt-2" id="stat-prevMonthRevenue">Periode sebelumnya: -</p>
        </div>

        <div class="h-48 bg-gray-100 rounded-lg p-4 overflow-auto">
            <h3 class="text-sm font-medium text-gray-700 mb-2">Pesanan Terbaru</h3>
            <div id="recent-orders" class="space-y-2">
                <p class="text-sm text-gray-500">Memuat...</p>
            </div>
        </div>
    </div>
</div>

<!-- Top Products & Categories -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-lg font-bold text-gray-900 mb-4">Top Produk</h2>
        <div id="top-products" class="space-y-3">
            <div class="p-3 bg-gray-50 rounded">
                <p class="text-sm text-gray-600">Memuat...</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-lg font-bold text-gray-900 mb-4">Kategori Populer</h2>
        <div id="top-categories" class="space-y-3">
            <div class="p-3 bg-gray-50 rounded">
                <p class="text-sm text-gray-600">Memuat...</p>
            </div>
        </div>
    </div>
</div>

<!-- Placeholder / Note -->
<div id="reports-note" class="bg-blue-50 border border-blue-200 rounded-lg p-4 mt-8">
    <p class="text-blue-800">
        <strong>ℹ️ Catatan:</strong> Fitur laporan dan analitik sedang dalam pengembangan. Grafik dan statistik akan ditambahkan dalam update berikutnya.
    </p>
</div>

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const endpoint = "{{ url('/admin/api/reports') }}";

    const formatCurrency = (v) => {
        try {
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(v);
        } catch(e) {
            return (v || 0).toString();
        }
    };

    const setText = (id, text) => {
        const el = document.getElementById(id);
        if (el) el.textContent = text;
    };

    const topProductsContainer = document.getElementById('top-products');
    const topCategoriesContainer = document.getElementById('top-categories');
    const recentOrdersContainer = document.getElementById('recent-orders');

    fetch(endpoint, {
        credentials: 'same-origin',
        headers: { 'Accept': 'application/json' }
    })
        .then(async (r) => {
            if (r.status === 401 || r.status === 403) {
                const note = document.getElementById('reports-note');
                if (note) note.textContent = 'Anda perlu login sebagai admin untuk melihat laporan.';
                throw new Error('Unauthorized');
            }

            const contentType = r.headers.get('content-type') || '';
            if (!contentType.includes('application/json')) {
                const text = await r.text().catch(() => null);
                console.error('Unexpected non-JSON response from reports API', text);
                throw new Error('Non-JSON response');
            }

            if (!r.ok) {
                const payload = await r.json().catch(() => null);
                const msg = (payload && payload.error) ? payload.error : 'HTTP ' + r.status;
                throw new Error(msg);
            }

            return r.json();
        })
        .then(data => {
            const stats = data.stats || {};
            setText('stat-totalRevenue', formatCurrency(stats.totalRevenue || 0));
            setText('stat-growth', (stats.growth !== undefined && stats.growth !== null) ? stats.growth + '%' : '-');
            setText('stat-averageOrder', formatCurrency(stats.averageOrder || 0));
            setText('stat-customerSatisfaction', stats.customerSatisfaction ? stats.customerSatisfaction.toFixed(2) + '/5' : '-');
            setText('stat-currentMonthRevenue', formatCurrency(stats.currentMonthRevenue || 0));
            setText('stat-prevMonthRevenue', 'Periode sebelumnya: ' + formatCurrency(stats.prevMonthRevenue || 0));

            // Top products
            topProductsContainer.innerHTML = '';
            if (Array.isArray(data.topProducts) && data.topProducts.length) {
                data.topProducts.forEach(p => {
                    const div = document.createElement('div');
                    div.className = 'flex items-center gap-3 p-3 bg-gray-50 rounded';
                    div.innerHTML = `
                        <img src="${p.cover_image || '/images/no-cover.png'}" class="w-12 h-16 object-cover rounded" alt="${p.title}">
                        <div class="flex-1">
                            <div class="font-medium text-sm">${p.title}</div>
                            <div class="text-xs text-gray-500">${p.sold} terjual</div>
                        </div>
                    `;
                    topProductsContainer.appendChild(div);
                });
            } else {
                topProductsContainer.innerHTML = '<div class="p-3 bg-gray-50 rounded"><p class="text-sm text-gray-600">Tidak ada data produk teratas.</p></div>';
            }

            // Top categories
            topCategoriesContainer.innerHTML = '';
            if (Array.isArray(data.topCategories) && data.topCategories.length) {
                data.topCategories.forEach(c => {
                    const div = document.createElement('div');
                    div.className = 'p-3 bg-gray-50 rounded';
                    div.innerHTML = `<div class="text-sm font-medium">${c.name}</div><div class="text-xs text-gray-500">${c.count} buku</div>`;
                    topCategoriesContainer.appendChild(div);
                });
            } else {
                topCategoriesContainer.innerHTML = '<div class="p-3 bg-gray-50 rounded"><p class="text-sm text-gray-600">Tidak ada data kategori.</p></div>';
            }

            // Recent orders
            recentOrdersContainer.innerHTML = '';
            if (Array.isArray(data.recentOrders) && data.recentOrders.length) {
                data.recentOrders.forEach(o => {
                    const div = document.createElement('div');
                    div.className = 'p-3 bg-gray-50 rounded';
                    div.innerHTML = `<div class="text-sm font-medium">#${o.order_number} — ${o.user || 'Pengguna'}</div><div class="text-xs text-gray-500">${formatCurrency(o.total)} • ${o.status} • ${o.created_at}</div>`;
                    recentOrdersContainer.appendChild(div);
                });
            } else {
                recentOrdersContainer.innerHTML = '<div class="p-3 bg-gray-50 rounded"><p class="text-sm text-gray-600">Tidak ada pesanan terbaru.</p></div>';
            }
        })
        .catch(err => {
            console.error('Reports fetch failed', err);
            const msg = err && err.message ? err.message : 'Gagal memuat data laporan.';
            setText('stat-totalRevenue', '—');
            setText('stat-growth', '—');
            setText('stat-averageOrder', '—');
            setText('stat-customerSatisfaction', '—');
            setText('stat-currentMonthRevenue', '—');
            setText('stat-prevMonthRevenue', '—');
            if (topProductsContainer) topProductsContainer.innerHTML = '<div class="p-3 bg-gray-50 rounded"><p class="text-sm text-gray-600">Gagal memuat data.</p></div>';
            if (topCategoriesContainer) topCategoriesContainer.innerHTML = '<div class="p-3 bg-gray-50 rounded"><p class="text-sm text-gray-600">Gagal memuat data.</p></div>';
            if (recentOrdersContainer) recentOrdersContainer.innerHTML = '<div class="p-3 bg-gray-50 rounded"><p class="text-sm text-gray-600">Gagal memuat data.</p></div>';
            const note = document.getElementById('reports-note');
            if (note) note.textContent = 'Gagal memuat data laporan: ' + msg;
        });
});
</script>
@endsection
@endsection
