@extends('layouts.app')
@section('title', 'Patients')

@section('content')

<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-2xl font-bold text-gray-900">Patients</h2>
        <p class="text-gray-500 text-sm mt-1">{{ $patients->total() }} patient{{ $patients->total() !== 1 ? 's' : '' }} registered</p>
    </div>
</div>

{{-- Search --}}
<div class="mb-4">
    <form method="GET" style="display:flex;align-items:center;gap:0.75rem;">
        <div style="position:relative;flex:1;max-width:20rem;">
            <svg style="position:absolute;left:0.75rem;top:50%;transform:translateY(-50%);width:1rem;height:1rem;color:#9ca3af;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Search by patient name..."
                   class="form-input text-sm" style="padding-left:2.25rem;">
        </div>
        <button type="submit" class="btn-primary text-sm">Search</button>
        @if(request('search'))
        <a href="{{ route('nurse.patients') }}" class="btn-secondary text-sm">Clear</a>
        @endif
    </form>
</div>

@if($patients->isEmpty())
    <div class="card text-center py-16">
        <div class="w-16 h-16 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
        </div>
        <p class="text-gray-500 font-medium">No patients found</p>
        <p class="text-gray-400 text-sm mt-1">Try a different search term</p>
    </div>
@else

{{-- Table --}}
<div style="background:white;border-radius:1.25rem;box-shadow:0 1px 3px 0 rgba(0,0,0,0.07),0 1px 2px -1px rgba(0,0,0,0.07);overflow:hidden;">
    <table class="w-full">
        <thead>
            <tr style="background:linear-gradient(135deg,#1e40af 0%,#2563eb 100%);">
                <th style="padding:0.875rem 1.25rem;text-align:left;font-size:0.75rem;font-weight:700;color:rgba(255,255,255,0.85);letter-spacing:0.06em;text-transform:uppercase;">Patient</th>
                <th style="padding:0.875rem 1rem;text-align:left;font-size:0.75rem;font-weight:700;color:rgba(255,255,255,0.85);letter-spacing:0.06em;text-transform:uppercase;">Gender / Age</th>
                <th style="padding:0.875rem 1rem;text-align:left;font-size:0.75rem;font-weight:700;color:rgba(255,255,255,0.85);letter-spacing:0.06em;text-transform:uppercase;">Blood</th>
                <th style="padding:0.875rem 1rem;text-align:left;font-size:0.75rem;font-weight:700;color:rgba(255,255,255,0.85);letter-spacing:0.06em;text-transform:uppercase;">Conditions</th>
                <th style="padding:0.875rem 1rem;text-align:center;font-size:0.75rem;font-weight:700;color:rgba(255,255,255,0.85);letter-spacing:0.06em;text-transform:uppercase;">Records</th>
                <th style="padding:0.875rem 1.25rem;text-align:right;font-size:0.75rem;font-weight:700;color:rgba(255,255,255,0.85);letter-spacing:0.06em;text-transform:uppercase;"></th>
            </tr>
        </thead>
        <tbody>
            @foreach($patients as $i => $patient)
            @php
                $avatarColors = [
                    ['#dbeafe','#1d4ed8'], ['#dcfce7','#15803d'], ['#f3e8ff','#7e22ce'],
                    ['#ffedd5','#c2410c'], ['#ccfbf1','#0f766e'], ['#fce7f3','#be185d'],
                ];
                [$bg, $fg] = $avatarColors[$i % count($avatarColors)];
            @endphp
            <tr style="border-bottom:1px solid #f3f4f6;transition:background 0.15s;"
                onmouseover="this.style.background='#f8faff'" onmouseout="this.style.background='white'">

                {{-- Patient --}}
                <td style="padding:1rem 1.25rem;">
                    <div style="display:flex;align-items:center;gap:0.75rem;">
                        @if($patient->avatar_url)
                            <img src="{{ $patient->avatar_url }}"
                                 style="width:2.75rem;height:2.75rem;border-radius:0.875rem;object-fit:cover;flex-shrink:0;border:2px solid #e5e7eb;"
                                 alt="{{ $patient->name }}">
                        @else
                            <div style="width:2.75rem;height:2.75rem;border-radius:0.875rem;background:{{ $bg }};display:flex;align-items:center;justify-content:center;font-weight:800;color:{{ $fg }};font-size:0.95rem;flex-shrink:0;">
                                {{ strtoupper(substr($patient->name, 0, 2)) }}
                            </div>
                        @endif
                        <div>
                            <p style="font-weight:700;color:#111827;font-size:0.9rem;margin:0;">{{ $patient->name }}</p>
                            <p style="font-size:0.75rem;color:#9ca3af;margin:0.1rem 0 0;">{{ $patient->email }}</p>
                        </div>
                    </div>
                </td>

                {{-- Gender / Age --}}
                <td style="padding:1rem;">
                    <div style="display:flex;align-items:center;gap:0.4rem;">
                        @if($patient->gender === 'male')
                            <span style="padding:0.25rem 0.6rem;background:#eff6ff;color:#1d4ed8;border-radius:0.5rem;font-size:0.75rem;font-weight:600;">♂ Male</span>
                        @elseif($patient->gender === 'female')
                            <span style="padding:0.25rem 0.6rem;background:#fdf2f8;color:#be185d;border-radius:0.5rem;font-size:0.75rem;font-weight:600;">♀ Female</span>
                        @else
                            <span style="font-size:0.8rem;color:#9ca3af;">—</span>
                        @endif
                        @if($patient->date_of_birth)
                            <span style="font-size:0.8rem;color:#6b7280;font-weight:500;">{{ $patient->date_of_birth->age }} yrs</span>
                        @endif
                    </div>
                </td>

                {{-- Blood --}}
                <td style="padding:1rem;">
                    @if($patient->patientProfile?->blood_type)
                        <span style="padding:0.3rem 0.65rem;background:#fef2f2;color:#dc2626;border-radius:0.5rem;font-size:0.8rem;font-weight:800;border:1px solid #fecaca;">
                            {{ $patient->patientProfile->blood_type }}
                        </span>
                    @else
                        <span style="font-size:0.8rem;color:#d1d5db;">—</span>
                    @endif
                </td>

                {{-- Conditions --}}
                <td style="padding:1rem;max-width:180px;">
                    @if($patient->patientProfile?->chronic_diseases)
                        <span style="font-size:0.8rem;color:#374151;" title="{{ $patient->patientProfile->chronic_diseases }}">
                            {{ Str::limit($patient->patientProfile->chronic_diseases, 40) }}
                        </span>
                    @elseif($patient->patientProfile?->allergies)
                        <span style="font-size:0.78rem;color:#d97706;font-weight:500;" title="Allergies: {{ $patient->patientProfile->allergies }}">
                            ⚠ {{ Str::limit($patient->patientProfile->allergies, 35) }}
                        </span>
                    @else
                        <span style="font-size:0.8rem;color:#d1d5db;">None</span>
                    @endif
                </td>

                {{-- Records Count --}}
                <td style="padding:1rem;text-align:center;">
                    <span style="display:inline-flex;align-items:center;justify-content:center;gap:0.35rem;padding:0.3rem 0.75rem;
                        background:{{ $patient->records_count > 0 ? '#eff6ff' : '#f9fafb' }};
                        color:{{ $patient->records_count > 0 ? '#1d4ed8' : '#9ca3af' }};
                        border-radius:0.625rem;font-size:0.8rem;font-weight:700;
                        border:1px solid {{ $patient->records_count > 0 ? '#bfdbfe' : '#e5e7eb' }};">
                        <svg style="width:0.85rem;height:0.85rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        {{ $patient->records_count }}
                    </span>
                </td>

                {{-- Action --}}
                <td style="padding:1rem 1.25rem;text-align:right;">
                    <a href="{{ route('nurse.records', $patient) }}"
                       style="display:inline-flex;align-items:center;gap:0.4rem;padding:0.45rem 1rem;background:linear-gradient(135deg,#1d4ed8,#3b82f6);color:white;font-size:0.8rem;font-weight:600;border-radius:0.625rem;text-decoration:none;box-shadow:0 2px 8px -2px rgba(59,130,246,0.5);"
                       onmouseover="this.style.opacity='0.88'" onmouseout="this.style.opacity='1'">
                        View Records
                        <svg style="width:0.85rem;height:0.85rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="p-4">{{ $patients->withQueryString()->links() }}</div>

@endif
@endsection
