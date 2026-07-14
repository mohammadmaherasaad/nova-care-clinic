<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\FinancialDocument;
use App\Models\MedicalService;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $now = now();

        // ── KPIs ─────────────────────────────────────────────────
        $totalAppts    = Appointment::count() ?: 1;
        $cancelledAll  = Appointment::where('status', 'cancelled')->count();

        $kpis = [
            'total_patients'     => User::where('role', 'patient')->count(),
            'today_appointments' => Appointment::whereDate('appointment_date', today())->count(),
            'completed_visits'   => Appointment::where('status', 'completed')->count(),
            'cancellation_rate'  => round(($cancelledAll / $totalAppts) * 100, 1),
            'monthly_revenue'    => FinancialDocument::where('status', 'paid')->whereMonth('paid_at', $now->month)->whereYear('paid_at', $now->year)->sum('amount'),
            'pending_payments'   => FinancialDocument::where('status', 'pending')->sum('amount'),
            'pending_count'      => FinancialDocument::where('status', 'pending')->count(),
        ];

        // ── Section 1: Overview ───────────────────────────────────
        $overview = [
            'patients_today'     => Appointment::whereDate('appointment_date', today())->distinct('patient_id')->count('patient_id'),
            'patients_week'      => Appointment::whereBetween('appointment_date', [now()->startOfWeek(), now()->endOfWeek()])->distinct('patient_id')->count('patient_id'),
            'patients_month'     => Appointment::whereMonth('appointment_date', $now->month)->whereYear('appointment_date', $now->year)->distinct('patient_id')->count('patient_id'),
            'appts_today'        => Appointment::whereDate('appointment_date', today())->count(),
            'appts_week'         => Appointment::whereBetween('appointment_date', [now()->startOfWeek(), now()->endOfWeek()])->count(),
            'appts_month'        => Appointment::whereMonth('appointment_date', $now->month)->whereYear('appointment_date', $now->year)->count(),
            'completed_month'    => Appointment::where('status', 'completed')->whereMonth('appointment_date', $now->month)->whereYear('appointment_date', $now->year)->count(),
            'cancelled_month'    => Appointment::where('status', 'cancelled')->whereMonth('appointment_date', $now->month)->whereYear('appointment_date', $now->year)->count(),
            'daily_revenue'      => FinancialDocument::where('status', 'paid')->whereDate('paid_at', today())->sum('amount'),
            'new_patients_month' => User::where('role', 'patient')->whereMonth('created_at', $now->month)->whereYear('created_at', $now->year)->count(),
        ];

        // ── Section 2: Appointments ───────────────────────────────
        $apptsByStatus = Appointment::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')->pluck('total', 'status');

        $apptsByHour = collect(range(7, 20))->mapWithKeys(function ($h) {
            $count = Appointment::whereRaw('HOUR(appointment_time) = ?', [$h])->count();
            return [$h => $count];
        });

        $apptsByMonth = Appointment::select(
                DB::raw('LPAD(MONTH(appointment_date), 2, "0") as month'),
                DB::raw('count(*) as total')
            )
            ->whereYear('appointment_date', $now->year)
            ->groupBy('month')->orderBy('month')
            ->pluck('total', 'month');

        // ── Section 3: Doctor Performance ────────────────────────
        $doctorPerformance = User::where('role', 'doctor')
            ->with('doctorProfile')
            ->withCount([
                'appointmentsAsDoctor as total_appts',
                'appointmentsAsDoctor as completed_appts' => fn($q) => $q->where('status', 'completed'),
                'appointmentsAsDoctor as cancelled_appts' => fn($q) => $q->where('status', 'cancelled'),
                'appointmentsAsDoctor as today_appts'     => fn($q) => $q->whereDate('appointment_date', today()),
            ])
            ->get()
            ->map(function ($doc) {
                $doc->revenue     = FinancialDocument::where('status', 'paid')->where('created_by', $doc->id)->sum('amount');
                $doc->cancel_rate = $doc->total_appts > 0 ? round(($doc->cancelled_appts / $doc->total_appts) * 100) : 0;
                return $doc;
            })
            ->sortByDesc('completed_appts')
            ->values();

        // ── Section 5: Patients ───────────────────────────────────
        $patientApptCounts = Appointment::select('patient_id', DB::raw('count(*) as cnt'))
            ->groupBy('patient_id')->pluck('cnt', 'patient_id');
        $newPatients       = $patientApptCounts->where('cnt', 1)->count();
        $returningPatients = $patientApptCounts->where('cnt', '>', 1)->count();

        $genderDist = User::where('role', 'patient')
            ->select(DB::raw("COALESCE(gender, 'unknown') as gender"), DB::raw('count(*) as total'))
            ->groupBy('gender')->pluck('total', 'gender');

        $ageGroups = ['Under 18' => 0, '18–30' => 0, '31–50' => 0, '51+' => 0, 'Unknown' => 0];
        User::where('role', 'patient')->get()->each(function ($p) use (&$ageGroups) {
            if (!$p->date_of_birth) { $ageGroups['Unknown']++; return; }
            $age = $p->date_of_birth->age;
            if ($age < 18) $ageGroups['Under 18']++;
            elseif ($age <= 30) $ageGroups['18–30']++;
            elseif ($age <= 50) $ageGroups['31–50']++;
            else $ageGroups['51+']++;
        });

        $topServices = Appointment::select('service_id', DB::raw('count(*) as total'))
            ->whereNotNull('service_id')->groupBy('service_id')
            ->orderByDesc('total')->take(6)->get()
            ->map(fn($i) => ['name' => MedicalService::find($i->service_id)?->name ?? 'General', 'total' => $i->total]);

        // ── Section 6: Services ───────────────────────────────────
        $serviceUsage = MedicalService::withCount('appointments')
            ->orderByDesc('appointments_count')->get();

        // ── Section 7: Staff ──────────────────────────────────────
        $staffBookings = Appointment::select('created_by', DB::raw('count(*) as total'))
            ->whereNotNull('created_by')->groupBy('created_by')->get()
            ->map(fn($i) => ['staff' => User::find($i->created_by), 'total' => $i->total])
            ->filter(fn($i) => $i['staff'] && in_array($i['staff']->role, ['receptionist', 'admin']))
            ->sortByDesc('total')->values();

        $allCancellations = Appointment::select('cancelled_by', DB::raw('count(*) as total'))
            ->where('status', 'cancelled')->whereNotNull('cancelled_by')
            ->groupBy('cancelled_by')->get()
            ->map(fn($i) => ['user' => User::find($i->cancelled_by), 'total' => $i->total])
            ->filter(fn($i) => $i['user']);

        $staffCancellations   = $allCancellations->filter(fn($i) => in_array($i['user']->role, ['receptionist','admin','management']))->sortByDesc('total')->values();
        $patientCancellations = $allCancellations->filter(fn($i) => $i['user']->role === 'patient')->sortByDesc('total')->values();
        $doctorCancellations  = $allCancellations->filter(fn($i) => $i['user']->role === 'doctor')->sortByDesc('total')->values();

        // ── Section 8: Alerts ─────────────────────────────────────
        $alerts = [];
        if ($kpis['cancellation_rate'] > 20) {
            $alerts[] = ['type' => 'danger', 'icon' => '⚠️', 'msg' => "Cancellation rate is {$kpis['cancellation_rate']}% — above 20% threshold"];
        }
        if ($kpis['pending_count'] > 0) {
            $alerts[] = ['type' => 'warning', 'icon' => '💰', 'msg' => "{$kpis['pending_count']} unpaid invoices — JD " . number_format($kpis['pending_payments'], 0) . " outstanding"];
        }
        $recentCancellations = Appointment::where('status', 'cancelled')->where('cancelled_at', '>=', now()->subDay())->count();
        if ($recentCancellations >= 3) {
            $alerts[] = ['type' => 'warning', 'icon' => '📅', 'msg' => "{$recentCancellations} cancellations in the last 24 hours"];
        }
        User::where('role', 'doctor')->get()->each(function ($doc) use (&$alerts) {
            $todayLoad = Appointment::where('doctor_id', $doc->id)->whereDate('appointment_date', today())->whereIn('status', ['confirmed', 'checked_in'])->count();
            if ($todayLoad >= 8) {
                $alerts[] = ['type' => 'info', 'icon' => '👨‍⚕️', 'msg' => "Dr. {$doc->name} has {$todayLoad} active appointments today — high load"];
            }
        });

        // ── Existing: Cancellations & Reassignments ───────────────
        $cancelledAppointments = Appointment::with(['patient', 'doctor.doctorProfile', 'cancelledBy'])
            ->where('status', 'cancelled')->whereNotNull('cancelled_by')
            ->whereHas('cancelledBy', fn($q) => $q->where('role', 'doctor'))
            ->where('cancelled_at', '>=', now()->subDays(30))
            ->orderByDesc('cancelled_at')->take(10)->get();

        $reassignedAppointments = Appointment::with(['patient', 'doctor.doctorProfile', 'reassignedFromDoctor.doctorProfile'])
            ->whereNotNull('reassigned_from_doctor_id')
            ->whereIn('status', ['pending_reassignment', 'confirmed', 'cancelled'])
            ->where('created_at', '>=', now()->subDays(30))
            ->orderByDesc('created_at')->take(10)->get();

        return view('management.dashboard', compact(
            'kpis', 'overview',
            'apptsByStatus', 'apptsByHour', 'apptsByMonth',
            'doctorPerformance',
            'newPatients', 'returningPatients', 'genderDist', 'ageGroups', 'topServices',
            'serviceUsage',
            'staffBookings', 'staffCancellations', 'patientCancellations', 'doctorCancellations',
            'alerts',
            'cancelledAppointments', 'reassignedAppointments'
        ));
    }

    public function profile()
    {
        return view('management.profile', ['user' => auth()->user()]);
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'phone' => ['nullable', 'regex:/^07[789][0-9]{7}$/'],
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);
        $user = auth()->user();
        $data = $request->only('name', 'phone');
        if ($request->hasFile('photo')) {
            if ($user->profile_photo) Storage::disk('public')->delete($user->profile_photo);
            $data['profile_photo'] = $request->file('photo')->store('avatars', 'public');
        }
        $user->update($data);
        return back()->with('success', 'Profile updated successfully.');
    }
}

