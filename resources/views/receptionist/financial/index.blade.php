@extends('layouts.app')
@section('title', "Today's Invoices")

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-900">Today's Invoices</h2>
    <p class="text-sm text-gray-500 mt-1">Invoices generated today from completed appointments — {{ now()->format('d M Y') }}</p>
</div>

{{-- Summary --}}
<div class="grid grid-cols-3 gap-4 mb-6">
    <div class="stat-card">
        <div class="w-10 h-10 bg-yellow-100 rounded-xl flex items-center justify-center flex-shrink-0">
            <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <div>
            <p class="text-xl font-bold text-gray-900">{{ $summary['pending_count'] }}</p>
            <p class="text-xs text-gray-500">Pending Invoices</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="w-10 h-10 bg-orange-100 rounded-xl flex items-center justify-center flex-shrink-0">
            <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <div>
            <p class="text-xl font-bold text-gray-900">JD {{ number_format($summary['pending_amount'], 0) }}</p>
            <p class="text-xs text-gray-500">Pending Amount</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center flex-shrink-0">
            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <div>
            <p class="text-xl font-bold text-gray-900">JD {{ number_format($summary['paid_today'], 0) }}</p>
            <p class="text-xs text-gray-500">Collected Today</p>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="mb-4 flex items-center gap-3 p-4 bg-green-50 border border-green-200 text-green-800 rounded-xl text-sm">
        <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
        {{ session('success') }}
    </div>
@endif

{{-- Filter --}}
<div class="card mb-4">
    <form method="GET" class="flex gap-3">
        <select name="status" class="form-select w-40">
            <option value="">All</option>
            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="paid"    {{ request('status') === 'paid'    ? 'selected' : '' }}>Paid</option>
        </select>
        <button type="submit" class="btn-primary">Filter</button>
        <a href="{{ route('receptionist.financial') }}" class="btn-secondary">Clear</a>
    </form>
</div>

{{-- Table --}}
<div class="card p-0 overflow-hidden">
    <table class="table">
        <thead>
            <tr>
                <th>Invoice #</th>
                <th>Patient</th>
                <th>Doctor</th>
                <th>Date</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-100">
            @forelse($documents as $doc)
            <tr class="{{ $doc->status === 'pending' ? 'bg-yellow-50/40' : '' }} hover:bg-gray-50 transition-colors">
                <td class="font-mono text-xs text-gray-500">{{ $doc->document_number }}</td>
                <td>
                    <p class="font-medium text-gray-900">{{ $doc->patient?->name ?? '—' }}</p>
                    <p class="text-xs text-gray-400">{{ $doc->patient?->phone ?? '' }}</p>
                </td>
                <td class="text-gray-600 text-sm">
                    {{ $doc->appointment?->doctor?->name ?? '—' }}
                </td>
                <td class="text-gray-500 text-sm">
                    {{ $doc->created_at->format('d M Y') }}
                </td>
                <td>
                    <span class="font-bold text-gray-900">JD {{ number_format($doc->amount, 2) }}</span>
                </td>
                <td>
                    @if($doc->status === 'pending')
                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-yellow-700 bg-yellow-100 px-2.5 py-1 rounded-full">
                            <span class="w-1.5 h-1.5 bg-yellow-400 rounded-full"></span> Pending
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-green-700 bg-green-100 px-2.5 py-1 rounded-full">
                            <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span> Paid
                        </span>
                    @endif
                </td>
                <td>
                    @if($doc->status === 'pending')
                        <form method="POST" action="{{ route('receptionist.financial.paid', $doc) }}">
                            @csrf @method('PATCH')
                            <button type="submit"
                                    onclick="return confirm('Mark this invoice as paid?')"
                                    class="btn-success">
                                Mark Paid
                            </button>
                        </form>
                    @else
                        <span class="text-xs text-gray-400">{{ $doc->paid_at?->format('d M, h:i A') }}</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center py-12 text-gray-400">
                    <svg class="w-10 h-10 mx-auto mb-2 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    No invoices for today.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="p-4">{{ $documents->withQueryString()->links() }}</div>
</div>
@endsection
