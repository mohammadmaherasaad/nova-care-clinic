@extends('layouts.app')
@section('title', 'My Medical Records')

@section('content')

{{-- Header --}}
<div style="display:flex;align-items:flex-end;justify-content:space-between;margin-bottom:1.75rem;flex-wrap:wrap;gap:1rem;">
    <div>
        <h2 style="font-size:1.6rem;font-weight:800;color:#111827;margin:0;">My Medical Records</h2>
        <p style="color:#9ca3af;font-size:0.875rem;margin:0.3rem 0 0;">Your complete health history from all visits</p>
    </div>
    @if(!$records->isEmpty())
    <div style="display:flex;align-items:center;gap:0.5rem;padding:0.5rem 1rem;background:#eff6ff;border:1.5px solid #bfdbfe;border-radius:0.875rem;">
        <svg style="width:1rem;height:1rem;color:#2563eb;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        <span style="font-size:0.82rem;font-weight:700;color:#1d4ed8;">{{ $records->flatten()->count() }} total records</span>
    </div>
    @endif
</div>

@if($records->isEmpty())
<div style="background:white;border-radius:1.5rem;padding:5rem 2rem;text-align:center;border:2px dashed #e5e7eb;">
    <div style="width:5rem;height:5rem;background:linear-gradient(135deg,#eff6ff,#dbeafe);border-radius:1.25rem;display:flex;align-items:center;justify-content:center;margin:0 auto 1.25rem;">
        <svg style="width:2.5rem;height:2.5rem;color:#3b82f6;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
        </svg>
    </div>
    <p style="font-size:1.1rem;font-weight:700;color:#374151;margin:0 0 0.4rem;">No medical records yet</p>
    <p style="color:#9ca3af;font-size:0.875rem;margin:0;">Your records will appear here after your first completed appointment</p>
</div>

