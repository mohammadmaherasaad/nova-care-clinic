<?php

namespace App\Http\Controllers\Receptionist;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\FinancialDocument;
use Illuminate\Http\Request;

class FinancialController extends Controller
{
    public function index(Request $request)
    {
        $query = FinancialDocument::with('patient', 'appointment.doctor')
            ->whereIn('status', ['pending', 'paid'])
            ->whereDate('created_at', today());

        if ($request->status) $query->where('status', $request->status);

        $documents = $query->orderByRaw("FIELD(status,'pending','paid')")
                           ->orderByDesc('created_at')
                           ->paginate(20);

        $summary = [
            'pending_count'  => FinancialDocument::where('status', 'pending')->whereDate('created_at', today())->count(),
            'pending_amount' => FinancialDocument::where('status', 'pending')->whereDate('created_at', today())->sum('amount'),
            'paid_today'     => FinancialDocument::where('status', 'paid')->whereDate('paid_at', today())->sum('amount'),
        ];

        return view('receptionist.financial.index', compact('documents', 'summary'));
    }

    public function markPaid(FinancialDocument $document)
    {
        abort_if($document->status !== 'pending', 422);
        $document->update(['status' => 'paid', 'paid_at' => now()]);
        ActivityLog::record('financial_document_paid', "Invoice #{$document->document_number} marked as paid", $document);
        return back()->with('success', 'Invoice marked as paid.');
    }
}
