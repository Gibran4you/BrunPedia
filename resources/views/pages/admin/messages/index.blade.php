@extends('layouts.dashboard')

@section('title', 'Pesan Masuk - Admin')

@section('page-title', '📥 Pesan Masuk')

@section('content')
<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Pengirim</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Email</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Subjek</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Pesan</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Dikirim</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($messages as $m)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 text-sm font-semibold text-gray-900">{{ $m->name }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $m->email }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $m->subject ?? '-' }}</td>
                    <td class="px-6 py-4 text-sm text-gray-900">{{ 
                        Str::limit(strip_tags($m->message), 120)
                    }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $m->created_at->format('Y-m-d H:i') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="p-6 border-t border-gray-200">
        {{ $messages->links() }}
    </div>
</div>
@endsection
