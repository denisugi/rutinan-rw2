@extends('layouts.app')

@section('title', 'Roulette Undian')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- LEFT: Roulette Wheel --}}
    <div class="lg:col-span-2">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="text-center mb-6">
                <h3 class="text-xl font-bold text-gray-800">🎡 Roulette Pengundian</h3>
                <p class="text-sm text-gray-500 mt-1">Putar kusen untuk memilih penyelenggara acara berikutnya!</p>
            </div>

            {{-- Wheel --}}
            <div class="relative flex flex-col items-center">
                <div class="relative">
                    <canvas id="rouletteWheel" width="400" height="400" class="mx-auto"></canvas>
                    <div id="pointer" class="absolute top-0 left-1/2 -translate-x-1/2 -translate-y-2" style="z-index:10;">
                        <div class="w-0 h-0 border-l-[14px] border-r-[14px] border-t-[28px] border-l-transparent border-r-transparent border-t-red-500 mx-auto"></div>
                    </div>
                </div>

                {{-- Spin Button --}}
                <button id="spinBtn" onclick="spinWheel()" class="mt-6 bg-gradient-to-r from-red-500 to-orange-500 hover:from-red-600 hover:to-orange-600 text-white font-bold text-lg px-12 py-4 rounded-full shadow-lg transition transform hover:scale-105 active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed">
                    🎲 PUTAR SEKARANG!
                </button>
            </div>

            {{-- Confetti Canvas --}}
            <canvas id="confettiCanvas" class="hidden fixed inset-0 z-50 pointer-events-none"></canvas>

            {{-- Result Modal --}}
            <div id="resultModal" class="hidden fixed inset-0 bg-black/60 z-50 flex items-center justify-center">
                <div class="bg-white rounded-3xl p-8 w-full max-w-sm text-center shadow-2xl">
                    <div class="text-6xl mb-4">🎉</div>
                    <p class="text-sm text-gray-500 uppercase tracking-wide">Penyelenggara Terpilih</p>
                    <p id="winnerName" class="text-3xl font-extrabold text-gray-800 mt-2 mb-6">-</p>
                    <button onclick="document.getElementById('resultModal').classList.add('hidden')" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-full font-bold transition">
                        Alhamdulillah! ✅
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- RIGHT: Controls + History --}}
    <div class="space-y-6">

        {{-- Spin Controls --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h3 class="font-bold text-gray-800 mb-4">⚙️ Pengaturan Undian</h3>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Acara</label>
                    <select id="eventSelect" class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                        @forelse($events as $event)
                            <option value="{{ $event->id }}">{{ $event->title }} — {{ $event->event_date->format('d/m/Y') }}</option>
                        @empty
                            <option disabled>Belum ada acara. Tambah di menu Acara.</option>
                        @endforelse
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Yang Memutar</label>
                    <select id="spunBy" class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                        @forelse($residents as $resident)
                            <option value="{{ $resident->id }}">{{ $resident->name }}</option>
                        @empty
                            <option disabled>Belum ada warga</option>
                        @endforelse
                    </select>
                </div>
            </div>
        </div>

        {{-- Participants --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h3 class="font-bold text-gray-800 mb-3">👥 Yang Bisa Diundi ({{ $residents->count() }})</h3>
            <div class="flex flex-wrap gap-2 max-h-40 overflow-y-auto">
                @forelse($residents as $resident)
                    <span class="px-3 py-1 bg-blue-50 text-blue-700 text-xs rounded-full font-medium">{{ $resident->name }}</span>
                @empty
                    <p class="text-gray-400 text-sm">Belum ada warga aktif.</p>
                @endforelse
            </div>
        </div>

        {{-- Recent Winners --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between mb-3">
                <h3 class="font-bold text-gray-800">🏆 Pemenang Terakhir</h3>
                <a href="{{ route('roulette.history') }}" class="text-xs text-blue-600 hover:underline">Lihat semua →</a>
            </div>
            <div class="space-y-3">
                @forelse($history as $h)
                    <div class="flex items-center gap-3 py-2 border-b border-gray-50 last:border-0">
                        <span class="text-xl">🎯</span>
                        <div>
                            <p class="font-medium text-gray-800 text-sm">{{ $h->winner->name }}</p>
                            <p class="text-xs text-gray-400">{{ $h->event->title ?? 'Event' }} • {{ $h->spun_at->locale('id')->diffForHumans() }}</p>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-400 text-sm text-center py-2">Belum ada yang diundi.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
const residents = @json($residents);
const colors = ['#3B82F6','#EF4444','#10B981','#F59E0B','#8B5CF6','#EC4899','#06B6D4','#F97316'];
let currentRotation = 0;
let isSpinning = false;

function drawWheel() {
    const canvas = document.getElementById('rouletteWheel');
    const ctx = canvas.getContext('2d');
    const centerX = canvas.width / 2;
    const centerY = canvas.height / 2;
    const radius = Math.min(centerX, centerY) - 10;
    const sliceAngle = (2 * Math.PI) / residents.length;

    ctx.clearRect(0, 0, canvas.width, canvas.height);

    residents.forEach((resident, i) => {
        const startAngle = i * sliceAngle + currentRotation;
        const endAngle = startAngle + sliceAngle;

        // Slice
        ctx.beginPath();
        ctx.moveTo(centerX, centerY);
        ctx.arc(centerX, centerY, radius, startAngle, endAngle);
        ctx.closePath();
        ctx.fillStyle = colors[i % colors.length];
        ctx.fill();
        ctx.strokeStyle = '#fff';
        ctx.lineWidth = 3;
        ctx.stroke();

        // Text
        ctx.save();
        ctx.translate(centerX, centerY);
        ctx.rotate(startAngle + sliceAngle / 2);
        ctx.textAlign = 'right';
        ctx.fillStyle = '#fff';
        ctx.font = 'bold 11px Poppins, sans-serif';
        ctx.shadowColor = 'rgba(0,0,0,0.3)';
        ctx.shadowBlur = 3;
        const name = resident.name.length > 12 ? resident.name.substring(0, 11) + '…' : resident.name;
        ctx.fillText(name, radius - 15, 4);
        ctx.restore();
    });

    // Center circle
    ctx.beginPath();
    ctx.arc(centerX, centerY, 30, 0, 2 * Math.PI);
    ctx.fillStyle = '#1e3a5f';
    ctx.fill();
    ctx.strokeStyle = '#fff';
    ctx.lineWidth = 4;
    ctx.stroke();

    ctx.fillStyle = '#fff';
    ctx.font = 'bold 12px Poppins, sans-serif';
    ctx.textAlign = 'center';
    ctx.textBaseline = 'middle';
    ctx.fillText('RW2', centerX, centerY);
}

function spinWheel() {
    if (isSpinning || residents.length === 0) return;
    if ($('#eventSelect option').length === 0) { alert('Tambah acara dulu!'); return; }

    isSpinning = true;
    document.getElementById('spinBtn').disabled = true;

    const eventId = document.getElementById('eventSelect').value;
    const spunBy = document.getElementById('spunBy').value;

    // Animate
    const totalRotation = 5 * 2 * Math.PI + Math.random() * 2 * Math.PI;
    const duration = 5000;
    const startTime = performance.now();

    function animate(currentTime) {
        const elapsed = currentTime - startTime;
        const progress = Math.min(elapsed / duration, 1);
        // Easing: ease-out cubic
        const eased = 1 - Math.pow(1 - progress, 3);
        currentRotation = totalRotation * eased;
        drawWheel();

        if (progress < 1) {
            requestAnimationFrame(animate);
        } else {
            // Final rotation complete - determine winner
            const sliceAngle = (2 * Math.PI) / residents.length;
            const normalizedRotation = ((currentRotation % (2 * Math.PI)) + 2 * Math.PI) % (2 * Math.PI);
            // Pointer at top (3π/2), find winner
            const winnerIndex = Math.floor(((2 * Math.PI - normalizedRotation + sliceAngle / 2) % (2 * Math.PI)) / sliceAngle);
            const winner = residents[winnerIndex % residents.length];

            showConfetti();
            showResult(winner);

            // Save to server
            fetch('/roulette/spin', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: JSON.stringify({ event_id: eventId, spun_by: spunBy })
            }).then(r => r.json()).then(data => {
                console.log('Saved:', data);
            });

            isSpinning = false;
            document.getElementById('spinBtn').disabled = false;
        }
    }

    requestAnimationFrame(animate);
}

function showResult(winner) {
    document.getElementById('winnerName').textContent = winner.name;
    document.getElementById('resultModal').classList.remove('hidden');
}

function showConfetti() {
    const canvas = document.getElementById('confettiCanvas');
    canvas.classList.remove('hidden');
    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;
    const ctx = canvas.getContext('2d');
    const pieces = [];
    for (let i = 0; i < 150; i++) {
        pieces.push({
            x: Math.random() * canvas.width,
            y: Math.random() * canvas.height - canvas.height,
            w: Math.random() * 10 + 5,
            h: Math.random() * 6 + 4,
            color: ['#3B82F6','#EF4444','#10B981','#F59E0B','#8B5CF6','#EC4899'][Math.floor(Math.random() * 6)],
            speed: Math.random() * 4 + 2,
            angle: Math.random() * Math.PI * 2,
            spin: (Math.random() - 0.5) * 0.2
        });
    }

    let frame = 0;
    function draw() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        pieces.forEach(p => {
            ctx.save();
            ctx.translate(p.x, p.y);
            ctx.rotate(p.angle);
            ctx.fillStyle = p.color;
            ctx.fillRect(-p.w/2, -p.h/2, p.w, p.h);
            ctx.restore();
            p.y += p.speed;
            p.x += Math.sin(p.angle) * 0.5;
            p.angle += p.spin;
        });
        frame++;
        if (frame < 120) {
            requestAnimationFrame(draw);
        } else {
            canvas.classList.add('hidden');
        }
    }
    draw();
}

// Init
drawWheel();
</script>
@endsection