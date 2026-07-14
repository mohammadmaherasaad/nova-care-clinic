@extends('layouts.app')
@section('title', 'New Financial Document')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.financial') }}" class="text-sm text-blue-600 hover:underline flex items-center gap-1">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Back to Financial
    </a>
</div>

<div class="max-w-xl">
    <h2 class="text-2xl font-bold text-gray-900 mb-6">Create Financial Document</h2>
    <div class="card">
        <form method="POST" action="{{ route('admin.financial.store') }}" class="space-y-5">
            @csrf
            <div>
                <label class="form-label">Patient (optional)</label>
                <select name="patient_id" class="form-select">
                    <option value="">General (no patient)</option>
                    @foreach($patients as $patient)
                        <option value="{{ $patient->id }}" {{ old('patient_id') == $patient->id ? 'selected' : '' }}>{{ $patient->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Type</label>
                    <select name="type" required class="form-select">
                        @foreach(['invoice','bill','payment','refund'] as $t)
                            <option value="{{ $t }}" {{ old('type') === $t ? 'selected' : '' }}>{{ ucfirst($t) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label">Amount (JD)</label>
                    <input type="number" name="amount" value="{{ old('amount') }}" required min="0" step="0.5" class="form-input">
                </div>
            </div>
            <div>
                <label class="form-label">Description</label>
                <textarea name="description" rows="2" class="form-input resize-none" placeholder="Brief description...">{{ old('description') }}</textarea>
            </div>
            <div>
                <label class="form-label">Due Date</label>
                <input type="date" name="due_date" value="{{ old('due_date') }}" class="form-input">
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-primary">Create Document</button>
                <a href="{{ route('admin.financial') }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
