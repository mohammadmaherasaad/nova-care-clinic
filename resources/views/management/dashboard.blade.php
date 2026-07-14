@extends('layouts.app')
@section('title', 'Analytics Dashboard')

@section('content')
@php
    $statusColors = [
        'confirmed'  => '#3b82f6',
        'completed'  => '#22c55e',
        'cancelled'  => '#ef4444',
        'checked_in' => '#14b8a6',
        'pending_reassignment' => '#a855f7',
    ];
    $months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
@endphp

<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-900">Analytics Dashboard</h2>
    <p class="text-sm text-gray-400 mt-1">{{ now()->format('l, d F Y') }}</p>
</div>

{{-- ══════════════════════════════════════
     KPIs
══════════════════════════════════════ --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    @foreach([
        ['icon'=>'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z','bg'=>'bg-blue-100','fg'=>'text-blue-600','val'=>$kpis['total_patients'],'label'=>'Total Patients'],
        ['icon'=>'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z','bg'=>'bg-teal-100','fg'=>'text-teal-600','val'=>$kpis['today_appointments'],'label'=>"Today's Appointments"],
        ['icon'=>'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z','bg'=>'bg-green-100','fg'=>'text-green-600','val'=>$kpis['completed_visits'],'label'=>'Completed Visits'],
        ['icon'=>'M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636','bg'=>'bg-red-100','fg'=>'text-red-500','val'=>$kpis['cancellation_rate'].'%','label'=>'Cancellation Rate'],
        ['icon'=>'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z','bg'=>'bg-emerald-100','fg'=>'text-emerald-600','val'=>'JD '.number_format($kpis['monthly_revenue'],0),'label'=>'Monthly Revenue'],
        ['icon'=>'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z','bg'=>'bg-yellow-100','fg'=>'text-yellow-600','val'=>'JD '.number_format($kpis['pending_payments'],0),'label'=>'Pending ('.$kpis['pending_count'].')'],
        ['icon'=>'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z','bg'=>'bg-purple-100','fg'=>'text-purple-600','val'=>$overview['new_patients_month'],'label'=>'New Patients / Month'],
        ['icon'=>'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2','bg'=>'bg-orange-100','fg'=>'text-orange-600','val'=>'JD '.number_format($overview['daily_revenue'],0),'label'=>"Today's Revenue"],
    ] as $kpi)
    <div class="stat-card">
        <div class="w-11 h-11 {{ $kpi['bg'] }} rounded-xl flex items-center justify-center flex-shrink-0">
            <svg class="w-5 h-5 {{ $kpi['fg'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $kpi['icon'] }}"/></svg>
        </div>
        <div>
            <p class="text-2xl font-bold text-gray-900">{{ $kpi['val'] }}</p>
            <p class="text-xs text-gray-400">{{ $kpi['label'] }}</p>
        </div>
    </div>
    @endforeach
</div>

{{-- ══════════════════════════════════════
     SECTION 1 — Overview
══════════════════════════════════════ --}}
<div class="card mb-6">
    <h3 class="font-semibold text-gray-900 mb-5">1. Overview — {{ now()->format('F Y') }}</h3>
    <div class="grid grid-cols-3 lg:grid-cols-6 gap-3 text-center">
        @foreach([
            ['label'=>'Patients Today',       'val'=>$overview['patients_today'],  'color'=>'#3b82f6'],
            ['label'=>'Patients This Week',   'val'=>$overview['patients_week'],   'color'=>'#14b8a6'],
            ['label'=>'Patients This Month',  'val'=>$overview['patients_month'],  'color'=>'#6366f1'],
            ['label'=>'Appointments / Month', 'val'=>$overview['appts_month'],     'color'=>'#374151'],
            ['label'=>'Completed',            'val'=>$overview['completed_month'], 'color'=>'#22c55e'],
            ['label'=>'Cancelled',            'val'=>$overview['cancelled_month'], 'color'=>'#ef4444'],
        ] as $item)
        <div class="bg-gray-50 rounded-xl p-4">
            <p class="text-2xl font-bold" style="color:{{ $item['color'] }}">{{ $item['val'] }}</p>
            <p class="text-xs text-gray-400 mt-1 leading-tight">{{ $item['label'] }}</p>
        </div>
        @endforeach
    </div>
</div>

{{-- ══════════════════════════════════════
     SECTION 2 — Appointments
══════════════════════════════════════ --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">

    {{-- 2a: Status Distribution --}}
    <div class="card">
        <h3 class="font-semibold text-gray-900 mb-1">2a. Appointment Status</h3>
        <p class="text-xs text-gray-400 mb-5">All time distribution</p>
        @php $totalAppts = $apptsByStatus->sum() ?: 1; @endphp
        <div class="space-y-3">
            @foreach(['confirmed'=>'Confirmed','completed'=>'Completed','cancelled'=>'Cancelled','checked_in'=>'Checked In'] as $key=>$label)
            @php $cnt = $apptsByStatus->get($key,0); $pct = round(($cnt/$totalAppts)*100); @endphp
            <div>
                <div class="flex justify-between text-sm mb-1">
                    <span class="text-gray-600">{{ $label }}</span>
                    <span class="font-semibold text-gray-900">{{ $cnt }} <span class="text-gray-400 font-normal text-xs">({{ $pct }}%)</span></span>
                </div>
                <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                    <div class="h-full rounded-full" style="width:{{ $pct }}%;background:{{ $statusColors[$key] ?? '#9ca3af' }}"></div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- 2b: Busiest Hours --}}
    <div class="card">
        <h3 class="font-semibold text-gray-900 mb-1">2b. Busiest Hours</h3>
        <p class="text-xs text-gray-400 mb-4">Frequency by time of day</p>
        @php $maxH = $apptsByHour->max() ?: 1; @endphp
        <div class="flex items-end gap-1 h-32">
            @foreach($apptsByHour as $hour => $count)
            @php $h = $count > 0 ? max(4, ($count/$maxH)*112) : 4; @endphp
            <div class="flex-1 flex flex-col items-center gap-1">
                <div class="w-full rounded-t-sm" style="height:{{ $h }}px;background:{{ $count>0?'#818cf8':'#f3f4f6' }}"></div>
                <span class="text-gray-400" style="font-size:0.55rem">{{ sprintf('%02d',$hour) }}</span>
            </div>
            @endforeach
        </div>
        @php $peakHour = $apptsByHour->sortDesc()->keys()->first(); @endphp
        <p class="text-xs text-gray-400 mt-3">Peak hour: <span class="font-semibold text-indigo-600">{{ sprintf('%02d:00',$peakHour) }}</span></p>
    </div>

    {{-- 2c: Monthly Trend --}}
    <div class="card">
        <h3 class="font-semibold text-gray-900 mb-1">2c. Monthly Trend</h3>
        <p class="text-xs text-gray-400 mb-4">Appointments per month — {{ now()->year }}</p>
        @php $maxM = $apptsByMonth->max() ?: 1; @endphp
        <div class="flex items-end gap-1 h-32">
            @foreach($months as $i => $label)
            @php $v = $apptsByMonth->get(str_pad($i+1,2,'0',STR_PAD_LEFT),0); $h = $v>0?max(4,($v/$maxM)*112):4; $isCur=($i+1)===now()->month; @endphp
            <div class="flex-1 flex flex-col items-center gap-1">
                <div class="w-full rounded-t-sm" style="height:{{ $h }}px;background:{{ $isCur?'#2563eb':($v>0?'#bfdbfe':'#f3f4f6') }}"></div>
                <span class="{{ $isCur?'font-bold':'text-gray-400' }}" style="font-size:0.55rem;color:{{ $isCur?'#2563eb':'' }}">{{ $label }}</span>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- ══════════════════════════════════════
     SECTION 3 — Doctor Performance
══════════════════════════════════════ --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">

    {{-- 3a: Revenue by Doctor --}}
    <div class="card">
        <h3 class="font-semibold text-gray-900 mb-1">3a. Revenue by Doctor</h3>
        <p class="text-xs text-gray-400 mb-5">Total collected</p>
        @php $maxRev = $doctorPerformance->max('revenue') ?: 1; @endphp
        <div class="space-y-3">
            @forelse($doctorPerformance->where('revenue','>',0)->take(6) as $doc)
            <div>
                <div class="flex justify-between text-sm mb-1">
                    <span class="text-gray-700 font-medium truncate">{{ $doc->name }}</span>
                    <span class="font-bold text-gray-900 ml-2 flex-shrink-0">JD {{ number_format($doc->revenue,0) }}</span>
                </div>
                <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                    <div class="h-full rounded-full" style="width:{{ ($doc->revenue/$maxRev)*100 }}%;background:#10b981"></div>
                </div>
            </div>
            @empty
            <p class="text-gray-400 text-sm text-center py-4">No revenue data yet.</p>
            @endforelse
        </div>
    </div>

    {{-- 3b: Doctor Table --}}
    <div class="card p-0 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100">
            <h3 class="font-semibold text-gray-900">3b. Doctor Performance</h3>
            <p class="text-xs text-gray-400 mt-0.5">Completed, cancellation %, today's load</p>
        </div>
        <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead><tr class="bg-gray-50"><th class="text-left px-4 py-2.5 text-xs font-semibold text-gray-400 uppercase">Doctor</th><th class="text-center px-3 py-2.5 text-xs font-semibold text-gray-400 uppercase">Done</th><th class="text-center px-3 py-2.5 text-xs font-semibold text-gray-400 uppercase">Cancel%</th><th class="text-center px-3 py-2.5 text-xs font-semibold text-gray-400 uppercase">Today</th></tr></thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($doctorPerformance as $doc)
                <tr class="hover:bg-gray-50/50">
                    <td class="px-4 py-3"><p class="font-medium text-gray-900 text-xs leading-tight">{{ $doc->name }}</p><p class="text-xs text-gray-400">{{ $doc->doctorProfile?->specialty }}</p></td>
                    <td class="px-3 py-3 text-center font-bold text-green-600">{{ $doc->completed_appts }}</td>
                    <td class="px-3 py-3 text-center text-xs font-semibold {{ $doc->cancel_rate>20?'text-red-500':'text-gray-500' }}">{{ $doc->cancel_rate }}%</td>
                    <td class="px-3 py-3 text-center"><span class="text-xs font-semibold {{ $doc->today_appts>=8?'text-red-500':'text-gray-700' }}">{{ $doc->today_appts }}</span></td>
                </tr>
                @empty
                <tr><td colspan="4" class="px-4 py-8 text-center text-gray-400 text-sm">No data.</td></tr>
                @endforelse
            </tbody>
        </table>
        </div>
    </div>
</div>

{{-- ══════════════════════════════════════
     SECTION 5 — Patients
══════════════════════════════════════ --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">

    {{-- 5a: New vs Returning --}}
    <div class="card">
        <h3 class="font-semibold text-gray-900 mb-1">5a. New vs Returning</h3>
        <p class="text-xs text-gray-400 mb-5">Based on appointment history</p>
        @php $totalPat = ($newPatients + $returningPatients) ?: 1; @endphp
        <div class="space-y-4">
            @foreach([['New (1 visit)', $newPatients, '#f59e0b'], ['Returning (2+ visits)', $returningPatients, '#6366f1']] as [$lbl,$val,$color])
            @php $pct = round(($val/$totalPat)*100); @endphp
            <div>
                <div class="flex justify-between text-sm mb-1.5">
                    <span class="text-gray-600">{{ $lbl }}</span>
                    <span class="font-bold text-gray-900">{{ $val }} <span class="text-gray-400 font-normal text-xs">({{ $pct }}%)</span></span>
                </div>
                <div class="h-3 bg-gray-100 rounded-full overflow-hidden">
                    <div class="h-full rounded-full" style="width:{{ $pct }}%;background:{{ $color }}"></div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- 5b: Gender --}}
    <div class="card">
        <h3 class="font-semibold text-gray-900 mb-1">5b. Gender Distribution</h3>
        <p class="text-xs text-gray-400 mb-5">All registered patients</p>
        @php
            $male    = $genderDist->get('male', 0);
            $female  = $genderDist->get('female', 0);
            $unknown = $genderDist->get('unknown', $genderDist->get(null, 0));
            $gTotal  = ($male+$female+$unknown) ?: 1;
        @endphp
        <div class="space-y-4">
            @foreach([['Male', $male, '#3b82f6'], ['Female', $female, '#ec4899'], ['Unknown', $unknown, '#d1d5db']] as [$lbl,$val,$color])
            @php $pct = round(($val/$gTotal)*100); @endphp
            <div>
                <div class="flex justify-between text-sm mb-1.5">
                    <span class="text-gray-600">{{ $lbl }}</span>
                    <span class="font-bold text-gray-900">{{ $val }} <span class="text-gray-400 font-normal text-xs">({{ $pct }}%)</span></span>
                </div>
                <div class="h-3 bg-gray-100 rounded-full overflow-hidden">
                    <div class="h-full rounded-full" style="width:{{ $pct }}%;background:{{ $color }}"></div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- 5c: Age Groups --}}
    <div class="card">
        <h3 class="font-semibold text-gray-900 mb-1">5c. Age Groups</h3>
        <p class="text-xs text-gray-400 mb-4">Patient distribution by age</p>
        @php
            $maxAge = max(array_values($ageGroups)) ?: 1;
            $ageColors = ['#a78bfa','#60a5fa','#34d399','#f97316','#9ca3af'];
        @endphp
        <div class="flex items-end gap-2 h-28 mb-2">
            @foreach($ageGroups as $label => $count)
            @php $h = $count>0?max(4,($count/$maxAge)*96):4; $c = $ageColors[array_search($label,array_keys($ageGroups))]; @endphp
            <div class="flex-1 flex flex-col items-center gap-1">
                <span class="text-xs font-semibold text-gray-600">{{ $count }}</span>
                <div class="w-full rounded-t-sm" style="height:{{ $h }}px;background:{{ $c }}"></div>
                <span class="text-center leading-tight text-gray-400" style="font-size:0.55rem">{{ $label }}</span>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- ══════════════════════════════════════
     SECTION 6 — Services
