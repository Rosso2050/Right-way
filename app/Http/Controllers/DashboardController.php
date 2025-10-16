<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patient;
use App\Models\Transaction;
use App\Models\Session;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('dashboard');
    }

    public function getStats()
    {
        $today = Carbon::today();
        
        $stats = [
            'total_patients' => Patient::count(),
            'today_revenue' => Transaction::whereDate('created_at', $today)
                ->where('transaction_type', 'payment')
                ->sum('amount'),
            'today_sessions' => Session::whereDate('session_date', $today)->count(),
            'pending_balances' => Patient::whereHas('balances', function($query) {
                $query->where('balance', '>', 0);
            })->sum('balance')
        ];

        return response()->json($stats);
    }

    public function getTodaySessions()
    {
        $today = Carbon::today();
        
        $sessions = Session::with(['patient', 'doctor', 'service'])
            ->whereDate('session_date', $today)
            ->orderBy('session_time')
            ->get()
            ->map(function($session) {
                return [
                    'id' => $session->id,
                    'patient_name' => $session->patient->name,
                    'doctor_name' => $session->doctor->name,
                    'service_name' => $session->service->name,
                    'time' => $session->session_time,
                    'status' => $session->status,
                    'status_badge' => $session->status_badge_class
                ];
            });

        return response()->json($sessions);
    }

    public function getRecentTransactions()
    {
        $transactions = Transaction::with(['patient', 'createdBy'])
            ->latest()
            ->take(10)
            ->get()
            ->map(function($transaction) {
                return [
                    'id' => $transaction->id,
                    'type' => $transaction->transaction_type,
                    'amount' => $transaction->amount,
                    'patient_name' => $transaction->patient->name ?? 'N/A',
                    'created_by' => $transaction->createdBy->name,
                    'created_at' => $transaction->created_at->format('Y-m-d H:i')
                ];
            });

        return response()->json($transactions);
    }

    public function getAlerts()
    {
        $alerts = [];
        
        // Check for upcoming sessions
        $upcomingSessions = Session::where('session_date', Carbon::today())
            ->where('session_time', '>', Carbon::now()->format('H:i:s'))
            ->where('session_time', '<=', Carbon::now()->addHour()->format('H:i:s'))
            ->count();
            
        if ($upcomingSessions > 0) {
            $alerts[] = [
                'type' => 'info',
                'message' => "You have {$upcomingSessions} upcoming sessions in the next hour"
            ];
        }
        
        // Check for overdue balances
        $overdueBalances = Patient::whereHas('balances', function($query) {
            $query->where('balance', '>', 0)
                ->where('created_at', '<', Carbon::now()->subDays(30));
        })->count();
        
        if ($overdueBalances > 0) {
            $alerts[] = [
                'type' => 'warning',
                'message' => "{$overdueBalances} patients have overdue balances"
            ];
        }

        return response()->json($alerts);
    }

    public function getRevenueChart()
    {
        $months = [];
        $revenues = [];
        
        for ($i = 11; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $months[] = $date->format('M Y');
            
            $revenue = Transaction::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->where('transaction_type', 'payment')
                ->sum('amount');
                
            $revenues[] = $revenue;
        }
        
        return response()->json([
            'labels' => $months,
            'data' => $revenues
        ]);
    }

    public function getSessionsChart()
    {
        $statuses = ['pending', 'confirmed', 'completed', 'cancelled', 'no_show'];
        $data = [];
        
        foreach ($statuses as $status) {
            $count = Session::where('status', $status)
                ->whereMonth('created_at', Carbon::now()->month)
                ->count();
            $data[] = $count;
        }
        
        return response()->json([
            'labels' => ['Pending', 'Confirmed', 'Completed', 'Cancelled', 'No Show'],
            'data' => $data
        ]);
    }
}