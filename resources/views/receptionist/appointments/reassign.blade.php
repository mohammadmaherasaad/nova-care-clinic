@extends('layouts.app')
@section('title', 'Reassign Appointment')

@section('content')
<div class="mb-6">
    <a href="{{ route('receptionist.appointments') }}" class="text-sm text-blue-600 hover:underline flex items-center gap-1">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Back to Appointments
    </a>
</div>

<div class="max-w-xl">
    <h2 class="text-2xl font-bold text-gray-900 mb-2">Reassign Appointment</h2>
    <p class="text-gray-500 text-sm mb-6">Assign patient to another doctor of the same specialty</p>

    {{-- Original Appointment Info --}}
    <div class="card mb-6 bg-red-50 border border-red-100">
        <p class="text-xs font-semibold text-red-500 uppercase tracking-wide mb-3">Cancelled Appointment</p>
        <div class="space-y-1 text-sm">
            <div class="flex justify-between"><span class="text-gray-500">Patient</span><span class="font-medium">{{ $appointment->patient->name }}</span></div>
            <div class="flex justify-between"><span class="text-gray-500">Was with</span><span class="font-medium">{{ $appointment->doctor->name }}</span></div>
            <div class="flex justify-between"><span class="text-gray-500">Specialty</span><span class="font-medium text-blue-600">{{ $appointment->doctor->doctorProfile?->specialty }}</span></div>
            <div class="flex justify-between"><span class="text-gray-500">Date</span><span class="font-medium">{{ $appointment->appointment_date->format('d M Y') }}</span></div>
            <div class="flex justify-between"><span class="text-gray-500">Reason</span><span class="font-medium text-red-600">{{ $appointment->cancellation_reason }}</span></div>
        </div>
    </div>

    {{-- Reassign Form --}}
    <div class="card">
        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-4">Assign to New Doctor</p>
        <form method="POST" action="{{ route('receptionist.appointments.reassign', $appointment) }}" class="space-y-4">
            @csrf
            <div>
                <label class="form-label">New Doctor (same specialty: {{ $appointment->doctor->doctorProfile?->specialty }}) <span class="text-red-500">*</span></label>
                <select name="new_doctor_id" required class="form-select">
                    <option value="">Choose doctor...</option>
                    @foreach($availableDoctors as $doctor)
                        <option value="{{ $doctor->id }}">
                            {{ $doctor->name }} — {{ $doctor->doctorProfile?->specialty }}
                        </option>
                    @endforeach
                </select>
                @if($availableDoctors->isEmpty())
                    <p class="text-xs text-red-500 mt-1">No other doctors available with the same specialty.</p>
                @endif
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="form-label">New Date <span class="text-red-500">*</span></label>
                    <input type="date" name="appointment_date" value="{{ $appointment->appointment_date->toDateString() }}" min="{{ today()->toDateString() }}" required class="form-input">
                </div>
                <div>
                    <label class="form-label">New Time <span class="text-red-500">*</span></label>
                    <input type="time" name="appointment_time" value="{{ substr($appointment->appointment_time, 0, 5) }}" required class="form-input">
                </div>
            </div>
            <div class="pt-4 border-t border-gray-100 flex gap-3">
                <button type="submit" {{ $availableDoctors->isEmpty() ? 'disabled' : '' }} class="btn-primary disabled:opacity-50">
                    Reassign & Notify Patient
                </button>
                <a href="{{ route('receptionist.appointments') }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
