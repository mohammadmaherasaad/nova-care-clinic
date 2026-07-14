@extends('layouts.app')
@section('title', 'My Appointments')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-2xl font-bold text-gray-900">My Appointments</h2>
        <p class="text-gray-500 text-sm mt-1">View and manage your scheduled appointments</p>
    </div>
    @if($blockedUntil)
        <span class="btn-primary opacity-50 cursor-not-allowed pointer-events-none select-none">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Book Appointment
        </span>
    @else
        <a href="{{ route('patient.doctors') }}" class="btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Book Appointment
        </a>
    @endif
</div>

{{-- Booking block countdown --}}
@if($blockedUntil)
<div class="mb-4 flex items-center gap-3 p-4 bg-red-50 border border-red-200 rounded-xl">
    <svg class="w-5 h-5 text-red-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
    </svg>
    <div class="flex-1">
        <p class="text-sm font-semibold text-red-800">Booking temporarily blocked due to multiple cancellations.</p>
        <p class="text-sm text-red-700 mt-0.5">
            You can book again in <span id="block-countdown" class="font-bold tabular-nums"></span>
        </p>
    </div>
</div>
@endif

@if($appointments->isEmpty())
    <div class="card text-center py-16">
        <div class="w-16 h-16 bg-blue-50 rounded-2xl flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        </div>
        <h3 class="text-lg font-semibold text-gray-900 mb-2">No appointments yet</h3>
        <p class="text-gray-500 text-sm mb-6">Book your first appointment with one of our specialists</p>
        <a href="{{ route('patient.doctors') }}" class="btn-primary">Find a Doctor</a>
    </div>
@else
    <div class="space-y-4">
        @foreach($appointments as $appointment)
        @php
            $colors = ['pending'=>'yellow','confirmed'=>'blue','completed'=>'green','cancelled'=>'red','checked_in'=>'green','pending_reassignment'=>'purple'];
            $isPendingReassignment = $appointment->status === 'pending_reassignment';
        @endphp

        {{-- Reassignment card — prominent --}}
        @if($isPendingReassignment)
        <div class="card border-2 border-purple-200 bg-purple-50">
            <div class="flex items-start gap-4 mb-4">
                <div class="w-10 h-10 bg-purple-100 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                </div>
                <div class="flex-1">
                    <p class="font-bold text-purple-800 text-sm">Appointment Reassigned — Your Approval Required</p>
                    <p class="text-xs text-purple-600 mt-0.5">
                        Original doctor: <span class="font-semibold">{{ $appointment->reassignedFromDoctor?->name ?? '—' }}</span>
                        @if($appointment->reassignment_reason)
                            &nbsp;·&nbsp; Reason: <span class="italic">{{ $appointment->reassignment_reason }}</span>
                        @endif
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-4 mb-4">
                <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center font-semibold text-purple-700 border border-purple-200 flex-shrink-0">
                    {{ strtoupper(substr($appointment->doctor->name, 0, 2)) }}
                </div>
                <div class="flex-1">
                    <p class="font-semibold text-gray-900">New Doctor: {{ $appointment->doctor->name }}</p>
                    <p class="text-sm text-purple-600">{{ $appointment->doctor->doctorProfile?->specialty }}</p>
                    <p class="text-xs text-gray-500">{{ $appointment->appointment_date->format('d M Y') }} at {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A') }}</p>
                </div>
            </div>
            <div class="flex gap-3">
                <form method="POST" action="{{ route('patient.appointments.accept-reassignment', $appointment) }}">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn-success text-sm">✓ Accept New Doctor</button>
                </form>
                <form method="POST" action="{{ route('patient.appointments.reject-reassignment', $appointment) }}"
                      onsubmit="return confirm('Reject this reassignment?')">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn-danger text-sm">✗ Reject</button>
                </form>
            </div>
        </div>

        @else
        <div class="card flex flex-col md:flex-row md:items-center gap-4 hover:shadow-md transition-shadow">
            <div class="flex items-center gap-4 flex-1">
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center font-semibold text-blue-700 flex-shrink-0">
                    {{ strtoupper(substr($appointment->doctor->name, 0, 2)) }}
                </div>
                <div>
                    <p class="font-semibold text-gray-900">{{ $appointment->doctor->name }}</p>
                    <p class="text-sm text-blue-600">{{ $appointment->doctor->doctorProfile?->specialty }}</p>
                    @if($appointment->service)
                        <p class="text-xs text-gray-500 mt-0.5">{{ $appointment->service->name }}</p>
                    @endif
                </div>
            </div>
            <div class="flex items-center gap-6 text-sm">
                <div class="text-center">
                    <p class="font-semibold text-gray-900">{{ $appointment->appointment_date->format('d M Y') }}</p>
                    <p class="text-gray-500">{{ \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A') }}</p>
                </div>
                <div class="text-right">
                    <span class="badge-{{ $colors[$appointment->status] ?? 'gray' }} capitalize">{{ str_replace('_',' ',$appointment->status) }}</span>
                    @if($appointment->status === 'cancelled' && $appointment->cancellation_reason)
                        <p class="text-xs text-gray-400 mt-1 max-w-40">{{ $appointment->cancellation_reason }}</p>
                    @endif
                </div>
            </div>
            @if($appointment->status === 'confirmed' && ($appointment->appointment_date->isToday() || $appointment->appointment_date->isFuture()))
                <form method="POST" action="{{ route('patient.appointments.cancel', $appointment) }}"
                      onsubmit="return confirm('Cancel this appointment?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-danger text-xs">Cancel</button>
                </form>
            @endif
        </div>
        @endif

        @endforeach
    </div>
    <div class="mt-6">{{ $appointments->links() }}</div>
@endif

@if($blockedUntil)
<script>
    const unblockAt = new Date('{{ $blockedUntil->toIso8601String() }}');

    function updateCountdown() {
        const el = document.getElementById('block-countdown');
        if (!el) return;

        const diff = Math.floor((unblockAt - Date.now()) / 1000);

        if (diff <= 0) {
            el.closest('.mb-4').remove();
            return;
        }

        const hours = Math.floor(diff / 3600);
        const mins  = Math.floor((diff % 3600) / 60);
        const secs  = diff % 60;

        const parts = [];
        if (hours > 0) parts.push(hours + ' hour' + (hours !== 1 ? 's' : ''));
        if (hours > 0 || mins > 0) parts.push(mins + ' minute' + (mins !== 1 ? 's' : ''));
        parts.push(secs + ' second' + (secs !== 1 ? 's' : ''));

        el.textContent = parts.join(', ').replace(/, ([^,]*)$/, ' and $1');
    }

    updateCountdown();
    setInterval(updateCountdown, 1000);
</script>
@endif
@endsection
