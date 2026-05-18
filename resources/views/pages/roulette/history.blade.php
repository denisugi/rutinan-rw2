@extends('layouts.app')

@section('title', 'Riwayat Roulette')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="p-6 border-b border-gray-100 flex items-center justify-between">
        <h3 class="font-bold text-gray-800">📜 Riwayat Pengundian Roulette</h3>
        <a href="{{ route('roulette.index') }}" class="text-sm text-blue-600 hover:underline">← Kembali ke Roulette</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600 text-xs uppercase">
                <tr>
                    <th class="px-6 py-4 text-left">#</th>
                    <th class="px-6 py-4 text-left">Pemenang</th>
                    <th class="px-6 py-4 text-left">Acara</th>
                    <th class="px-6 py-4 text-left">Yang Memutar</th>
                    <th class="px-6 py-4 text-left">Waktu</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($history as $h)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-gray-400">{{ $loop->iteration }}</td>
                        <td class="px-6 py-4">
                            <span class="font-medium text-gray-800">🎯 {{ $h->winner->name }}</span>
                        </td>
                        <td class="px-6 py-4 text-gray-600">{{ $h->event->title ?? '-' }}</td>
                        <td class="px-6 py-4 text-gray-500">{{ $h->spunBy->name ?? '-' }}</td>
                        <td class="px-6 py-4 text-gray-400">{{ $h->spun_at->locale('id')->translatedFormat('d M Y, H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-400">Belum ada riwayat undian.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection