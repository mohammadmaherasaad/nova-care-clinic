@extends('layouts.app')
@section('title', "Medical Records — {$patient->name}")

@section('content')

{{-- Back --}}
<a href="{{ route('doctor.patients') }}"
   style="display:inline-flex;align-items:center;gap:0.4rem;font-size:0.85rem;color:#2563eb;text-decoration:none;margin-bottom:1.25rem;"
   onmouseover="this.style.textDecoration='underline'" onmouseout="this.style.textDecoration='none'">
    <svg style="width:1rem;height:1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
    </svg>
    Back to Patients
</a>

{{-- Patient Hero Card --}}
<div style="background:linear-gradient(135deg,#1e40af 0%,#2563eb 60%,#3b82f6 100%);border-radius:1.5rem;padding:1.5rem 2rem;margin-bottom:1.5rem;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem;">
    <div style="display:flex;align-items:center;gap:1.25rem;">
        @if($patient->avatar_url)
            <img src="{{ $patient->avatar_url }}" style="width:4rem;height:4rem;border-radius:1rem;object-fit:cover;border:3px solid rgba(255,255,255,0.4);" alt="{{ $patient->name }}">
        @else
            <div style="width:4rem;height:4rem;border-radius:1rem;background:rgba(255,255,255,0.2);display:flex;align-items:center;justify-content:center;font-size:1.4rem;font-weight:800;color:white;border:3px solid rgba(255,255,255,0.3);">
                {{ strtoupper(substr($patient->name, 0, 2)) }}
            </div>
        @endif
        <div>
            <h2 style="font-size:1.4rem;font-weight:800;color:white;margin:0;">{{ $patient->name }}</h2>
            <p style="font-size:0.85rem;color:rgba(255,255,255,0.75);margin:0.2rem 0 0;">
                {{ $patient->gender ? ucfirst($patient->gender) : '' }}
                @if($patient->date_of_birth) · {{ $patient->date_of_birth->age }} years old @endif
                @if($patient->patientProfile?->blood_type) · Blood {{ $patient->patientProfile->blood_type }} @endif
            </p>
        </div>
    </div>
    <div style="display:flex;gap:1.5rem;">
        <div style="text-align:center;">
            <p style="font-size:1.6rem;font-weight:800;color:white;margin:0;">{{ $records->count() }}</p>
            <p style="font-size:0.75rem;color:rgba(255,255,255,0.7);margin:0;">Records</p>
        </div>
        @if($patient->phone)
        <div style="text-align:center;">
            <p style="font-size:0.95rem;font-weight:700;color:white;margin:0;">{{ $patient->phone }}</p>
            <p style="font-size:0.75rem;color:rgba(255,255,255,0.7);margin:0;">Phone</p>
        </div>
        @endif
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 2fr;gap:1.5rem;align-items:start;">

{{-- ══════ LEFT COLUMN ══════ --}}
<div style="display:flex;flex-direction:column;gap:1rem;">

    {{-- Medical Alerts --}}
    @if($patient->patientProfile?->allergies || $patient->patientProfile?->chronic_diseases)
    <div style="background:#fffbeb;border:1.5px solid #fcd34d;border-radius:1.25rem;padding:1.25rem;">
        <div style="display:flex;align-items:center;gap:0.5rem;margin-bottom:0.875rem;">
            <div style="width:2rem;height:2rem;background:#fef3c7;border-radius:0.625rem;display:flex;align-items:center;justify-content:center;">
                <svg style="width:1rem;height:1rem;color:#d97706;" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                </svg>
            </div>
            <span style="font-size:0.8rem;font-weight:700;color:#92400e;text-transform:uppercase;letter-spacing:0.05em;">Medical Alerts</span>
        </div>
        @if($patient->patientProfile->allergies)
        <div style="margin-bottom:0.625rem;">
            <p style="font-size:0.73rem;font-weight:600;color:#b45309;margin:0 0 0.2rem;text-transform:uppercase;">Allergies</p>
            <p style="font-size:0.85rem;color:#78350f;margin:0;">{{ $patient->patientProfile->allergies }}</p>
        </div>
        @endif
        @if($patient->patientProfile->chronic_diseases)
        <div>
            <p style="font-size:0.73rem;font-weight:600;color:#b45309;margin:0 0 0.2rem;text-transform:uppercase;">Chronic Diseases</p>
            <p style="font-size:0.85rem;color:#78350f;margin:0;">{{ $patient->patientProfile->chronic_diseases }}</p>
        </div>
        @endif
    </div>
    @endif

    {{-- Info: records added only during active visit --}}
    <div style="background:#f8faff;border:1.5px solid #bfdbfe;border-radius:1.25rem;padding:1.25rem;">
        <div style="display:flex;align-items:flex-start;gap:0.75rem;">
            <div style="width:2rem;height:2rem;background:#eff6ff;border-radius:0.625rem;display:flex;align-items:center;justify-content:center;flex-shrink:0;margin-top:0.1rem;">
                <svg style="width:1rem;height:1rem;color:#2563eb;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <p style="font-size:0.82rem;font-weight:700;color:#1e40af;margin:0 0 0.25rem;">Records added during visits only</p>
                <p style="font-size:0.78rem;color:#3b82f6;margin:0;line-height:1.5;">Medical records can only be added from the <strong>Appointment</strong> page when the patient is checked in and you click <strong>Start</strong>.</p>
            </div>
        </div>
    </div>
