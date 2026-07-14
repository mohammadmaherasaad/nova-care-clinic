@extends('layouts.app')
@section('title', 'Doctor Dashboard')

@section('content')

<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-900">Good {{ now()->hour < 12 ? 'morning' : (now()->hour < 17 ? 'afternoon' : 'evening') }}, {{ explode(' ', auth()->user()->name)[0] }}</h2>
    <p class="text-gray-500 text-sm mt-1">Here's your schedule for today</p>
</div>

{{-- Stats --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="stat-card">
        <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0">
            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        </div>
        <div><p class="text-2xl font-bold text-gray-900">{{ $stats['today'] }}</p><p class="text-xs text-gray-500">Today's Appointments</p></div>
    </div>
    <div class="stat-card">
        <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center flex-shrink-0">
            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <div><p class="text-2xl font-bold text-gray-900">{{ $stats['upcoming'] }}</p><p class="text-xs text-gray-500">Upcoming</p></div>
    </div>
    <div class="stat-card">
        <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center flex-shrink-0">
            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <div><p class="text-2xl font-bold text-gray-900">{{ $stats['completed'] }}</p><p class="text-xs text-gray-500">Completed</p></div>
    </div>
    <div class="stat-card">
        <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center flex-shrink-0">
            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
        </div>
        <div><p class="text-2xl font-bold text-gray-900">{{ $stats['total_patients'] }}</p><p class="text-xs text-gray-500">Total Patients</p></div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

    {{-- ══════ Today's Schedule ══════ --}}
    <div class="card">
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center gap-2">
                <h3 class="font-semibold text-gray-900">Today's Schedule</h3>
                @php $waitingCount = $todayAppointments->where('status','checked_in')->count(); @endphp
                @if($waitingCount > 0)
                <span id="waiting-badge"
                      style="display:inline-flex;align-items:center;gap:0.3rem;padding:0.2rem 0.6rem;background:#fef3c7;color:#d97706;border:1px solid #fde68a;border-radius:2rem;font-size:0.72rem;font-weight:700;">
                    <span style="width:0.45rem;height:0.45rem;border-radius:50%;background:#d97706;animation:pulse 1.5s infinite;"></span>
                    {{ $waitingCount }} waiting
                </span>
                @endif
            </div>
            <a href="{{ route('doctor.appointments') }}" class="text-sm text-blue-600 hover:underline">View all</a>
        </div>

        @if($todayAppointments->isEmpty())
            <div class="text-center py-10 text-gray-400">
                <svg class="w-10 h-10 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <p class="text-sm">No appointments today</p>
            </div>
        @else
            <div class="space-y-2" id="today-list">
                @foreach($todayAppointments as $apt)
                @php $isWaiting = $apt->status === 'checked_in'; @endphp
                <div style="display:flex;align-items:center;gap:0.75rem;padding:0.75rem;border-radius:0.875rem;background:{{ $isWaiting ? '#fffbeb' : '#f9fafb' }};border:1.5px solid {{ $isWaiting ? '#fde68a' : '#f3f4f6' }};transition:all 0.2s;">

                    {{-- Time --}}
                    <div style="text-align:center;width:3rem;flex-shrink:0;">
                        <p style="font-size:0.85rem;font-weight:800;color:{{ $isWaiting ? '#d97706' : '#2563eb' }};margin:0;">{{ \Carbon\Carbon::parse($apt->appointment_time)->format('h:i') }}</p>
                        <p style="font-size:0.68rem;color:#9ca3af;margin:0;">{{ \Carbon\Carbon::parse($apt->appointment_time)->format('A') }}</p>
                    </div>

                    {{-- Patient --}}
                    <div style="flex:1;min-width:0;">
                        <div style="display:flex;align-items:center;gap:0.5rem;">
                            <p style="font-size:0.875rem;font-weight:700;color:#111827;margin:0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $apt->patient->name }}</p>
                            @if($isWaiting)
                            <span style="display:inline-flex;align-items:center;gap:0.25rem;padding:0.15rem 0.5rem;background:#fef3c7;color:#d97706;border-radius:2rem;font-size:0.68rem;font-weight:700;white-space:nowrap;flex-shrink:0;">
                                <span style="width:0.4rem;height:0.4rem;border-radius:50%;background:#d97706;animation:pulse 1.5s infinite;display:inline-block;"></span>
                                Waiting
                            </span>
                            @endif
                        </div>
                        <p style="font-size:0.75rem;color:#9ca3af;margin:0.1rem 0 0;">{{ $apt->service?->name ?? 'General' }}</p>
                    </div>

                    {{-- Action --}}
                    @if($isWaiting)
                        <div style="display:flex;align-items:center;gap:0.5rem;flex-shrink:0;">
                            @if($apt->nurseAssessment)
                            <span style="font-size:0.68rem;background:#dcfce7;color:#15803d;border:1px solid #86efac;border-radius:2rem;padding:0.2rem 0.55rem;font-weight:700;white-space:nowrap;">Nurse Ready</span>
                            @endif
                            <a href="{{ route('doctor.appointments.show', $apt) }}"
                               style="display:inline-flex;align-items:center;gap:0.3rem;padding:0.4rem 0.875rem;background:linear-gradient(135deg,#d97706,#f59e0b);color:white;font-size:0.78rem;font-weight:700;border-radius:0.625rem;text-decoration:none;box-shadow:0 2px 8px -2px rgba(217,119,6,0.4);"
                               onmouseover="this.style.opacity='0.88'" onmouseout="this.style.opacity='1'">
                                Start
                                <svg style="width:0.8rem;height:0.8rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </div>
                    @else
                        <span style="display:inline-flex;align-items:center;padding:0.25rem 0.75rem;background:{{ $apt->status==='confirmed' ? '#eff6ff' : '#fafafa' }};color:{{ $apt->status==='confirmed' ? '#1d4ed8' : '#6b7280' }};border:1px solid {{ $apt->status==='confirmed' ? '#bfdbfe' : '#e5e7eb' }};border-radius:2rem;font-size:0.72rem;font-weight:700;flex-shrink:0;">
                            {{ ucfirst($apt->status) }}
                        </span>
                    @endif
                </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- ══════ Upcoming ══════ --}}
    <div class="card">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold text-gray-900">Upcoming</h3>
            <a href="{{ route('doctor.appointments') }}" class="text-sm text-blue-600 hover:underline">View all</a>
        </div>
        @if($upcomingAppointments->isEmpty())
            <div class="text-center py-10 text-gray-400">
                <p class="text-sm">No upcoming appointments</p>
            </div>
        @else
            <div class="space-y-2">
                @foreach($upcomingAppointments as $apt)
                <div style="display:flex;align-items:center;gap:0.75rem;padding:0.75rem;border-radius:0.875rem;background:#f9fafb;border:1.5px solid #f3f4f6;">
                    <div style="width:2.5rem;height:2.5rem;border-radius:0.75rem;background:#dbeafe;display:flex;align-items:center;justify-content:center;font-weight:800;color:#1d4ed8;font-size:0.8rem;flex-shrink:0;">
                        {{ strtoupper(substr($apt->patient->name, 0, 2)) }}
                    </div>
                    <div style="flex:1;min-width:0;">
                        <p style="font-size:0.875rem;font-weight:700;color:#111827;margin:0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $apt->patient->name }}</p>
                        <p style="font-size:0.75rem;color:#9ca3af;margin:0.1rem 0 0;">{{ $apt->appointment_date->format('d M') }} · {{ \Carbon\Carbon::parse($apt->appointment_time)->format('h:i A') }}</p>
                    </div>
                    <a href="{{ route('doctor.appointments.show', $apt) }}"
                       style="font-size:0.78rem;font-weight:600;color:#2563eb;text-decoration:none;flex-shrink:0;"
                       onmouseover="this.style.textDecoration='underline'" onmouseout="this.style.textDecoration='none'">View</a>
                </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

{{-- Pulse animation --}}
<style>
@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.3; }
}
</style>

{{-- Notification polling + sound --}}
<script>
let _notifCount = {{ auth()->user()->unreadNotifications()->count() }};

function playArrivalSound() {
    try {
        const ctx = new (window.AudioContext || window.webkitAudioContext)();
        [0, 150, 300].forEach((delay, i) => {
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();
            osc.connect(gain); gain.connect(ctx.destination);
            osc.frequency.value = [880, 1100, 880][i];
            osc.type = 'sine';
            gain.gain.setValueAtTime(0.25, ctx.currentTime + delay/1000);
            gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + delay/1000 + 0.35);
            osc.start(ctx.currentTime + delay/1000);
            osc.stop(ctx.currentTime + delay/1000 + 0.35);
        });
    } catch(e) {}
}

async function pollNotifications() {
    try {
        const res  = await fetch('{{ route("notifications.unread-count") }}');
        const data = await res.json();
        if (data.count > _notifCount) {
            playArrivalSound();
            _notifCount = data.count;
            // Reload today's list to show new waiting patient
            setTimeout(() => location.reload(), 800);
        }
    } catch(e) {}
}

// Poll every 20 seconds only on doctor dashboard
setInterval(pollNotifications, 20000);
</script>

@endsection
