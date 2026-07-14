@extends('layouts.app')
@section('title', 'Appointment Details')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.appointments') }}" class="text-sm text-blue-600 hover:underline flex items-center gap-1">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Back to Appointments
    </a>
</div>

<div class="max-w-2xl space-y-5">

    <h2 class="text-2xl font-bold text-gray-900">Appointment #{{ $appointment->id }}</h2>

    {{-- Status badge --}}
    @php
        $colors = [
            'confirmed'          => 'blue',
            'completed'          => 'green',
            'cancelled'          => 'red',
            'checked_in'         => 'green',
            'pending_reassignment' => 'purple',
        ];
    @endphp

    {{-- Main info --}}
    <div class="card">
        <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-4">Appointment Info</h3>
        <div class="space-y-0 divide-y divide-gray-100 text-sm">
            <div class="flex justify-between py-2.5">
                <span class="text-gray-500">Status</span>
                <span class="badge-{{ $colors[$appointment->status] ?? 'gray' }} capitalize">
                    {{ str_replace('_', ' ', $appointment->status) }}
                </span>
            </div>
            <div class="flex justify-between py-2.5">
                <span class="text-gray-500">Date</span>
                <span class="font-medium text-gray-900">{{ $appointment->appointment_date->format('l, d M Y') }}</span>
            </div>
            <div class="flex justify-between py-2.5">
                <span class="text-gray-500">Time</span>
                <span class="font-medium text-gray-900">{{ \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A') }}</span>
            </div>
            <div class="flex justify-between py-2.5">
                <span class="text-gray-500">Service</span>
                <span class="font-medium text-gray-900">{{ $appointment->service?->name ?? 'General' }}</span>
            </div>
            <div class="flex justify-between py-2.5">
                <span class="text-gray-500">Booked by</span>
                <span class="font-medium text-gray-900">{{ $appointment->createdBy?->name ?? '—' }}</span>
            </div>
        </div>
    </div>

    {{-- Patient --}}
    <div class="card">
        <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-4">Patient</h3>
        <div class="space-y-0 divide-y divide-gray-100 text-sm">
            <div class="flex justify-between py-2.5">
                <span class="text-gray-500">Name</span>
                <span class="font-medium text-gray-900">{{ $appointment->patient->name }}</span>
            </div>
            <div class="flex justify-between py-2.5">
                <span class="text-gray-500">Phone</span>
                <span class="font-medium text-gray-900">{{ $appointment->patient->phone ?? '—' }}</span>
            </div>
            <div class="flex justify-between py-2.5">
                <span class="text-gray-500">Email</span>
                <span class="font-medium text-gray-900">{{ $appointment->patient->email }}</span>
            </div>
            @if($appointment->patient_notes)
            <div class="flex justify-between py-2.5">
                <span class="text-gray-500">Patient Notes</span>
                <span class="font-medium text-gray-900 text-right max-w-xs">{{ $appointment->patient_notes }}</span>
            </div>
            @endif
        </div>
    </div>

    {{-- Doctor --}}
    <div class="card">
        <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-4">Doctor</h3>
        <div class="space-y-0 divide-y divide-gray-100 text-sm">
            <div class="flex justify-between py-2.5">
                <span class="text-gray-500">Name</span>
                <span class="font-medium text-gray-900">{{ $appointment->doctor->name }}</span>
            </div>
            <div class="flex justify-between py-2.5">
                <span class="text-gray-500">Specialty</span>
                <span class="font-medium text-gray-900">{{ $appointment->doctor->doctorProfile?->specialty ?? '—' }}</span>
            </div>
            @if($appointment->doctor_notes)
            <div class="flex justify-between py-2.5">
                <span class="text-gray-500">Doctor Notes</span>
                <span class="font-medium text-gray-900 text-right max-w-xs">{{ $appointment->doctor_notes }}</span>
            </div>
            @endif
        </div>
    </div>

    {{-- Cancellation info --}}
    @if($appointment->status === 'cancelled')
    <div class="card border border-red-100 bg-red-50">
        <h3 class="text-sm font-semibold text-red-600 uppercase tracking-wide mb-4">Cancellation Details</h3>
        <div class="space-y-0 divide-y divide-red-100 text-sm">
            <div class="flex justify-between py-2.5">
                <span class="text-red-400">Cancelled by</span>
                <span class="font-medium text-gray-900">{{ $appointment->cancelledBy?->name ?? '—' }}</span>
            </div>
            <div class="flex justify-between py-2.5">
                <span class="text-red-400">Cancelled at</span>
                <span class="font-medium text-gray-900">{{ $appointment->cancelled_at?->format('d M Y h:i A') ?? '—' }}</span>
            </div>
            @if($appointment->cancellation_reason)
            <div class="flex justify-between py-2.5">
                <span class="text-red-400">Reason</span>
                <span class="font-medium text-gray-900 text-right max-w-xs">{{ $appointment->cancellation_reason }}</span>
            </div>
            @endif
        </div>
    </div>
    @endif

</div>
@endsection
