@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-6">

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-2xl p-6 shadow-sm card-hover border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total Warga</p>
                    <p class="text-3xl font-extrabold text-gray-800">{{ $totalResidents }}</p>
                </div>
                <span class="text-4xl">👥</span>
            </div>
        </div>
        <div class="bg-white rounded-2xl p-6 shadow-sm card-hover border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Warga Aktif</p>
                    <p class="text-3xl font-extrabold text-green-600">{{ $activeResidents }}</p>
                </div>
                <span class="text-4xl">✅</span>
            </div>
        </div>
        <div class="bg-white rounded-2xl p-6 shadow-sm card-hover border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Acara Mendatang</p>
                    <p class="text-3xl font-extrabold text-blue-600">{{ $upcomingEvents }}</p>
                </div>
                <span class="text-4xl">📅</span>
            </div>
        </div>
        <div class="bg-white rounded-2xl p-6 shadow-sm card-hover border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Selesai</p>
                    <p class="text-3xl font-extrabold text-purple-600">{{ $completedEvents }}</p>
                </div>
                <span class="text-4xl">🎉</span>
            </div>
        </div>
    </div>

    {{-- Info Banner --}}
    <div class="gradient-bg rounded-2xl p-6 text-white">
        <h3 class="text-lg font-bold mb-1">📌 Rutinan Kamis Malam</h3>
        <p class="text-white/80 text-sm">RW 2 Pucanglaban — Rotasi penyelenggara via roulette setiap minggunya!</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Recent Events --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100">
                <h3 class="font-bold text-gray-800">📅 Acara Terbaru</h3>
            </div>
            <div class="p-6">
                @if($recentEvents->isEmpty())
                    <p class="text-gray-400 text-sm text-center py-4">Belum ada acara.</p>
                @else
                    <div class="space-y-4">
                        @foreach($recentEvents as $event)
                            <div class="flex items-center justify-between py-3 border-b border-gray-50 last:border-0">
                                <div>
                                    <p class="font-medium text-gray-800">{{ $event->title }}</p>
                                    <p class="text-xs text-gray-500">{{ $event->event_date->locale('id')->translatedFormat('d M Y') }} • {{ $event->location ?? '-' }}</p>
                                </div>
                                <span class="px-3 py-1 text-xs rounded-full font-medium
                                    @if($event->status === 'completed') bg-green-100 text-green-700
                                    @elseif($event->status === 'cancelled') bg-red-100 text-red-700
                                    @else bg-blue-100 text-blue-700
                                    @endif">
                                    {{ ucfirst($event->status) }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        {{-- Recent Winners --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100">
                <h3 class="font-bold text-gray-800">🏆 Pemenang Roulette Terakhir</h3>
            </div>
            <div class="p-6">
                @if($recentWinners->isEmpty())
                    <p class="text-gray-400 text-sm text-center py-4">Belum ada pemenang.</p>
                @else
                    <div class="space-y-4">
                        @foreach($recentWinners as $h)
                            <div class="flex items-center gap-4 py-3 border-b border-gray-50 last:border-0">
                                <span class="text-2xl">🎯</span>
                                <div>
                                    <p class="font-medium text-gray-800">{{ $h->winner->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $h->event->title ?? 'Event' }} • {{ $h->spun_at->locale('id')->diffForHumans() }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection