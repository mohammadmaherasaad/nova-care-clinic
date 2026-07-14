<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\FinancialDocument;
use App\Models\MedicalService;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FinancialController extends Controller
{
    public function index(Request $request)
    {
        $now           = now();
        $thisMonth     = $now->month;
        $thisYear      = $now->year;
        $lastMonth     = $now->copy()->subMonth()->month;
        $lastMonthYear = $now->copy()->subMonth()->year;

        // ── Summary ───────────────────────────────────────────
        $thisMonthRevenue = FinancialDocument::where('status', 'paid')
            ->whereMonth('paid_at', $thisMonth)->whereYear('paid_at', $thisYear)->sum('amount');
        $lastMonthRevenue = FinancialDocument::where('status', 'paid')
            ->whereMonth('paid_at', $lastMonth)->whereYear('paid_at', $lastMonthYear)->sum('amount');
        $growth = $lastMonthRevenue > 0
            ? round((($thisMonthRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100, 1)
            : null;

        $summary = [
            'total_revenue'      => FinancialDocument::where('status', 'paid')->sum('amount'),
            'monthly_revenue'    => $thisMonthRevenue,
            'last_month_revenue' => $lastMonthRevenue,
            'growth'             => $growth,
            'pending_amount'     => FinancialDocument::where('status', 'pending')->sum('amount'),
            'pending_count'      => FinancialDocument::where('status', 'pending')->count(),
        ];

        // ── Monthly Comparison (last 6 months) ────────────────
        $monthlyComparison = collect(range(5, 0))->map(function ($i) {
            $date    = now()->copy()->subMonths($i);
            $revenue = FinancialDocument::where('status', 'paid')
                ->whereMonth('paid_at', $date->month)
                ->whereYear('paid_at', $date->year)
                ->sum('amount');
            $count = FinancialDocument::where('status', 'paid')
                ->whereMonth('paid_at', $date->month)
                ->whereYear('paid_at', $date->year)
                ->count();
            return [
                'label'   => $date->format('M Y'),
                'revenue' => $revenue,
                'count'   => $count,
                'is_current' => $i === 0,
            ];
        });

        // ── Daily revenue (current month) ─────────────────────
        $daysInMonth = $now->daysInMonth;
        $dailyRaw = FinancialDocument::select(
                DB::raw('DAY(paid_at) as day'),
                DB::raw('SUM(amount) as total')
            )
            ->where('status', 'paid')
            ->whereMonth('paid_at', $thisMonth)
            ->whereYear('paid_at', $thisYear)
            ->groupBy('day')->pluck('total', 'day');
        $dailyRevenue = collect(range(1, $daysInMonth))
            ->mapWithKeys(fn($d) => [$d => (float)($dailyRaw->get($d, 0))]);

        // ── Full Year Chart ────────────────────────────────────
        $revenueByMonth = FinancialDocument::select(
                DB::raw('LPAD(MONTH(paid_at), 2, "0") as month'),
                DB::raw('SUM(amount) as total')
            )
            ->where('status', 'paid')
            ->whereYear('paid_at', $thisYear)
            ->groupBy('month')->orderBy('month')
            ->pluck('total', 'month');

        // ── Revenue by Service ─────────────────────────────────
        $revenueByService = FinancialDocument::select(
                'appointments.service_id',
                DB::raw('SUM(financial_documents.amount) as total_revenue'),
                DB::raw('COUNT(*) as invoice_count')
            )
            ->join('appointments', 'financial_documents.appointment_id', '=', 'appointments.id')
            ->where('financial_documents.status', 'paid')
            ->whereNotNull('appointments.service_id')
            ->groupBy('appointments.service_id')
            ->orderByDesc('total_revenue')
            ->get()
            ->map(function ($item) {
                $item->service = MedicalService::find($item->service_id);
                return $item;
            })
            ->filter(fn($i) => $i->service)
            ->values();

        // ── Revenue by Doctor ──────────────────────────────────
        $revenueByDoctor = FinancialDocument::select(
                'created_by',
                DB::raw('SUM(amount) as total_revenue'),
                DB::raw('COUNT(*) as invoice_count')
            )
            ->where('status', 'paid')
            ->whereNotNull('created_by')
            ->groupBy('created_by')
            ->orderByDesc('total_revenue')
            ->take(6)
            ->get()
            ->map(function ($item) {
                $item->doctor = User::with('doctorProfile')->find($item->created_by);
                return $item;
            });

        // ── Invoice History ────────────────────────────────────
        $query = FinancialDocument::with('patient', 'createdBy');
        if ($request->status) $query->where('status', $request->status);
        $documents = $query->orderByDesc('created_at')->paginate(15);

        return view('management.financial.index', compact(
            'summary', 'monthlyComparison', 'revenueByMonth', 'dailyRevenue',
            'revenueByService', 'revenueByDoctor', 'documents'
        ));
    }
}
