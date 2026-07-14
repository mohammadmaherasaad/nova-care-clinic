@extends('layouts.app')
@section('title', 'Book Appointment')

@section('content')
<div class="mb-6">
    <a href="{{ route('receptionist.appointments') }}" class="text-sm text-blue-600 hover:underline flex items-center gap-1">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Back to Appointments
    </a>
</div>

<div class="max-w-xl">
    <h2 class="text-2xl font-bold text-gray-900 mb-6">Book New Appointment</h2>
    <div class="card">
        <form method="POST" action="{{ route('receptionist.appointments.store') }}" class="space-y-5">
            @csrf
            <div>
                <label class="form-label">Patient <span class="text-red-500">*</span></label>
                <select name="patient_id" required class="form-select">
                    <option value="">Select patient...</option>
                    @foreach($patients as $patient)
                        <option value="{{ $patient->id }}" {{ old('patient_id') == $patient->id ? 'selected' : '' }}>
                            {{ $patient->name }} — {{ $patient->phone ?? $patient->email }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">Doctor <span class="text-red-500">*</span></label>
                <select name="doctor_id" required class="form-select">
                    <option value="">Select doctor...</option>
                    @foreach($doctors as $doctor)
                        <option value="{{ $doctor->id }}" {{ old('doctor_id') == $doctor->id ? 'selected' : '' }}>
                            {{ $doctor->name }} — {{ $doctor->doctorProfile?->specialty }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Date <span class="text-red-500">*</span></label>
                    <input type="date" name="appointment_date" value="{{ old('appointment_date', today()->toDateString()) }}" min="{{ today()->toDateString() }}" required class="form-input">
                </div>
                <div>
                    <label class="form-label">Time <span class="text-red-500">*</span></label>
                    <input type="time" name="appointment_time" value="{{ old('appointment_time') }}" required class="form-input">
                </div>
            </div>
            <div>
                <label class="form-label">Notes</label>
                <textarea name="notes" rows="2" class="form-input resize-none" placeholder="Any notes...">{{ old('notes') }}</textarea>
            </div>
            <div class="pt-4 border-t border-gray-100 flex gap-3">
                <button type="submit" class="btn-primary">Book Appointment</button>
                <a href="{{ route('receptionist.appointments') }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
