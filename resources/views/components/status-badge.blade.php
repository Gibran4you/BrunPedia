@props(['status', 'type' => 'order'])

@php
    $statusConfig = [
        'order' => [
            'pending' => ['bg' => 'bg-yellow-100', 'text' => 'text-yellow-800', 'icon' => '⏳', 'label' => 'Menunggu'],
            'processing' => ['bg' => 'bg-blue-100', 'text' => 'text-blue-800', 'icon' => '🔄', 'label' => 'Diproses'],
            'shipped' => ['bg' => 'bg-purple-100', 'text' => 'text-purple-800', 'icon' => '📦', 'label' => 'Dikirim'],
            'delivered' => ['bg' => 'bg-emerald-100', 'text' => 'text-emerald-800', 'icon' => '✅', 'label' => 'Terima'],
            'cancelled' => ['bg' => 'bg-red-100', 'text' => 'text-red-800', 'icon' => '❌', 'label' => 'Dibatalkan'],
            'pending_verification' => ['bg' => 'bg-orange-100', 'text' => 'text-orange-800', 'icon' => '⏳', 'label' => 'Verifikasi'],
            'pending_delivery' => ['bg' => 'bg-blue-100', 'text' => 'text-blue-800', 'icon' => '📦', 'label' => 'Pengiriman'],
        ],
        'payment' => [
            'pending' => ['bg' => 'bg-yellow-100', 'text' => 'text-yellow-800', 'icon' => '⏳', 'label' => 'Menunggu'],
            'pending_verification' => ['bg' => 'bg-orange-100', 'text' => 'text-orange-800', 'icon' => '⏳', 'label' => 'Verifikasi'],
            'paid' => ['bg' => 'bg-emerald-100', 'text' => 'text-emerald-800', 'icon' => '✅', 'label' => 'Terbayar'],
            'pending_delivery' => ['bg' => 'bg-blue-100', 'text' => 'text-blue-800', 'icon' => '🚚', 'label' => 'Pengiriman'],
            'failed' => ['bg' => 'bg-red-100', 'text' => 'text-red-800', 'icon' => '❌', 'label' => 'Gagal'],
        ],
    ];

    $config = $statusConfig[$type][$status] ?? $statusConfig[$type]['pending'];
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-2 px-4 py-2 rounded-full text-sm font-bold {$config['bg']} {$config['text']}"]) }}>
    <span>{{ $config['icon'] }}</span>
    <span>{{ $config['label'] }}</span>
</span>
