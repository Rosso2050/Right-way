<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Patient;
use App\Models\Session;
use App\Models\ReferralDoctor;
use Carbon\Carbon;

class ReportController extends Controller
{
    /**
     * Display reports index.
     */
    public function index()
    {
        return view('reports.index');
    }

    /**
     * Display financial reports.
     */
    public function financial(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth());
        $endDate = $request->get('end_date', Carbon::now()->endOfMonth());
        
        $transactions = Transaction::whereBetween('created_at', [$startDate, $endDate])
            ->with(['patient', 'user'])
            ->get();
            
        $totalRevenue = $transactions->where('type', 'income')->sum('amount');
        $totalExpenses = $transactions->where('type', 'expense')->sum('amount');
        $netProfit = $totalRevenue - $totalExpenses;
        
        return view('reports.financial', compact(
            'transactions', 'totalRevenue', 'totalExpenses', 'netProfit', 'startDate', 'endDate'
        ));
    }

    /**
     * Display patient reports.
     */
    public function patients(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth());
        $endDate = $request->get('end_date', Carbon::now()->endOfMonth());
        
        $patients = Patient::whereBetween('created_at', [$startDate, $endDate])
            ->withCount(['sessions', 'transactions'])
            ->get();
            
        $totalPatients = $patients->count();
        $newPatients = $patients->where('created_at', '>=', $startDate)->count();
        
        return view('reports.patients', compact(
            'patients', 'totalPatients', 'newPatients', 'startDate', 'endDate'
        ));
    }

    /**
     * Display session reports.
     */
    public function sessions(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth());
        $endDate = $request->get('end_date', Carbon::now()->endOfMonth());
        
        $sessions = Session::whereBetween('created_at', [$startDate, $endDate])
            ->with(['patient', 'service'])
            ->get();
            
        $totalSessions = $sessions->count();
        $completedSessions = $sessions->where('status', 'completed')->count();
        $cancelledSessions = $sessions->where('status', 'cancelled')->count();
        
        return view('reports.sessions', compact(
            'sessions', 'totalSessions', 'completedSessions', 'cancelledSessions', 'startDate', 'endDate'
        ));
    }

    /**
     * Display doctor reports.
     */
    public function doctors(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth());
        $endDate = $request->get('end_date', Carbon::now()->endOfMonth());
        
        $doctors = ReferralDoctor::with([
            'patients' => function($query) use ($startDate, $endDate) {
                $query->whereBetween('created_at', [$startDate, $endDate]);
            }
        ])->get();
        
        return view('reports.doctors', compact('doctors', 'startDate', 'endDate'));
    }

    /**
     * Export reports.
     */
    public function export(Request $request)
    {
        // This would contain export logic (PDF, Excel, etc.)
        return response()->json([
            'success' => true,
            'message' => 'سيتم تصدير التقرير قريباً'
        ]);
    }
}