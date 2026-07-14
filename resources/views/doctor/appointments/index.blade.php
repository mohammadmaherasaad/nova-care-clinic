@extends('layouts.app')
@section('title', 'My Appointments')

@section('content')

{{-- Header --}}
<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-900">Appointments</h2>
    <p class="text-sm text-gray-500 mt-1">Manage and track your patient appointments</p>
</div>

{{-- Stats Row --}}
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:1rem;margin-bottom:1.5rem;">
    @php
    $statCards = [
        ['label'=>'Today',     'value'=>$stats['today'],     'bg'=>'#eff6ff','fg'=>'#1d4ed8','icon'=>'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
        ['label'=>'Upcoming',  'value'=>$stats['upcoming'],  'bg'=>'#f0fdf4','fg'=>'#15803d','icon'=>'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
        ['label'=>'Completed', 'value'=>$stats['completed'], 'bg'=>'#ecfdf5','fg'=>'#065f46','icon'=>'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
        ['label'=>'Cancelled', 'value'=>$stats['cancelled'], 'bg'=>'#fef2f2','fg'=>'#dc2626','icon'=>'M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z'],
    ];
    @endphp
    @foreach($statCards as $card)
    <div style="background:white;border-radius:1rem;padding:1.25rem 1.5rem;border:1.5px solid #f3f4f6;display:flex;align-items:center;gap:1rem;box-shadow:0 1px 3px rgba(0,0,0,0.05);">
        <div style="width:2.75rem;height:2.75rem;border-radius:0.875rem;background:{{ $card['bg'] }};display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <svg style="width:1.35rem;height:1.35rem;color:{{ $card['fg'] }};" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $card['icon'] }}"/>
            </svg>
        </div>
        <div>
            <p style="font-size:1.6rem;font-weight:800;color:#111827;margin:0;line-height:1;">{{ $card['value'] }}</p>
            <p style="font-size:0.78rem;color:#6b7280;margin:0.15rem 0 0;">{{ $card['label'] }}</p>
        </div>
    </div>
    @endforeach
</div>

{{-- Filters --}}
<div style="background:white;border-radius:1rem;padding:1rem 1.25rem;margin-bottom:1.25rem;border:1.5px solid #f3f4f6;box-shadow:0 1px 3px rgba(0,0,0,0.04);">
    <form method="GET" style="display:flex;align-items:center;gap:0.75rem;flex-wrap:wrap;">
        <select name="status" class="form-select" style="width:11rem;font-size:0.875rem;">
            <option value="">All Status</option>
            @foreach(['confirmed','completed','cancelled'] as $s)
                <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>
                    {{ ucfirst(str_replace('_', ' ', $s)) }}
                </option>
            @endforeach
        </select>
        <input type="date" name="date" value="{{ request('date') }}" class="form-input" style="width:11rem;font-size:0.875rem;">
        <button type="submit"
                style="padding:0.55rem 1.25rem;background:linear-gradient(135deg,#1d4ed8,#3b82f6);color:white;font-size:0.875rem;font-weight:600;border:none;border-radius:0.75rem;cursor:pointer;"
                onmouseover="this.style.opacity='0.9'" onmouseout="this.style.opacity='1'">
            Filter
        </button>
        @if(request('status') || request('date'))
        <a href="{{ route('doctor.appointments') }}"
           style="padding:0.55rem 1rem;background:white;color:#6b7280;font-size:0.875rem;font-weight:600;border:1.5px solid #e5e7eb;border-radius:0.75rem;text-decoration:none;"
           onmouseover="this.style.background='#f9fafb'" onmouseout="this.style.background='white'">
            Clear
        </a>
        @endif
    </form>
</div>

{{-- Table --}}
<div style="background:white;border-radius:1.25rem;border:1.5px solid #f3f4f6;overflow:hidden;box-shadow:0 1px 4px rgba(0,0,0,0.05);">
    <table style="width:100%;border-collapse:collapse;">
        <thead>
            <tr style="background:linear-gradient(135deg,#1e40af,#2563eb);">
                <th style="padding:0.875rem 1.25rem;text-align:left;font-size:0.72rem;font-weight:700;color:rgba(255,255,255,0.85);text-transform:uppercase;letter-spacing:0.06em;">Patient</th>
                <th style="padding:0.875rem 1rem;text-align:left;font-size:0.72rem;font-weight:700;color:rgba(255,255,255,0.85);text-transform:uppercase;letter-spacing:0.06em;">Date & Time</th>
                <th style="padding:0.875rem 1rem;text-align:left;font-size:0.72rem;font-weight:700;color:rgba(255,255,255,0.85);text-transform:uppercase;letter-spacing:0.06em;">Service</th>
                <th style="padding:0.875rem 1rem;text-align:center;font-size:0.72rem;font-weight:700;color:rgba(255,255,255,0.85);text-transform:uppercase;letter-spacing:0.06em;">Status</th>
                <th style="padding:0.875rem 1.25rem;text-align:right;font-size:0.72rem;font-weight:700;color:rgba(255,255,255,0.85);text-transform:uppercase;letter-spacing:0.06em;"></th>
            </tr>
        </thead>
        <tbody>
            @php $lastGroup = null; @endphp
            @forelse($appointments as $apt)
            @php
            $group = match($apt->status) {
                'checked_in'         => 'Waiting — In Clinic',
                'confirmed'          => 'Upcoming',
                'completed'          => 'Completed',
                'cancelled'          => 'Cancelled',
                default              => 'Other',
            };
            $groupStyle = match($group) {
                'Waiting — In Clinic' => ['#fffbeb','#d97706','⏳'],
                'Upcoming'            => ['#eff6ff','#1d4ed8','📅'],
                'Completed'           => ['#f0fdf4','#15803d','✅'],
                'Cancelled'           => ['#fef2f2','#dc2626','❌'],
                default               => ['#f9fafb','#6b7280','•'],
            };
            $statusStyle = match($apt->status) {
                'confirmed'  => ['#eff6ff','#1d4ed8','#bfdbfe'],
                'completed'  => ['#f0fdf4','#15803d','#bbf7d0'],
                'cancelled'  => ['#fef2f2','#dc2626','#fecaca'],
                'checked_in' => ['#f0fdf4','#0d9488','#99f6e4'],
                default      => ['#f9fafb','#6b7280','#e5e7eb'],
            };
            [$sBg,$sFg,$sBorder] = $statusStyle;
            [$gBg,$gFg,$gIcon]  = $groupStyle;
            $isToday = $apt->appointment_date->isToday();
            @endphp

            {{-- Group separator --}}
            @if($group !== $lastGroup)
            @php $lastGroup = $group; @endphp
            <tr>
                <td colspan="5" style="padding:0.6rem 1.25rem 0.4rem;background:{{ $gBg }};border-bottom:1px solid #f3f4f6;">
                    <span style="font-size:0.72rem;font-weight:800;color:{{ $gFg }};text-transform:uppercase;letter-spacing:0.08em;">
                        {{ $gIcon }} {{ $group }}
                    </span>
                </td>
            </tr>
            @endif

            <tr style="border-bottom:1px solid #f3f4f6;transition:background 0.12s;{{ $isToday ? 'background:#fafeff;' : '' }}"
                onmouseover="this.style.background='#f8faff'" onmouseout="this.style.background='{{ $isToday ? '#fafeff' : 'white' }}'">

                {{-- Patient --}}
                <td style="padding:1rem 1.25rem;">
                    <div style="display:flex;align-items:center;gap:0.75rem;">
                        @if($apt->patient->avatar_url)
                            <img src="{{ $apt->patient->avatar_url }}" style="width:2.5rem;height:2.5rem;border-radius:0.75rem;object-fit:cover;flex-shrink:0;" alt="">
                        @else
                            <div style="width:2.5rem;height:2.5rem;border-radius:0.75rem;background:#dbeafe;display:flex;align-items:center;justify-content:center;font-weight:800;color:#1d4ed8;font-size:0.8rem;flex-shrink:0;">
                                {{ strtoupper(substr($apt->patient->name, 0, 2)) }}
                            </div>
                        @endif
                        <div>
                            <p style="font-weight:700;color:#111827;font-size:0.88rem;margin:0;">{{ $apt->patient->name }}</p>
                            <p style="font-size:0.73rem;color:#9ca3af;margin:0.1rem 0 0;">{{ $apt->patient->email }}</p>
                        </div>
                    </div>
                </td>

                {{-- Date & Time --}}
                <td style="padding:1rem;">
                    <div style="display:flex;align-items:center;gap:0.625rem;">
                        @if($isToday)
                            <span style="display:inline-flex;padding:0.2rem 0.5rem;background:#dbeafe;color:#1d4ed8;border-radius:0.375rem;font-size:0.7rem;font-weight:700;">TODAY</span>
                        @endif
                        <div>
                            <p style="font-size:0.875rem;font-weight:600;color:#111827;margin:0;">{{ $apt->appointment_date->format('d M Y') }}</p>
                            <p style="font-size:0.75rem;color:#9ca3af;margin:0.1rem 0 0;">{{ \Carbon\Carbon::parse($apt->appointment_time)->format('h:i A') }}</p>
                        </div>
                    </div>
                </td>

                {{-- Service --}}
                <td style="padding:1rem;">
                    <span style="font-size:0.85rem;color:#374151;">{{ $apt->service?->name ?? 'General' }}</span>
                </td>

                {{-- Status --}}
                <td style="padding:1rem;text-align:center;">
                    <span style="display:inline-flex;align-items:center;gap:0.35rem;padding:0.3rem 0.875rem;background:{{ $sBg }};color:{{ $sFg }};border:1px solid {{ $sBorder }};border-radius:2rem;font-size:0.75rem;font-weight:700;white-space:nowrap;">
                        <span style="width:0.45rem;height:0.45rem;border-radius:50%;background:{{ $sFg }};flex-shrink:0;"></span>
                        {{ ucfirst(str_replace('_', ' ', $apt->status)) }}
                    </span>
                </td>

                {{-- Action --}}
                <td style="padding:1rem 1.25rem;text-align:right;">
                    <a href="{{ route('doctor.appointments.show', $apt) }}"
                       style="display:inline-flex;align-items:center;gap:0.35rem;padding:0.4rem 0.875rem;background:#f8faff;color:#1d4ed8;font-size:0.8rem;font-weight:600;border:1.5px solid #bfdbfe;border-radius:0.625rem;text-decoration:none;"
                       onmouseover="this.style.background='#eff6ff'" onmouseout="this.style.background='#f8faff'">
                        View
                        <svg style="width:0.8rem;height:0.8rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="padding:4rem;text-align:center;">
                    <div style="display:flex;flex-direction:column;align-items:center;gap:0.75rem;">
                        <div style="width:3rem;height:3rem;background:#f3f4f6;border-radius:0.875rem;display:flex;align-items:center;justify-content:center;">
                            <svg style="width:1.5rem;height:1.5rem;color:#d1d5db;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                        <p style="color:#6b7280;font-weight:500;margin:0;">No appointments found</p>
                        <p style="color:#9ca3af;font-size:0.85rem;margin:0;">Try changing the filters</p>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($appointments->hasPages())
    <div style="padding:1rem 1.25rem;border-top:1px solid #f3f4f6;">
        {{ $appointments->withQueryString()->links() }}
    </div>
    @endif
</div>

@endsection
