@extends('layouts.app')
@section('title', 'Financial Documents')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h2 class="text-2xl font-bold text-gray-900">Financial Documents</h2>
    <a href="{{ route('admin.financial.create') }}" class="btn-primary">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        New Document
    </a>
</div>

<div class="grid grid-cols-3 gap-4 mb-6">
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
        <div class="w-10 h-10 bg-yellow-100 rounded-xl flex items-center justify-center flex-shrink-0">
            <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <div>
            <p class="text-xl font-bold text-gray-900">JD {{ number_format($summary['pending_amount'], 0) }}</p>
            <p class="text-xs text-gray-500">Pending</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="w-10 h-10 bg-red-100 rounded-xl flex items-center justify-center flex-shrink-0">
            <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        </div>
        <div>
            <p class="text-xl font-bold text-gray-900">JD {{ number_format($summary['overdue_amount'], 0) }}</p>
            <p class="text-xs text-gray-500">Overdue</p>
        </div>
    </div>
</div>

<div class="card mb-6">
    <form method="GET" class="flex flex-wrap gap-4">
        <div class="w-36">
            <select name="status" class="form-select">
                <option value="">All Status</option>
                @foreach(['pending','paid','overdue','cancelled'] as $s)
                    <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
        </div>
        <div class="w-36">
            <select name="type" class="form-select">
                <option value="">All Types</option>
                @foreach(['invoice','bill','payment','refund'] as $t)
                    <option value="{{ $t }}" {{ request('type') === $t ? 'selected' : '' }}>{{ ucfirst($t) }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn-primary">Filter</button>
        <a href="{{ route('admin.financial') }}" class="btn-secondary">Clear</a>
    </form>
</div>

<div class="card p-0">
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Document #</th>
                    <th>Patient</th>
                    <th>Type</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Due Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
                @forelse($documents as $doc)
                <tr>
                    <td class="font-mono text-xs text-gray-500">{{ $doc->document_number }}</td>
                    <td class="font-medium text-gray-900">{{ $doc->patient?->name ?? 'General' }}</td>
                    <td><span class="badge-blue capitalize">{{ $doc->type }}</span></td>
                    <td class="font-semibold text-gray-900">JD {{ number_format($doc->amount, 2) }}</td>
                    <td>
                        @php $colors = ['paid'=>'green','pending'=>'yellow','overdue'=>'red','cancelled'=>'gray'] @endphp
                        <span class="badge-{{ $colors[$doc->status] ?? 'gray' }} capitalize">{{ $doc->status }}</span>
                    </td>
                    <td class="text-gray-500 text-sm">{{ $doc->due_date?->format('d M Y') ?? '—' }}</td>
                    <td>
                        @if($doc->status === 'pending')
                        <form method="POST" action="{{ route('admin.financial.paid', $doc) }}">
                            @csrf @method('PATCH')
                            <button type="submit" class="text-green-600 hover:underline text-sm">Mark Paid</button>
                        </form>
                        @else
                        <span class="text-gray-300 text-sm">—</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-10 text-gray-400">No documents found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4">{{ $documents->withQueryString()->links() }}</div>
</div>
@endsection
