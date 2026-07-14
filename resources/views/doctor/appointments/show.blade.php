@extends('layouts.app')
@section('title', 'Appointment Details')

@section('content')

{{-- Back --}}
<a href="{{ route('doctor.appointments') }}"
   style="display:inline-flex;align-items:center;gap:0.4rem;font-size:0.85rem;color:#2563eb;text-decoration:none;margin-bottom:1.25rem;"
   onmouseover="this.style.textDecoration='underline'" onmouseout="this.style.textDecoration='none'">
    <svg style="width:1rem;height:1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
    </svg>
    Back to Appointments
</a>

@php
$statusStyle = match($appointment->status) {
    'confirmed'  => ['#eff6ff','#1d4ed8','#bfdbfe','Confirmed'],
    'checked_in' => ['#fffbeb','#d97706','#fde68a','Waiting — In Clinic'],
    'completed'  => ['#f0fdf4','#15803d','#bbf7d0','Completed'],
    'cancelled'  => ['#fef2f2','#dc2626','#fecaca','Cancelled'],
    default      => ['#f9fafb','#6b7280','#e5e7eb','—'],
};
[$sBg,$sFg,$sBorder,$sLabel] = $statusStyle;
@endphp

{{-- Hero --}}
<div style="background:linear-gradient(135deg,#1e40af 0%,#2563eb 60%,#3b82f6 100%);border-radius:1.5rem;padding:1.5rem 2rem;margin-bottom:1.5rem;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem;">
    <div style="display:flex;align-items:center;gap:1.25rem;">
        @if($appointment->patient->avatar_url)
            <img src="{{ $appointment->patient->avatar_url }}" style="width:4rem;height:4rem;border-radius:1rem;object-fit:cover;border:3px solid rgba(255,255,255,0.4);">
        @else
            <div style="width:4rem;height:4rem;border-radius:1rem;background:rgba(255,255,255,0.2);display:flex;align-items:center;justify-content:center;font-size:1.4rem;font-weight:800;color:white;border:3px solid rgba(255,255,255,0.3);">
                {{ strtoupper(substr($appointment->patient->name, 0, 2)) }}
            </div>
        @endif
        <div>
            <h2 style="font-size:1.35rem;font-weight:800;color:white;margin:0;">{{ $appointment->patient->name }}</h2>
            <p style="font-size:0.82rem;color:rgba(255,255,255,0.75);margin:0.2rem 0 0;">
                {{ $appointment->appointment_date->format('d M Y') }} · {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A') }}
                &nbsp;·&nbsp; {{ $appointment->service?->name ?? 'General' }}
            </p>
        </div>
    </div>
    <span style="display:inline-flex;align-items:center;gap:0.5rem;padding:0.5rem 1.25rem;background:{{ $sBg }};color:{{ $sFg }};border:1.5px solid {{ $sBorder }};border-radius:2rem;font-size:0.82rem;font-weight:700;">
        <span style="width:0.5rem;height:0.5rem;border-radius:50%;background:{{ $sFg }};{{ $appointment->status==='checked_in' ? 'animation:pulse 1.5s infinite;' : '' }}"></span>
        {{ $sLabel }}
    </span>
</div>

<style>@keyframes pulse{0%,100%{opacity:1}50%{opacity:0.3}}</style>

<div style="display:grid;grid-template-columns:1fr 2fr;gap:1.5rem;align-items:start;">

{{-- ══════ LEFT ══════ --}}
<div style="display:flex;flex-direction:column;gap:1rem;">

    {{-- Patient Card --}}
    <div style="background:white;border-radius:1.25rem;border:1.5px solid #f3f4f6;padding:1.25rem;box-shadow:0 1px 3px rgba(0,0,0,0.05);">
        <p style="font-size:0.72rem;font-weight:700;color:#6b7280;text-transform:uppercase;letter-spacing:0.07em;margin:0 0 0.875rem;">Patient Info</p>
        <div style="display:flex;flex-direction:column;gap:0;">
            @foreach([
                ['Phone',           $appointment->patient->phone ?? '—'],
                ['Gender',          ucfirst($appointment->patient->gender ?? '—')],
                ['Blood Type',      $appointment->patient->patientProfile?->blood_type ?? '—'],
                ['Allergies',       $appointment->patient->patientProfile?->allergies ?? '—'],
                ['Chronic Diseases',$appointment->patient->patientProfile?->chronic_diseases ?? 'None'],
            ] as [$label, $value])
            <div style="display:flex;justify-content:space-between;align-items:center;padding:0.6rem 0;border-bottom:1px solid #f9fafb;">
                <span style="font-size:0.8rem;color:#9ca3af;">{{ $label }}</span>
                <span style="font-size:0.82rem;font-weight:600;color:#111827;text-align:right;max-width:9rem;">{{ $value }}</span>
            </div>
            @endforeach
        </div>
        <a href="{{ route('doctor.records', $appointment->patient) }}"
           style="display:flex;align-items:center;justify-content:center;gap:0.4rem;margin-top:1rem;padding:0.55rem;background:#f8faff;color:#1d4ed8;font-size:0.8rem;font-weight:600;border:1.5px solid #bfdbfe;border-radius:0.75rem;text-decoration:none;"
           onmouseover="this.style.background='#eff6ff'" onmouseout="this.style.background='#f8faff'">
            <svg style="width:0.9rem;height:0.9rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            View Medical Records
        </a>
    </div>

    {{-- Patient Notes --}}
    @if($appointment->patient_notes)
    <div style="background:#fefce8;border:1.5px solid #fde68a;border-radius:1.25rem;padding:1.25rem;">
        <p style="font-size:0.72rem;font-weight:700;color:#d97706;text-transform:uppercase;letter-spacing:0.07em;margin:0 0 0.5rem;">Patient Notes</p>
        <p style="font-size:0.85rem;color:#78350f;margin:0;line-height:1.5;">{{ $appointment->patient_notes }}</p>
    </div>
    @endif

    {{-- Cancel (pending/confirmed only) --}}
    @if($appointment->status === 'confirmed')
    <div style="background:white;border-radius:1.25rem;border:1.5px solid #fecaca;padding:1.25rem;">
        <p style="font-size:0.72rem;font-weight:700;color:#dc2626;text-transform:uppercase;letter-spacing:0.07em;margin:0 0 0.875rem;">Cancel Appointment</p>
        <form method="POST" action="{{ route('doctor.appointments.cancel', $appointment) }}">
            @csrf @method('PATCH')
            <textarea name="reason" rows="3" required class="form-input resize-none"
                      style="font-size:0.85rem;margin-bottom:0.75rem;"
                      placeholder="Reason for cancellation..."></textarea>
            <button type="submit"
                    style="width:100%;padding:0.6rem;background:#fef2f2;color:#dc2626;font-weight:700;font-size:0.85rem;border:1.5px solid #fecaca;border-radius:0.75rem;cursor:pointer;"
                    onmouseover="this.style.background='#fee2e2'" onmouseout="this.style.background='#fef2f2'"
                    onclick="return confirm('Cancel this appointment?')">
                Cancel Appointment
            </button>
        </form>
    </div>
    @endif
</div>

{{-- ══════ RIGHT ══════ --}}
<div style="display:flex;flex-direction:column;gap:1rem;">

    {{-- ── CHECKED IN: active visit ── --}}
    @if($appointment->status === 'checked_in')

    {{-- Step indicator --}}
    <div style="background:white;border-radius:1.25rem;border:1.5px solid #fde68a;padding:1.25rem;">
        <div style="display:flex;align-items:center;gap:1.5rem;margin-bottom:0;">

            {{-- Step 1 --}}
            <div style="display:flex;align-items:center;gap:0.5rem;flex:1;">
                <div style="width:2rem;height:2rem;border-radius:50%;background:#f0fdf4;border:2px solid #16a34a;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <svg style="width:1rem;height:1rem;color:#16a34a;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                </div>
                <div>
                    <p style="font-size:0.75rem;font-weight:700;color:#15803d;margin:0;">Patient Arrived</p>
                    <p style="font-size:0.68rem;color:#9ca3af;margin:0;">Checked in</p>
                </div>
            </div>

            <div style="flex:1;height:2px;background:linear-gradient(to right,#fbbf24,#e5e7eb);border-radius:2px;"></div>

            {{-- Step 2 --}}
            <div style="display:flex;align-items:center;gap:0.5rem;flex:1;">
                <div style="width:2rem;height:2rem;border-radius:50%;background:{{ $appointment->medicalRecord ? '#f0fdf4' : '#fffbeb' }};border:2px solid {{ $appointment->medicalRecord ? '#16a34a' : '#fbbf24' }};display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    @if($appointment->medicalRecord)
                        <svg style="width:1rem;height:1rem;color:#16a34a;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    @else
                        <span style="font-size:0.75rem;font-weight:800;color:#d97706;">2</span>
                    @endif
                </div>
                <div>
                    <p style="font-size:0.75rem;font-weight:700;color:{{ $appointment->medicalRecord ? '#15803d' : '#d97706' }};margin:0;">Add Record</p>
                    <p style="font-size:0.68rem;color:#9ca3af;margin:0;">Fill form below</p>
                </div>
            </div>

            <div style="flex:1;height:2px;background:{{ $appointment->medicalRecord ? 'linear-gradient(to right,#fbbf24,#e5e7eb)' : '#e5e7eb' }};border-radius:2px;"></div>

            {{-- Step 3 --}}
            <div style="display:flex;align-items:center;gap:0.5rem;">
                <div style="width:2rem;height:2rem;border-radius:50%;background:#f9fafb;border:2px solid #e5e7eb;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <span style="font-size:0.75rem;font-weight:800;color:#9ca3af;">3</span>
                </div>
                <div>
                    <p style="font-size:0.75rem;font-weight:700;color:#9ca3af;margin:0;">Mark Done</p>
                    <p style="font-size:0.68rem;color:#9ca3af;margin:0;">Complete visit</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Mark complete (after record added) --}}
    @if($appointment->medicalRecord)
    <div style="background:#f0fdf4;border:1.5px solid #bbf7d0;border-radius:1.25rem;padding:1.25rem;display:flex;align-items:center;justify-content:space-between;gap:1rem;">
        <div style="display:flex;align-items:center;gap:0.75rem;">
            <div style="width:2.5rem;height:2.5rem;background:#dcfce7;border-radius:0.75rem;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <svg style="width:1.25rem;height:1.25rem;color:#15803d;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <p style="font-size:0.875rem;font-weight:700;color:#15803d;margin:0;">Medical record saved</p>
                <p style="font-size:0.75rem;color:#16a34a;margin:0.1rem 0 0;">You can now complete this visit</p>
            </div>
        </div>
        <form method="POST" action="{{ route('doctor.appointments.status', $appointment) }}" style="flex-shrink:0;">
            @csrf @method('PATCH')
            <input type="hidden" name="status" value="completed">
            <button type="submit"
                    style="padding:0.6rem 1.5rem;background:linear-gradient(135deg,#15803d,#16a34a);color:white;font-weight:700;font-size:0.875rem;border:none;border-radius:0.875rem;cursor:pointer;box-shadow:0 4px 12px -2px rgba(21,128,61,0.4);"
                    onmouseover="this.style.opacity='0.9'" onmouseout="this.style.opacity='1'"
                    onclick="return confirm('Mark this appointment as completed?')">
                ✓ Mark as Completed
            </button>
        </form>
    </div>
    @endif

    {{-- Nurse Preliminary Notes --}}
    @if($preliminaryRecords->isNotEmpty())
    <div style="background:#fafff7;border:1.5px solid #86efac;border-radius:1.25rem;padding:1.25rem;box-shadow:0 1px 3px rgba(0,0,0,0.04);">
        <div style="display:flex;align-items:center;gap:0.5rem;margin-bottom:0.875rem;">
            <div style="width:1.75rem;height:1.75rem;background:#dcfce7;border-radius:0.5rem;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <svg style="width:1rem;height:1rem;color:#15803d;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            </div>
            <span style="font-size:0.72rem;font-weight:700;color:#15803d;text-transform:uppercase;letter-spacing:0.07em;">Nurse Initial Assessment</span>
        </div>
        <div style="display:flex;flex-direction:column;gap:0.75rem;">
            @foreach($preliminaryRecords as $pre)
            <div style="background:white;border-radius:0.875rem;border:1px solid #bbf7d0;padding:0.875rem;">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:0.5rem;">
                    <span style="font-size:0.75rem;font-weight:600;color:#15803d;">{{ $pre->doctor->name }}</span>
                    <span style="font-size:0.7rem;color:#9ca3af;">{{ $pre->created_at->format('d M Y, h:i A') }}</span>
                </div>
                <p style="font-size:0.875rem;color:#111827;margin:0;line-height:1.55;">{{ $pre->diagnosis }}</p>
                @if($pre->vital_signs && collect($pre->vital_signs)->filter()->isNotEmpty())
                <div style="display:flex;flex-wrap:wrap;gap:0.4rem;margin-top:0.625rem;">
                    @foreach(['blood_pressure'=>'BP','heart_rate'=>'HR','temperature'=>'Temp'] as $key=>$label)
                        @if(!empty($pre->vital_signs[$key]))
                        <span style="font-size:0.72rem;background:#f0fdf4;color:#15803d;border:1px solid #bbf7d0;border-radius:0.5rem;padding:0.2rem 0.55rem;font-weight:600;">{{ $label }}: {{ $pre->vital_signs[$key] }}</span>
                        @endif
                    @endforeach
                </div>
                @endif
                @if($pre->notes)
                <p style="font-size:0.8rem;color:#6b7280;margin:0.5rem 0 0;font-style:italic;">{{ $pre->notes }}</p>
                @endif
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Medical Record Form — only if no record yet --}}
    @if(!$appointment->medicalRecord)
    <div style="background:white;border-radius:1.25rem;border:1.5px solid #e5e7eb;padding:1.5rem;box-shadow:0 1px 3px rgba(0,0,0,0.05);">
        <p style="font-size:0.72rem;font-weight:700;color:#374151;text-transform:uppercase;letter-spacing:0.07em;margin:0 0 1.25rem;">Medical Record</p>

        @if(session('success'))
        <div style="display:flex;align-items:center;gap:0.5rem;padding:0.7rem 1rem;background:#f0fdf4;border:1px solid #bbf7d0;color:#15803d;border-radius:0.875rem;font-size:0.85rem;margin-bottom:1rem;">
            <svg style="width:1rem;height:1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            {{ session('success') }}
        </div>
        @endif

        @php
            $nurseVitals = $preliminaryRecords->first()?->vital_signs ?? [];
            $preNotes    = $preliminaryRecords->first()?->diagnosis ?? null;
        @endphp

        <form method="POST" action="{{ route('doctor.records.store', $appointment->patient) }}" class="space-y-4">
            @csrf
            <input type="hidden" name="appointment_id" value="{{ $appointment->id }}">

            {{-- Diagnosis --}}
            <div>
                <label class="form-label">Diagnosis <span style="color:#dc2626;">*</span></label>
                <textarea name="diagnosis" rows="3" required minlength="3"
                          class="form-input resize-none @error('diagnosis') border-red-400 @enderror"
                          placeholder="Clinical diagnosis...">{{ old('diagnosis') }}</textarea>
                @error('diagnosis')
                    <p style="font-size:0.78rem;color:#dc2626;margin-top:0.25rem;display:flex;align-items:center;gap:0.3rem;">
                        <svg style="width:0.8rem;height:0.8rem;flex-shrink:0;" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Prescription + Treatment --}}
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Prescription</label>
                    <textarea name="prescription" rows="3" class="form-input resize-none" placeholder="Medications and dosage...">{{ old('prescription') }}</textarea>
                </div>
                <div>
                    <label class="form-label">Treatment Plan</label>
                    <textarea name="treatment_plan" rows="3" class="form-input resize-none" placeholder="Follow-up plan...">{{ old('treatment_plan') }}</textarea>
                </div>
            </div>

            {{-- Notes --}}
            <div>
                <label class="form-label">Notes</label>
                <textarea name="notes" rows="2" class="form-input resize-none" placeholder="Additional notes...">{{ old('notes') }}</textarea>
            </div>

            {{-- Vital Signs --}}
            <div>
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:0.5rem;">
                    <label class="form-label" style="margin:0;">Vital Signs</label>
                    <div style="display:flex;align-items:center;gap:0.5rem;">
                        @if($nurseVitals)
                        <span style="font-size:0.7rem;background:#dcfce7;color:#15803d;border:1px solid #86efac;border-radius:2rem;padding:0.15rem 0.6rem;font-weight:700;">Pre-filled by Nurse</span>
                        @endif
                        <span style="font-size:0.72rem;color:#9ca3af;">All fields optional</span>
                    </div>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-3">

                    {{-- Blood Pressure --}}
                    @php
                        $vErr  = $errors->has('vital_signs.blood_pressure');
                        $vVal  = old('vital_signs.blood_pressure', $nurseVitals['blood_pressure'] ?? '');
                        $fromN = !old('vital_signs.blood_pressure') && !empty($nurseVitals['blood_pressure']);
                    @endphp
                    <div>
                        <div style="background:{{ $vErr?'#fef2f2':($fromN?'#f0fdf4':'#f9fafb') }};border:1.5px solid {{ $vErr?'#fca5a5':($fromN?'#86efac':'#e5e7eb') }};border-radius:0.875rem;padding:0.625rem 0.75rem;">
                            <p style="font-size:0.7rem;color:{{ $vErr?'#dc2626':($fromN?'#15803d':'#9ca3af') }};margin:0 0 0.2rem;">💓 Blood Pressure</p>
                            <input type="text" name="vital_signs[blood_pressure]"
                                   id="vs_bp"
                                   value="{{ $vVal }}"
                                   maxlength="7" inputmode="numeric" placeholder="120/80"
                                   style="width:100%;border:none;background:transparent;font-size:0.875rem;font-weight:600;color:#111827;outline:none;box-sizing:border-box;">
                        </div>
                        <p style="font-size:0.68rem;color:{{ $vErr?'#dc2626':'#9ca3af' }};margin:0.2rem 0.25rem 0;">
                            @error('vital_signs.blood_pressure'){{ $message }}@else Format: 120/80 @enderror
                        </p>
                    </div>

                    {{-- Heart Rate --}}
                    @php
                        $vErr  = $errors->has('vital_signs.heart_rate');
                        $vVal  = old('vital_signs.heart_rate', $nurseVitals['heart_rate'] ?? '');
                        $fromN = !old('vital_signs.heart_rate') && !empty($nurseVitals['heart_rate']);
                    @endphp
                    <div>
                        <div style="background:{{ $vErr?'#fef2f2':($fromN?'#f0fdf4':'#f9fafb') }};border:1.5px solid {{ $vErr?'#fca5a5':($fromN?'#86efac':'#e5e7eb') }};border-radius:0.875rem;padding:0.625rem 0.75rem;">
                            <p style="font-size:0.7rem;color:{{ $vErr?'#dc2626':($fromN?'#15803d':'#9ca3af') }};margin:0 0 0.2rem;">❤️ Heart Rate</p>
                            <input type="number" name="vital_signs[heart_rate]"
                                   value="{{ $vVal }}"
                                   min="30" max="250" step="1" placeholder="72"
                                   style="width:100%;border:none;background:transparent;font-size:0.875rem;font-weight:600;color:#111827;outline:none;box-sizing:border-box;">
                        </div>
                        <p style="font-size:0.68rem;color:{{ $vErr?'#dc2626':'#9ca3af' }};margin:0.2rem 0.25rem 0;">
                            @error('vital_signs.heart_rate'){{ $message }}@else 30–250 bpm @enderror
                        </p>
                    </div>

                    {{-- Temperature --}}
                    @php
                        $vErr  = $errors->has('vital_signs.temperature');
                        $vVal  = old('vital_signs.temperature', $nurseVitals['temperature'] ?? '');
                        $fromN = !old('vital_signs.temperature') && !empty($nurseVitals['temperature']);
                    @endphp
                    <div>
                        <div style="background:{{ $vErr?'#fef2f2':($fromN?'#f0fdf4':'#f9fafb') }};border:1.5px solid {{ $vErr?'#fca5a5':($fromN?'#86efac':'#e5e7eb') }};border-radius:0.875rem;padding:0.625rem 0.75rem;">
                            <p style="font-size:0.7rem;color:{{ $vErr?'#dc2626':($fromN?'#15803d':'#9ca3af') }};margin:0 0 0.2rem;">🌡️ Temperature</p>
                            <input type="number" name="vital_signs[temperature]"
                                   value="{{ $vVal }}"
                                   min="30" max="45" step="0.1" placeholder="36.6"
                                   style="width:100%;border:none;background:transparent;font-size:0.875rem;font-weight:600;color:#111827;outline:none;box-sizing:border-box;">
                        </div>
                        <p style="font-size:0.68rem;color:{{ $vErr?'#dc2626':'#9ca3af' }};margin:0.2rem 0.25rem 0;">
                            @error('vital_signs.temperature'){{ $message }}@else 30–45 °C @enderror
                        </p>
                    </div>

                    {{-- Weight --}}
                    @php
                        $vErr  = $errors->has('vital_signs.weight');
                        $vVal  = old('vital_signs.weight', $nurseVitals['weight'] ?? '');
                        $fromN = !old('vital_signs.weight') && !empty($nurseVitals['weight']);
                    @endphp
                    <div>
                        <div style="background:{{ $vErr?'#fef2f2':($fromN?'#f0fdf4':'#f9fafb') }};border:1.5px solid {{ $vErr?'#fca5a5':($fromN?'#86efac':'#e5e7eb') }};border-radius:0.875rem;padding:0.625rem 0.75rem;">
                            <p style="font-size:0.7rem;color:{{ $vErr?'#dc2626':($fromN?'#15803d':'#9ca3af') }};margin:0 0 0.2rem;">⚖️ Weight</p>
                            <input type="number" name="vital_signs[weight]"
                                   value="{{ $vVal }}"
                                   min="1" max="300" step="0.1" placeholder="70"
                                   style="width:100%;border:none;background:transparent;font-size:0.875rem;font-weight:600;color:#111827;outline:none;box-sizing:border-box;">
                        </div>
                        <p style="font-size:0.68rem;color:{{ $vErr?'#dc2626':'#9ca3af' }};margin:0.2rem 0.25rem 0;">
                            @error('vital_signs.weight'){{ $message }}@else 1–300 kg @enderror
                        </p>
                    </div>
                </div>
            </div>

            <button type="submit"
                    style="width:100%;padding:0.75rem;background:linear-gradient(135deg,#1d4ed8,#3b82f6);color:white;font-weight:700;font-size:0.9rem;border:none;border-radius:0.875rem;cursor:pointer;box-shadow:0 4px 14px -2px rgba(59,130,246,0.4);"
                    onmouseover="this.style.opacity='0.9'" onmouseout="this.style.opacity='1'">
                Save Medical Record
            </button>
        </form>
    </div>
    @endif

    {{-- ── CONFIRMED ── --}}
    @elseif($appointment->status === 'confirmed')

    <div style="background:#f0fdf4;border:1.5px solid #bbf7d0;border-radius:1.25rem;padding:1.25rem;display:flex;align-items:center;gap:0.875rem;">
        <div style="width:2.5rem;height:2.5rem;background:#dcfce7;border-radius:0.75rem;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <svg style="width:1.25rem;height:1.25rem;color:#15803d;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <div>
            <p style="font-size:0.875rem;font-weight:700;color:#15803d;margin:0;">Appointment Confirmed</p>
            <p style="font-size:0.75rem;color:#16a34a;margin:0.1rem 0 0;">Waiting for patient to check in at reception.</p>
        </div>
    </div>

    {{-- ── COMPLETED / CANCELLED / NO SHOW ── --}}
    @else

    <div style="background:white;border-radius:1.25rem;border:1.5px solid #f3f4f6;padding:2rem;text-align:center;box-shadow:0 1px 3px rgba(0,0,0,0.05);">
        <div style="width:3.5rem;height:3.5rem;background:{{ $sBg }};border-radius:1rem;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;border:1.5px solid {{ $sBorder }};">
            @if($appointment->status === 'completed')
                <svg style="width:1.75rem;height:1.75rem;color:{{ $sFg }};" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            @elseif($appointment->status === 'cancelled')
                <svg style="width:1.75rem;height:1.75rem;color:{{ $sFg }};" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            @else
                <svg style="width:1.75rem;height:1.75rem;color:{{ $sFg }};" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            @endif
        </div>
        <p style="font-size:1rem;font-weight:700;color:{{ $sFg }};margin:0 0 0.35rem;">{{ $sLabel }}</p>
        <p style="font-size:0.82rem;color:#9ca3af;margin:0;">
            @if($appointment->status === 'completed') This visit has been completed successfully.
            @elseif($appointment->status === 'cancelled') This appointment was cancelled.
                @if($appointment->cancellation_reason)
                <br><span style="color:#6b7280;">Reason: {{ $appointment->cancellation_reason }}</span>
                @endif
            @else Patient did not show up for this appointment.
            @endif
        </p>
    </div>

    @endif

</div>
</div>

<script>
// Blood pressure: digits and "/" only, auto-insert "/" after 3 digits
const bp = document.getElementById('vs_bp');
if (bp) {
    bp.addEventListener('keydown', e => {
        const allowed = ['Backspace','Delete','ArrowLeft','ArrowRight','Tab'];
        if (allowed.includes(e.key)) return;
        if (!/[\d\/]/.test(e.key)) { e.preventDefault(); return; }
        // Auto "/" after 3 digits
        if (/\d/.test(e.key) && bp.value.length === 3 && !bp.value.includes('/')) {
            bp.value += '/';
        }
    });
    bp.addEventListener('paste', e => e.preventDefault());
}
</script>
@endsection
