<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\FinancialDocument;
use App\Models\User;
use Illuminate\Http\Request;

class FinancialController extends Controller
{
    public function index(Request $request)
    {
        $query = FinancialDocument::with('patient', 'appointment', 'createdBy');

        if ($request->status) $query->where('status', $request->status);
        if ($request->type) $query->where('type', $request->type);

        $documents = $query->orderByDesc('created_at')->paginate(15);
        $summary = [
            'total_revenue' => FinancialDocument::where('status', 'paid')->sum('amount'),
            'pending_amount' => FinancialDocument::where('status', 'pending')->sum('amount'),
            'overdue_amount' => FinancialDocument::where('status', 'overdue')->sum('amount'),
        ];

        return view('admin.financial.index', compact('documents', 'summary'));
    }

    public function create()
    {
        $patients = User::where('role', 'patient')->where('is_active', true)->get();
        return view('admin.financial.create', compact('patients'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'patient_id' => 'nullable|exists:users,id',
            'type' => 'required|in:invoice,bill,payment,refund',
            'amount' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:500',
            'due_date' => 'nullable|date',
        ]);

        $document = FinancialDocument::create([
            'patient_id' => $request->patient_id,
            'document_number' => 'DOC-' . strtoupper(uniqid()),
            'type' => $request->type,
            'amount' => $request->amount,
            'description' => $request->description,
            'due_date' => $request->due_date,
            'status' => 'pending',
            'created_by' => auth()->id(),
        ]);

        ActivityLog::record('financial_document_created', "Financial document #{$document->document_number} created", $document);
        return redirect()->route('admin.financial')->with('success', 'Document created successfully.');
    }

    public function markPaid(FinancialDocument $document)
    {
        $document->update(['status' => 'paid', 'paid_at' => now()]);
        ActivityLog::record('financial_document_paid', "Document #{$document->document_number} marked as paid", $document);
        return back()->with('success', 'Document marked as paid.');
    }
}
