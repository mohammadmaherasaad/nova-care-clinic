@extends('layouts.app')
@section('title', 'Financial Reports')

@section('content')

<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-900">Financial Reports</h2>
    <p class="text-sm text-gray-400 mt-1">{{ now()->format('F Y') }}</p>
</div>

{{-- ══════════════════════════════════
     KPI Cards
══════════════════════════════════ --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="stat-card">
        <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center flex-shrink-0">
            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <div>
            <p class="text-xl font-bold text-gray-900">JD {{ number_format($summary['total_revenue'], 0) }}</p>
            <p class="text-xs text-gray-500">Total Revenue</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0">
            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        </div>
        <div>
            <p class="text-xl font-bold text-gray-900">JD {{ number_format($summary['monthly_revenue'], 0) }}</p>
            <p class="text-xs text-gray-500">This Month</p>
            @if($summary['growth'] !== null)
                <p class="text-xs font-semibold mt-0.5 {{ $summary['growth'] >= 0 ? 'text-green-600' : 'text-red-500' }}">
                    {{ $summary['growth'] >= 0 ? '▲' : '▼' }} {{ abs($summary['growth']) }}% vs last month
                </p>
            @endif
        </div>
    </div>

    <div class="stat-card">
        <div class="w-10 h-10 bg-yellow-100 rounded-xl flex items-center justify-center flex-shrink-0">
            <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <div>
            <p class="text-xl font-bold {{ $summary['pending_count'] > 0 ? 'text-yellow-600' : 'text-gray-900' }}">
                JD {{ number_format($summary['pending_amount'], 0) }}
            </p>
            <p class="text-xs text-gray-500">Pending ({{ $summary['pending_count'] }})</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="w-10 h-10 bg-purple-100 rounded-xl flex items-center justify-center flex-shrink-0">
            <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
        </div>
        <div>
            <p class="text-xl font-bold text-gray-900">JD {{ number_format($summary['last_month_revenue'], 0) }}</p>
            <p class="text-xs text-gray-500">Last Month</p>
        </div>
    </div>
</div>

{{-- ══════════════════════════════════
     Monthly Comparison (last 6 months)
══════════════════════════════════ --}}
<div class="card mb-6">
    <h3 class="font-semibold text-gray-900 mb-5">Monthly Revenue Comparison</h3>
    @php $maxComp = $monthlyComparison->max('revenue') ?: 1; @endphp

    {{-- Bar Chart --}}
    <div class="flex items-end gap-3 h-40 mb-4">
        @foreach($monthlyComparison as $month)
        @php $h = $month['revenue'] > 0 ? max(6, ($month['revenue'] / $maxComp) * 144) : 6; @endphp
        <div class="flex-1 flex flex-col items-center gap-2">
            <span class="text-xs font-semibold {{ $month['is_current'] ? 'text-blue-600' : 'text-gray-500' }}">
                JD {{ number_format($month['revenue'], 0) }}
            </span>
            <div class="w-full rounded-t-lg transition-all"
                 style="height:{{ $h }}px; background:{{ $month['is_current'] ? '#2563eb' : '#bfdbfe' }}"></div>
            <span class="text-xs text-center {{ $month['is_current'] ? 'text-blue-600 font-semibold' : 'text-gray-400' }}">
                {{ $month['label'] }}
            </span>
        </div>
        @endforeach
    </div>

    {{-- Comparison Table --}}
    <div class="grid grid-cols-3 lg:grid-cols-6 gap-3 pt-4 border-t border-gray-100">
        @foreach($monthlyComparison as $i => $month)
        @php
            $prev = $i > 0 ? $monthlyComparison[$i-1]['revenue'] : null;
            $diff = $prev !== null && $prev > 0 ? round((($month['revenue'] - $prev) / $prev) * 100, 1) : null;
        @endphp
        <div class="text-center p-3 rounded-xl {{ $month['is_current'] ? 'bg-blue-50 border border-blue-100' : 'bg-gray-50' }}">
            <p class="text-xs font-medium {{ $month['is_current'] ? 'text-blue-600' : 'text-gray-500' }} mb-1">{{ $month['label'] }}</p>
            <p class="text-sm font-bold {{ $month['is_current'] ? 'text-blue-700' : 'text-gray-900' }}">
                JD {{ number_format($month['revenue'], 0) }}
            </p>
            <p class="text-xs text-gray-400 mt-0.5">{{ $month['count'] }} invoices</p>
            @if($diff !== null)
                <p class="text-xs font-semibold mt-1 {{ $diff >= 0 ? 'text-green-600' : 'text-red-500' }}">
                    {{ $diff >= 0 ? '▲' : '▼' }} {{ abs($diff) }}%
                </p>
            @endif
        </div>
        @endforeach
    </div>
</div>

{{-- ══════════════════════════════════
     Revenue by Service + by Doctor
══════════════════════════════════ --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">

    {{-- Revenue by Service --}}
    <div class="card">
        <h3 class="font-semibold text-gray-900 mb-5">Revenue by Service</h3>
        @php $maxSvc = $revenueByService->max('total_revenue') ?: 1; @endphp
        @forelse($revenueByService as $item)
        <div class="mb-4">
            <div class="flex items-center justify-between mb-1.5">
                <div>
                    <span class="text-sm font-medium text-gray-900">{{ $item->service->name }}</span>
                    <span class="text-xs text-gray-400 ml-2">{{ $item->invoice_count }} visits</span>
                </div>
                <span class="text-sm font-bold text-gray-900">JD {{ number_format($item->total_revenue, 0) }}</span>
            </div>
            <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                <div class="h-full rounded-full" style="width:{{ ($item->total_revenue / $maxSvc) * 100 }}%; background:#8b5cf6"></div>
            </div>
        </div>
        @empty
        <p class="text-gray-400 text-sm text-center py-6">No service revenue data yet.</p>
        @endforelse
    </div>

    {{-- Revenue by Doctor --}}
    <div class="card">
        <h3 class="font-semibold text-gray-900 mb-5">Revenue by Doctor</h3>
        @php $maxDoc = $revenueByDoctor->max('total_revenue') ?: 1; @endphp
        @forelse($revenueByDoctor as $item)
        <div class="mb-4">
            <div class="flex items-center justify-between mb-1.5">
                <div class="flex items-center gap-2">
                    <div class="w-6 h-6 bg-blue-100 rounded-lg flex items-center justify-center text-xs font-bold text-blue-700 flex-shrink-0">
                        {{ strtoupper(substr($item->doctor?->name ?? '?', 0, 2)) }}
                    </div>
                    <div>
                        <span class="text-sm font-medium text-gray-900">{{ $item->doctor?->name }}</span>
                        <span class="text-xs text-gray-400 ml-1">· {{ $item->invoice_count }} invoices</span>
                    </div>
                </div>
                <span class="text-sm font-bold text-gray-900">JD {{ number_format($item->total_revenue, 0) }}</span>
            </div>
            <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                <div class="h-full rounded-full" style="width:{{ ($item->total_revenue / $maxDoc) * 100 }}%; background:#10b981"></div>
            </div>
        </div>
        @empty
        <p class="text-gray-400 text-sm text-center py-6">No doctor revenue data yet.</p>
        @endforelse
    </div>

</div>

{{-- ══════════════════════════════════
     Spline Revenue Chart
══════════════════════════════════ --}}
@php
    $monthLabels = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];

    // Build point arrays for SVG
    function buildSplinePath(array $values, float $w, float $h, float $pad): array {
        $n = count($values);
        if ($n === 0) return ['path'=>'','fill'=>'','pts'=>[]];
        $maxV = max($values) ?: 1;
        $plotW = $w - 2*$pad;
        $plotH = $h - 2*$pad;

        $pts = [];
        foreach ($values as $i => $v) {
            $x = $pad + ($n > 1 ? ($i/($n-1))*$plotW : $plotW/2);
            $y = $h - $pad - ($v/$maxV)*$plotH;
            $pts[] = [round($x,2), round($y,2)];
        }

        $t = 0.35;
        $path = "M {$pts[0][0]} {$pts[0][1]}";
        for ($i = 0; $i < $n-1; $i++) {
            $p0 = $i>0 ? $pts[$i-1] : $pts[$i];
            $p1 = $pts[$i];
            $p2 = $pts[$i+1];
            $p3 = $i<$n-2 ? $pts[$i+2] : $p2;
            $cp1x = round($p1[0]+($p2[0]-$p0[0])*$t,2);
            $cp1y = round($p1[1]+($p2[1]-$p0[1])*$t,2);
            $cp2x = round($p2[0]-($p3[0]-$p1[0])*$t,2);
            $cp2y = round($p2[1]-($p3[1]-$p1[1])*$t,2);
            $path .= " C {$cp1x},{$cp1y} {$cp2x},{$cp2y} {$p2[0]},{$p2[1]}";
        }

        $lastPt = end($pts);
        $fill = $path." L {$lastPt[0]},".($h-$pad)." L {$pts[0][0]},".($h-$pad)." Z";

        return ['path'=>$path,'fill'=>$fill,'pts'=>$pts];
    }

    $svgW = 900; $svgH = 220; $pad = 45;

    // Yearly data
    $yearlyValues = collect($monthLabels)->keys()
        ->map(fn($i) => (float)$revenueByMonth->get(str_pad($i+1,2,'0',STR_PAD_LEFT), 0))
        ->toArray();
    $yearlyChart = buildSplinePath($yearlyValues, $svgW, $svgH, $pad);
    $yearlyMax   = max($yearlyValues) ?: 1;

    // Monthly (daily) data
    $monthlyValues = $dailyRevenue->values()->toArray();
    $monthlyChart  = buildSplinePath($monthlyValues, $svgW, $svgH, $pad);
    $monthlyMax    = max($monthlyValues) ?: 1;
@endphp

<div class="card mb-6" x-data="{ view: 'yearly' }">
    <div class="flex items-center justify-between mb-5">
        <div>
            <h3 class="font-semibold text-gray-900">Revenue Chart</h3>
            <p class="text-xs text-gray-400 mt-0.5" x-show="view==='yearly'">Monthly — {{ now()->year }}</p>
            <p class="text-xs text-gray-400 mt-0.5" x-show="view==='monthly'">Daily — {{ now()->format('F Y') }}</p>
        </div>
        {{-- Toggle --}}
        <div class="flex gap-1 bg-gray-100 rounded-xl p-1">
            <button @click="view='monthly'"
                :class="view==='monthly' ? 'bg-white text-blue-600 shadow-sm font-semibold' : 'text-gray-500'"
                class="px-4 py-1.5 text-xs rounded-lg transition-all">
                This Month
            </button>
            <button @click="view='yearly'"
                :class="view==='yearly' ? 'bg-white text-blue-600 shadow-sm font-semibold' : 'text-gray-500'"
                class="px-4 py-1.5 text-xs rounded-lg transition-all">
                This Year
            </button>
        </div>
    </div>

    {{-- Yearly Spline --}}
    <div x-show="view==='yearly'">
        <svg viewBox="0 0 {{ $svgW }} {{ $svgH }}" class="w-full" style="height:220px">
            {{-- Grid lines --}}
            @for($g = 1; $g <= 4; $g++)
            @php $gy = $pad + ($g/4)*($svgH-2*$pad); @endphp
            <line x1="{{ $pad }}" y1="{{ $gy }}" x2="{{ $svgW-$pad }}" y2="{{ $gy }}" stroke="#f3f4f6" stroke-width="1"/>
            <text x="{{ $pad-6 }}" y="{{ $gy+4 }}" text-anchor="end" font-size="10" fill="#9ca3af">{{ number_format($yearlyMax*(1-$g/4),0) }}</text>
            @endfor

            {{-- Zero line --}}
            <line x1="{{ $pad }}" y1="{{ $svgH-$pad }}" x2="{{ $svgW-$pad }}" y2="{{ $svgH-$pad }}" stroke="#e5e7eb" stroke-width="1"/>

            {{-- Fill --}}
            <path d="{{ $yearlyChart['fill'] }}" fill="url(#blueGrad)" opacity="0.15"/>

            {{-- Line --}}
            <path d="{{ $yearlyChart['path'] }}" fill="none" stroke="#2563eb" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>

            {{-- Dots + values --}}
            @foreach($yearlyChart['pts'] as $i => $pt)
            @php $v = $yearlyValues[$i]; @endphp
            <circle cx="{{ $pt[0] }}" cy="{{ $pt[1] }}" r="4" fill="#2563eb" stroke="white" stroke-width="2"/>
            @if($v > 0)
            <text x="{{ $pt[0] }}" y="{{ $pt[1]-10 }}" text-anchor="middle" font-size="9" fill="#2563eb" font-weight="600">{{ number_format($v,0) }}</text>
            @endif
            @endforeach

            {{-- X-axis labels --}}
            @foreach($monthLabels as $i => $label)
            @php $x = $pad + ($i/11)*($svgW-2*$pad); @endphp
            <text x="{{ $x }}" y="{{ $svgH-$pad+16 }}" text-anchor="middle" font-size="10" fill="{{ ($i+1)===now()->month ? '#2563eb' : '#9ca3af' }}" font-weight="{{ ($i+1)===now()->month ? '700' : '400' }}">{{ $label }}</text>
            @endforeach

            <defs>
                <linearGradient id="blueGrad" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0%" stop-color="#2563eb"/>
                    <stop offset="100%" stop-color="#2563eb" stop-opacity="0"/>
                </linearGradient>
            </defs>
        </svg>
    </div>

    {{-- Monthly (daily) Spline --}}
    <div x-show="view==='monthly'">
        <svg viewBox="0 0 {{ $svgW }} {{ $svgH }}" class="w-full" style="height:220px">
            {{-- Grid lines --}}
            @for($g = 1; $g <= 4; $g++)
            @php $gy = $pad + ($g/4)*($svgH-2*$pad); @endphp
            <line x1="{{ $pad }}" y1="{{ $gy }}" x2="{{ $svgW-$pad }}" y2="{{ $gy }}" stroke="#f3f4f6" stroke-width="1"/>
            <text x="{{ $pad-6 }}" y="{{ $gy+4 }}" text-anchor="end" font-size="10" fill="#9ca3af">{{ number_format($monthlyMax*(1-$g/4),0) }}</text>
            @endfor

            <line x1="{{ $pad }}" y1="{{ $svgH-$pad }}" x2="{{ $svgW-$pad }}" y2="{{ $svgH-$pad }}" stroke="#e5e7eb" stroke-width="1"/>

            <path d="{{ $monthlyChart['fill'] }}" fill="url(#greenGrad)" opacity="0.15"/>
            <path d="{{ $monthlyChart['path'] }}" fill="none" stroke="#10b981" stroke-width="2.5" stroke-linecap="round"/>

            @foreach($monthlyChart['pts'] as $i => $pt)
            @php $v = $monthlyValues[$i]; $day = $i+1; @endphp
            @if($v > 0)
            <circle cx="{{ $pt[0] }}" cy="{{ $pt[1] }}" r="4" fill="#10b981" stroke="white" stroke-width="2"/>
            <text x="{{ $pt[0] }}" y="{{ $pt[1]-10 }}" text-anchor="middle" font-size="9" fill="#10b981" font-weight="600">{{ number_format($v,0) }}</text>
            @endif
            @endforeach

            {{-- X-axis: show every 5th day --}}
            @foreach($monthlyChart['pts'] as $i => $pt)
            @php $day = $i+1; @endphp
            @if($day === 1 || $day % 5 === 0 || $day === count($monthlyValues))
            <text x="{{ $pt[0] }}" y="{{ $svgH-$pad+16 }}" text-anchor="middle" font-size="10" fill="{{ $day===now()->day ? '#10b981' : '#9ca3af' }}" font-weight="{{ $day===now()->day ? '700' : '400' }}">{{ $day }}</text>
            @endif
            @endforeach

            <defs>
                <linearGradient id="greenGrad" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0%" stop-color="#10b981"/>
                    <stop offset="100%" stop-color="#10b981" stop-opacity="0"/>
                </linearGradient>
            </defs>
        </svg>
    </div>
</div>

{{-- ══════════════════════════════════
     Invoice History
══════════════════════════════════ --}}
<div class="card p-0 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
        <h3 class="font-semibold text-gray-900">Invoice History</h3>
        <form method="GET" class="flex gap-2">
            <select name="status" class="form-select text-sm py-1.5 w-32">
                <option value="">All</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="paid"    {{ request('status') === 'paid'    ? 'selected' : '' }}>Paid</option>
            </select>
            <button type="submit" class="btn-primary text-xs py-1.5 px-3">Filter</button>
            <a href="{{ route('management.financial') }}" class="btn-secondary text-xs py-1.5 px-3">Clear</a>
        </form>
    </div>
    <table class="w-full text-sm">
        <thead>
            <tr class="bg-gray-50 border-b border-gray-100">
                <th class="text-left px-6 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wide">Invoice #</th>
                <th class="text-left px-6 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wide">Patient</th>
                <th class="text-left px-6 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wide">Amount</th>
                <th class="text-left px-6 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wide">Status</th>
                <th class="text-left px-6 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wide">Date</th>
                <th class="text-left px-6 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wide">Doctor</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($documents as $doc)
            <tr class="hover:bg-gray-50/50 transition-colors">
                <td class="px-6 py-3.5 font-mono text-xs text-gray-400">{{ $doc->document_number }}</td>
                <td class="px-6 py-3.5 font-medium text-gray-900">{{ $doc->patient?->name ?? '—' }}</td>
                <td class="px-6 py-3.5 font-bold text-gray-900">JD {{ number_format($doc->amount, 2) }}</td>
                <td class="px-6 py-3.5">
                    @if($doc->status === 'paid')
                        <span class="inline-flex items-center gap-1 text-xs font-semibold text-green-700 bg-green-50 px-2 py-0.5 rounded-full">
                            <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span> Paid
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 text-xs font-semibold text-yellow-700 bg-yellow-50 px-2 py-0.5 rounded-full">
                            <span class="w-1.5 h-1.5 bg-yellow-400 rounded-full"></span> Pending
                        </span>
                    @endif
                </td>
                <td class="px-6 py-3.5 text-gray-400 text-xs">{{ $doc->created_at->format('d M Y') }}</td>
                <td class="px-6 py-3.5 text-gray-500">{{ $doc->createdBy?->name ?? '—' }}</td>
            </tr>
            @empty
            <tr><td colspan="6" class="px-6 py-12 text-center text-gray-400">No invoices found.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-6 py-3 border-t border-gray-50">{{ $documents->withQueryString()->links() }}</div>
</div>

@endsection