══════════════════════════════════════ --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">

    <div class="card">
        <h3 class="font-semibold text-gray-900 mb-1">6. Most Requested Services</h3>
        <p class="text-xs text-gray-400 mb-5">Ranked by appointment count</p>
        @php $maxSvc = $serviceUsage->max('appointments_count') ?: 1; @endphp
        <div class="space-y-3">
            @forelse($serviceUsage->take(7) as $svc)
            <div>
                <div class="flex justify-between text-sm mb-1">
                    <span class="text-gray-700 truncate">{{ $svc->name }}</span>
                    <span class="font-bold text-gray-900 ml-2 flex-shrink-0">{{ $svc->appointments_count }}</span>
                </div>
                <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                    <div class="h-full rounded-full" style="width:{{ $svc->appointments_count>0?($svc->appointments_count/$maxSvc)*100:2 }}%;background:#f59e0b"></div>
                </div>
            </div>
            @empty
            <p class="text-gray-400 text-sm text-center py-4">No services found.</p>
            @endforelse
        </div>
    </div>

    <div class="card p-0 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100">
            <h3 class="font-semibold text-gray-900">Service Details</h3>
        </div>
        <table class="w-full text-sm">
            <thead><tr class="bg-gray-50"><th class="text-left px-5 py-2.5 text-xs font-semibold text-gray-400 uppercase">Service</th><th class="text-center px-4 py-2.5 text-xs font-semibold text-gray-400 uppercase">Bookings</th><th class="text-right px-5 py-2.5 text-xs font-semibold text-gray-400 uppercase">Price</th></tr></thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($serviceUsage as $svc)
                <tr class="hover:bg-gray-50/50">
                    <td class="px-5 py-3 font-medium text-gray-900">{{ $svc->name }}</td>
                    <td class="px-4 py-3 text-center font-bold {{ $svc->appointments_count===0?'text-gray-300':'text-blue-600' }}">{{ $svc->appointments_count }}</td>
                    <td class="px-5 py-3 text-right text-gray-500">JD {{ number_format($svc->price,0) }}</td>
                </tr>
                @empty
                <tr><td colspan="3" class="px-5 py-8 text-center text-gray-400">No services.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>


