@extends('layouts.app')
@section('title', 'Patient Assessment')

@section('content')

<a href="{{ route('nurse.dashboard') }}"
   class="text-sm text-blue-600 hover:underline flex items-center gap-1 mb-4">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
    Back to Dashboard
</a>

{{-- Patient Hero --}}
<div class="card mb-4 bg-gradient-to-r from-blue-700 to-blue-500 text-white">
    <div class="flex items-center gap-4">
        <div class="w-14 h-14 rounded-xl bg-white/20 flex items-center justify-center text-xl font-bold flex-shrink-0">
            {{ strtoupper(substr($appointment->patient->name, 0, 2)) }}
        </div>
        <div class="flex-1">
            <h2 class="text-xl font-bold">{{ $appointment->patient->name }}</h2>
            <p class="text-sm text-blue-100 mt-0.5">
                {{ $appointment->appointment_date->format('d M Y') }} ·
                {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A') }} ·
                Dr. {{ $appointment->doctor->name }} ·
                {{ $appointment->service?->name ?? 'General' }}
            </p>
        </div>
        <span class="flex items-center gap-1.5 px-3 py-1.5 bg-amber-400/90 text-amber-900 rounded-full text-xs font-bold">
            <span class="w-1.5 h-1.5 rounded-full bg-amber-900 animate-pulse inline-block"></span>
            Waiting — In Clinic
        </span>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-4">

{{-- LEFT: Patient info --}}
<div class="space-y-4">
    <div class="card">
        <p class="text-xs font-bold text-gray-500 uppercase tracking-wide mb-3">Patient Info</p>
        @foreach([
            ['Phone',    $appointment->patient->phone ?? '—'],
            ['Gender',   ucfirst($appointment->patient->gender ?? '—')],
            ['Blood',    $appointment->patient->patientProfile?->blood_type ?? '—'],
            ['Allergies',$appointment->patient->patientProfile?->allergies ?? '—'],
        ] as [$label,$value])
        <div class="flex justify-between items-center py-2 border-b border-gray-50 last:border-0">
            <span class="text-xs text-gray-400">{{ $label }}</span>
            <span class="text-sm font-semibold text-gray-800">{{ $value }}</span>
        </div>
        @endforeach
    </div>

    @if($appointment->patient_notes)
    <div class="card bg-amber-50 border border-amber-200">
        <p class="text-xs font-bold text-amber-700 uppercase tracking-wide mb-1">Patient Notes</p>
        <p class="text-sm text-amber-900">{{ $appointment->patient_notes }}</p>
    </div>
    @endif
</div>

{{-- RIGHT: Assessment form --}}
<div class="lg:col-span-2">
    <div class="card">
        <div class="flex items-center gap-2 mb-4">
            <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0">
                <svg class="w-4 h-4 text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            </div>
            <div>
                <h3 class="font-bold text-gray-900">Initial Assessment</h3>
                <p class="text-xs text-gray-400">Visible to the doctor — not shown to the patient</p>
            </div>
            @if($appointment->nurseAssessment)
            <span class="ml-auto text-xs bg-green-100 text-green-700 border border-green-200 px-2 py-1 rounded-full font-semibold">Saved</span>
            @endif
        </div>

        @if(session('success'))
        <div class="flex items-center gap-2 p-3 bg-green-50 border border-green-200 text-green-700 rounded-xl text-sm mb-4">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            {{ session('success') }}
        </div>
        @endif

        <form method="POST" action="{{ route('nurse.appointment.assess.store', $appointment) }}" class="space-y-4">
            @csrf

            {{-- Chief Complaint / Initial Assessment --}}
            <div>
                <label class="form-label">Chief Complaint / Initial Assessment <span class="text-red-500">*</span></label>
                <textarea name="diagnosis" rows="3" required
                          class="form-input resize-none"
                          placeholder="Patient's chief complaint, symptoms, reason for visit...">{{ old('diagnosis', $appointment->nurseAssessment?->diagnosis) }}</textarea>
            </div>

            {{-- Vital Signs --}}
            <div>
                <label class="form-label mb-2">Vital Signs</label>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                    @php
                        $existing = $appointment->nurseAssessment?->vital_signs ?? [];
                    @endphp

                    @foreach([
                        ['blood_pressure','💓','Blood Pressure','120/80','text'],
                        ['heart_rate','❤️','Heart Rate','72 bpm','text'],
                        ['temperature','🌡️','Temperature','36.6 °C','text'],
                        ['weight','⚖️','Weight','kg','text'],
                    ] as [$key,$icon,$label,$placeholder,$type])
                    <div class="bg-gray-50 border border-gray-200 rounded-xl p-3">
                        <p class="text-xs text-gray-400 mb-1">{{ $icon }} {{ $label }}</p>
                        <input type="{{ $type }}" name="vital_signs[{{ $key }}]"
                               value="{{ old('vital_signs.'.$key, $existing[$key] ?? '') }}"
                               placeholder="{{ $placeholder }}"
                               class="w-full border-none bg-transparent text-sm font-semibold text-gray-900 outline-none">
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Notes --}}
            <div>
                <label class="form-label">Additional Notes</label>
                <textarea name="notes" rows="2"
                          class="form-input resize-none"
                          placeholder="Any additional observations...">{{ old('notes', $appointment->nurseAssessment?->notes) }}</textarea>
            </div>

            <button type="submit" class="btn-primary w-full">
                {{ $appointment->nurseAssessment ? 'Update Assessment' : 'Save Assessment' }}
            </button>
        </form>
    </div>
</div>

</div>
@endsection