</div>

{{-- ══════ RIGHT COLUMN: Records Timeline ══════ --}}
<div>
    @if($records->isEmpty())
        <div style="background:white;border-radius:1.25rem;padding:4rem 2rem;text-align:center;border:1.5px dashed #e5e7eb;">
            <div style="width:3.5rem;height:3.5rem;background:#f9fafb;border-radius:1rem;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;">
                <svg style="width:1.75rem;height:1.75rem;color:#d1d5db;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>
            <p style="color:#6b7280;font-weight:600;margin:0;">No records yet</p>
            <p style="color:#9ca3af;font-size:0.85rem;margin:0.3rem 0 0;">Add the first record using the form</p>
        </div>
    @else
        <div style="display:flex;flex-direction:column;gap:1rem;">
            @foreach($records as $record)
            @php
                $isMe  = $record->doctor_id === auth()->id();
                $isPre = $record->is_preliminary;
                $borderColor = $isPre ? '#86efac' : ($isMe ? '#bfdbfe' : '#e5e7eb');
                $headerBg    = $isPre ? '#f0fdf4'  : ($isMe ? '#eff6ff' : '#f9fafb');
                $iconBg      = $isPre ? '#dcfce7'  : ($isMe ? '#dbeafe' : '#e5e7eb');
                $iconColor   = $isPre ? '#15803d'  : ($isMe ? '#1d4ed8' : '#6b7280');
                $badgeBg     = $isPre ? '#dcfce7'  : ($isMe ? '#dbeafe' : '#f3f4f6');
                $badgeColor  = $isPre ? '#15803d'  : ($isMe ? '#1d4ed8' : '#4b5563');
                $badgeBorder = $isPre ? '#86efac'  : ($isMe ? '#bfdbfe' : '#e5e7eb');
            @endphp

            <div style="background:white;border-radius:1.25rem;border:1.5px solid {{ $borderColor }};overflow:hidden;box-shadow:0 1px 3px rgba(0,0,0,0.05);">

                {{-- Card Header --}}
                <div style="padding:0.875rem 1.25rem;background:{{ $headerBg }};border-bottom:1px solid {{ $borderColor }};display:flex;align-items:center;justify-content:space-between;">
                    <div style="display:flex;align-items:center;gap:0.75rem;">
                        <div style="width:2.25rem;height:2.25rem;border-radius:0.625rem;background:{{ $iconBg }};display:flex;align-items:center;justify-content:center;">
                            <svg style="width:1.1rem;height:1.1rem;color:{{ $iconColor }};" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <div>
                            <p style="font-size:0.88rem;font-weight:700;color:#111827;margin:0;">{{ $record->created_at->format('d M Y') }}</p>
                            <p style="font-size:0.75rem;color:#9ca3af;margin:0;">{{ $record->created_at->format('h:i A') }} · {{ $record->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                    <div style="display:flex;align-items:center;gap:0.5rem;">
                        @if($isPre)
                        <span style="padding:0.2rem 0.6rem;background:#fef9c3;color:#854d0e;border:1px solid #fde68a;border-radius:2rem;font-size:0.7rem;font-weight:700;">Initial Assessment</span>
                        @endif
                        <span style="display:inline-flex;align-items:center;gap:0.35rem;padding:0.25rem 0.75rem;border-radius:2rem;font-size:0.75rem;font-weight:700;
                            background:{{ $badgeBg }};color:{{ $badgeColor }};border:1px solid {{ $badgeBorder }};">
                            <div style="width:0.45rem;height:0.45rem;border-radius:50%;background:{{ $badgeColor }};"></div>
                            {{ $record->doctor->name }}
                        </span>
                    </div>
                </div>

                {{-- Card Body --}}
                <div style="padding:1.25rem;">
                    <div style="display:flex;flex-direction:column;gap:0.875rem;">

                        {{-- Diagnosis --}}
                        <div style="display:flex;gap:1rem;align-items:flex-start;">
                            <span style="flex-shrink:0;font-size:0.7rem;font-weight:700;color:#6b7280;text-transform:uppercase;letter-spacing:0.07em;padding-top:0.15rem;width:6.5rem;">Diagnosis</span>
                            <p style="font-size:0.9rem;font-weight:600;color:#111827;margin:0;line-height:1.5;">{{ $record->diagnosis }}</p>
                        </div>

                        @if($record->prescription)
                        <div style="display:flex;gap:1rem;align-items:flex-start;padding-top:0.75rem;border-top:1px solid #f3f4f6;">
                            <span style="flex-shrink:0;font-size:0.7rem;font-weight:700;color:#6b7280;text-transform:uppercase;letter-spacing:0.07em;padding-top:0.15rem;width:6.5rem;">Prescription</span>
                            <p style="font-size:0.875rem;color:#374151;margin:0;line-height:1.5;">{{ $record->prescription }}</p>
                        </div>
                        @endif

                        @if($record->treatment_plan)
                        <div style="display:flex;gap:1rem;align-items:flex-start;padding-top:0.75rem;border-top:1px solid #f3f4f6;">
                            <span style="flex-shrink:0;font-size:0.7rem;font-weight:700;color:#6b7280;text-transform:uppercase;letter-spacing:0.07em;padding-top:0.15rem;width:6.5rem;">Treatment</span>
                            <p style="font-size:0.875rem;color:#374151;margin:0;line-height:1.5;">{{ $record->treatment_plan }}</p>
                        </div>
                        @endif

                        @if($record->notes)
                        <div style="display:flex;gap:1rem;align-items:flex-start;padding-top:0.75rem;border-top:1px solid #f3f4f6;">
                            <span style="flex-shrink:0;font-size:0.7rem;font-weight:700;color:#6b7280;text-transform:uppercase;letter-spacing:0.07em;padding-top:0.15rem;width:6.5rem;">Notes</span>
                            <p style="font-size:0.875rem;color:#6b7280;font-style:italic;margin:0;line-height:1.5;">{{ $record->notes }}</p>
                        </div>
                        @endif

                        {{-- Vital Signs --}}
                        @if($record->vital_signs && collect($record->vital_signs)->filter()->isNotEmpty())
                        <div style="padding-top:0.875rem;border-top:1px solid #f3f4f6;">
                            <p style="font-size:0.7rem;font-weight:700;color:#6b7280;text-transform:uppercase;letter-spacing:0.07em;margin:0 0 0.625rem;">Vital Signs</p>
                            <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:0.5rem;">
                                @foreach([
                                    'blood_pressure' => ['#fef2f2','#dc2626','#fecaca','BP'],
                                    'heart_rate'     => ['#fff1f2','#e11d48','#fecdd3','HR'],
                                    'temperature'    => ['#fffbeb','#d97706','#fde68a','°C'],
                                    'weight'         => ['#f0fdf4','#16a34a','#bbf7d0','kg'],
                                ] as $key => [$bg,$fg,$border,$unit])
                                    @if(!empty($record->vital_signs[$key]))
                                    <div style="background:{{ $bg }};border:1px solid {{ $border }};border-radius:0.875rem;padding:0.625rem 0.5rem;text-align:center;">
                                        <p style="font-size:0.95rem;font-weight:800;color:{{ $fg }};margin:0;line-height:1.2;">{{ $record->vital_signs[$key] }}</p>
                                        <p style="font-size:0.65rem;color:{{ $fg }};opacity:0.7;margin:0.2rem 0 0;text-transform:uppercase;letter-spacing:0.05em;">
                                            {{ str_replace('_',' ', $key) }}
                                        </p>
                                    </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>

</div>
@endsection