{{-- ══════════════════════════════════════
     Doctor Cancellations & Reassignments
══════════════════════════════════════ --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="card p-0 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <h3 class="font-semibold text-gray-900">Doctor Cancellations <span class="text-xs text-gray-400">(last 30 days)</span></h3>
            <span class="text-xs bg-red-100 text-red-600 px-2 py-0.5 rounded-full font-medium">{{ $cancelledAppointments->count() }}</span>
        </div>
        @if($cancelledAppointments->isEmpty())
            <div class="px-6 py-8 text-center text-gray-400 text-sm">No cancellations in the last 30 days.</div>
        @else
        <div class="divide-y divide-gray-50 max-h-64 overflow-y-auto">
            @foreach($cancelledAppointments as $appt)
            <div class="px-6 py-3">
                <p class="text-sm font-medium text-gray-900">{{ $appt->patient->name }}</p>
                <p class="text-xs text-red-500 mt-0.5">Dr. {{ $appt->cancelledBy?->name }} · {{ $appt->cancelled_at?->format('d M') }}</p>
                @if($appt->cancellation_reason)<p class="text-xs text-gray-400 italic">"{{ $appt->cancellation_reason }}"</p>@endif
            </div>
            @endforeach
        </div>
        @endif
    </div>

    <div class="card p-0 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <h3 class="font-semibold text-gray-900">Reassignments <span class="text-xs text-gray-400">(last 30 days)</span></h3>
            <span class="text-xs bg-purple-100 text-purple-600 px-2 py-0.5 rounded-full font-medium">{{ $reassignedAppointments->count() }}</span>
        </div>
        @if($reassignedAppointments->isEmpty())
            <div class="px-6 py-8 text-center text-gray-400 text-sm">No reassignments in the last 30 days.</div>
        @else
        <div class="divide-y divide-gray-50 max-h-64 overflow-y-auto">
            @foreach($reassignedAppointments as $appt)
            <div class="px-6 py-3">
                <p class="text-sm font-medium text-gray-900">{{ $appt->patient->name }}</p>
                <div class="flex items-center gap-1 text-xs text-gray-500 mt-0.5">
                    <span class="line-through text-red-400">{{ $appt->reassignedFromDoctor?->name }}</span>
                    <span>→</span>
                    <span class="font-medium text-blue-600">{{ $appt->doctor->name }}</span>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</div>

@endsection