@else
<div style="display:flex;flex-direction:column;gap:2rem;">
    @foreach($records as $doctorId => $doctorRecords)
    @php $doctor = $doctorRecords->first()->doctor; @endphp

    {{-- Doctor Section --}}
    <div style="border-radius:1.5rem;overflow:hidden;box-shadow:0 4px 24px -4px rgba(0,0,0,0.08);border:1.5px solid #f3f4f6;">

        {{-- Doctor Header --}}
        <div style="background:linear-gradient(135deg,#1e40af 0%,#2563eb 60%,#3b82f6 100%);padding:1.25rem 1.75rem;display:flex;align-items:center;gap:1.25rem;">
            @if($doctor->avatar_url)
                <img src="{{ $doctor->avatar_url }}" style="width:3.25rem;height:3.25rem;border-radius:0.875rem;object-fit:cover;border:3px solid rgba(255,255,255,0.4);flex-shrink:0;">
            @else
                <div style="width:3.25rem;height:3.25rem;border-radius:0.875rem;background:rgba(255,255,255,0.2);display:flex;align-items:center;justify-content:center;font-size:1.1rem;font-weight:800;color:white;flex-shrink:0;border:3px solid rgba(255,255,255,0.25);">
                    {{ strtoupper(substr($doctor->name, 0, 2)) }}
                </div>
            @endif
            <div style="flex:1;">
                <p style="font-size:1.05rem;font-weight:800;color:white;margin:0;">{{ $doctor->name }}</p>
                <p style="font-size:0.8rem;color:rgba(255,255,255,0.75);margin:0.2rem 0 0;">{{ $doctor->doctorProfile?->specialty ?? 'General' }}</p>
            </div>
            <span style="background:rgba(255,255,255,0.15);border:1px solid rgba(255,255,255,0.25);color:white;font-size:0.78rem;font-weight:700;padding:0.35rem 0.875rem;border-radius:2rem;">
                {{ $doctorRecords->count() }} visit{{ $doctorRecords->count() !== 1 ? 's' : '' }}
            </span>
        </div>

        {{-- Records Timeline --}}
        <div style="background:white;">
            @foreach($doctorRecords as $i => $record)
            <div style="padding:1.5rem 1.75rem;{{ !$loop->last ? 'border-bottom:1px solid #f3f4f6;' : '' }}position:relative;">

                {{-- Date strip --}}
                <div style="display:flex;align-items:center;gap:0.875rem;margin-bottom:1.25rem;">
                    <div style="display:flex;align-items:center;gap:0.5rem;background:#f8faff;border:1.5px solid #e0e7ff;border-radius:0.75rem;padding:0.4rem 0.875rem;">
                        <svg style="width:0.875rem;height:0.875rem;color:#4f46e5;flex-shrink:0;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span style="font-size:0.8rem;font-weight:700;color:#4f46e5;">{{ $record->created_at->format('d M Y') }}</span>
                        <span style="color:#c7d2fe;font-size:0.75rem;">{{ $record->created_at->format('h:i A') }}</span>
                    </div>
                    <div style="flex:1;height:1px;background:linear-gradient(to right,#e0e7ff,transparent);"></div>
                    <span style="font-size:0.75rem;color:#9ca3af;">{{ $record->created_at->diffForHumans() }}</span>
                </div>

                {{-- Record Content --}}
                <div style="display:grid;grid-template-columns:1fr;gap:0.875rem;">

                    {{-- Diagnosis --}}
                    @if($record->diagnosis)
                    <div style="background:linear-gradient(135deg,#fef2f2,#fff5f5);border:1.5px solid #fecaca;border-radius:1rem;padding:1rem 1.25rem;">
                        <div style="display:flex;align-items:center;gap:0.5rem;margin-bottom:0.5rem;">
                            <div style="width:1.5rem;height:1.5rem;background:#fee2e2;border-radius:0.375rem;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <svg style="width:0.875rem;height:0.875rem;color:#dc2626;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            </div>
                            <span style="font-size:0.7rem;font-weight:800;color:#dc2626;text-transform:uppercase;letter-spacing:0.07em;">Diagnosis</span>
                        </div>
                        <p style="font-size:0.9rem;color:#7f1d1d;margin:0;line-height:1.6;font-weight:500;">{{ $record->diagnosis }}</p>
                    </div>
                    @endif

                    @if($record->prescription || $record->treatment_plan)
                    <div style="display:grid;grid-template-columns:{{ ($record->prescription && $record->treatment_plan) ? '1fr 1fr' : '1fr' }};gap:0.875rem;">
                        {{-- Prescription --}}
                        @if($record->prescription)
                        <div style="background:linear-gradient(135deg,#f0fdf4,#f7fffe);border:1.5px solid #bbf7d0;border-radius:1rem;padding:1rem 1.25rem;">
                            <div style="display:flex;align-items:center;gap:0.5rem;margin-bottom:0.5rem;">
                                <div style="width:1.5rem;height:1.5rem;background:#dcfce7;border-radius:0.375rem;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                    <svg style="width:0.875rem;height:0.875rem;color:#16a34a;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                                </div>
                                <span style="font-size:0.7rem;font-weight:800;color:#16a34a;text-transform:uppercase;letter-spacing:0.07em;">Prescription</span>
                            </div>
                            <p style="font-size:0.875rem;color:#14532d;margin:0;line-height:1.6;">{{ $record->prescription }}</p>
                        </div>
                        @endif

                        {{-- Treatment Plan --}}
                        @if($record->treatment_plan)
                        <div style="background:linear-gradient(135deg,#eff6ff,#f0f7ff);border:1.5px solid #bfdbfe;border-radius:1rem;padding:1rem 1.25rem;">
                            <div style="display:flex;align-items:center;gap:0.5rem;margin-bottom:0.5rem;">
                                <div style="width:1.5rem;height:1.5rem;background:#dbeafe;border-radius:0.375rem;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                    <svg style="width:0.875rem;height:0.875rem;color:#2563eb;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                                </div>
                                <span style="font-size:0.7rem;font-weight:800;color:#2563eb;text-transform:uppercase;letter-spacing:0.07em;">Treatment Plan</span>
                            </div>
                            <p style="font-size:0.875rem;color:#1e3a8a;margin:0;line-height:1.6;">{{ $record->treatment_plan }}</p>
                        </div>
                        @endif
                    </div>
                    @endif

                    {{-- Notes --}}
                    @if($record->notes)
                    <div style="background:#fafafa;border:1.5px solid #e5e7eb;border-radius:1rem;padding:0.875rem 1.25rem;display:flex;gap:0.75rem;align-items:flex-start;">
                        <svg style="width:1rem;height:1rem;color:#9ca3af;flex-shrink:0;margin-top:0.15rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/></svg>
                        <p style="font-size:0.85rem;color:#6b7280;margin:0;line-height:1.6;font-style:italic;">{{ $record->notes }}</p>
                    </div>
                    @endif

                    {{-- Vital Signs --}}
                    @if($record->vital_signs && collect($record->vital_signs)->filter()->isNotEmpty())
                    <div>
                        <p style="font-size:0.7rem;font-weight:700;color:#6b7280;text-transform:uppercase;letter-spacing:0.07em;margin:0 0 0.625rem;">Vital Signs</p>
                        <div style="display:flex;flex-wrap:wrap;gap:0.625rem;">
                            @foreach([
                                'blood_pressure' => ['#fef2f2','#dc2626','#fecaca','💓','BP'],
                                'heart_rate'     => ['#fff1f2','#e11d48','#fecdd3','❤️','HR'],
                                'temperature'    => ['#fffbeb','#d97706','#fde68a','🌡️','Temp'],
                                'weight'         => ['#f0fdf4','#16a34a','#bbf7d0','⚖️','Weight'],
                            ] as $key => [$bg,$fg,$border,$icon,$label])
                                @if(!empty($record->vital_signs[$key]))
                                <div style="background:{{ $bg }};border:1.5px solid {{ $border }};border-radius:0.875rem;padding:0.5rem 0.875rem;display:flex;align-items:center;gap:0.4rem;">
                                    <span style="font-size:0.85rem;">{{ $icon }}</span>
                                    <div>
                                        <p style="font-size:0.65rem;color:{{ $fg }};font-weight:600;text-transform:uppercase;margin:0;opacity:0.75;letter-spacing:0.04em;">{{ $label }}</p>
                                        <p style="font-size:0.9rem;font-weight:800;color:{{ $fg }};margin:0;line-height:1.1;">{{ $record->vital_signs[$key] }}</p>
                                    </div>
                                </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                    @endif

                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endforeach
</div>
@endif
@endsection
