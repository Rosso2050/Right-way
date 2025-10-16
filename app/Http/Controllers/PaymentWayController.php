<?php

namespace App\Http\Controllers;

use App\Models\PaymentWay;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class PaymentWayController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:view_settings')->only(['index', 'getData']);
        $this->middleware('permission:create_settings')->only(['create', 'store']);
        $this->middleware('permission:edit_settings')->only(['edit', 'update', 'toggleStatus']);
        $this->middleware('permission:delete_settings')->only(['destroy']);
    }

    public function index()
    {
        return view('settings.payment-ways');
    }

    public function getData()
    {
        $paymentWays = PaymentWay::select(['id', 'title', 'is_active', 'created_at']);

        return DataTables::of($paymentWays)
            ->addColumn('status', function ($paymentWay) {
                $statusClass = $paymentWay->is_active ? 'success' : 'danger';
                $statusText = $paymentWay->is_active ? 'نشط' : 'غير نشط';
                return '<span class="badge badge-' . $statusClass . '">' . $statusText . '</span>';
            })
            ->addColumn('balance', function ($paymentWay) {
                $balance = $paymentWay->calculateBalance();
                $balanceClass = $balance >= 0 ? 'success' : 'danger';
                return '<span class="badge badge-' . $balanceClass . '">' . number_format($balance, 2) . ' ر.س</span>';
            })
            ->addColumn('actions', function ($paymentWay) {
                return view('settings.payment-ways-actions', compact('paymentWay'))->render();
            })
            ->editColumn('created_at', function ($paymentWay) {
                return $paymentWay->created_at->format('Y-m-d');
            })
            ->rawColumns(['status', 'balance', 'actions'])
            ->make(true);
    }

    public function create()
    {
        return view('settings.payment-ways.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255|unique:payment_ways,title',
        ]);

        PaymentWay::create([
            'title' => $request->title,
            'is_active' => true,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم إضافة طريقة الدفع بنجاح'
        ]);
    }

    public function show(PaymentWay $paymentWay)
    {
        return view('settings.payment-ways.show', compact('paymentWay'));
    }

    public function edit(PaymentWay $paymentWay)
    {
        return response()->json($paymentWay);
    }

    public function update(Request $request, PaymentWay $paymentWay)
    {
        $request->validate([
            'title' => 'required|string|max:255|unique:payment_ways,title,' . $paymentWay->id,
        ]);

        $paymentWay->update([
            'title' => $request->title,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث طريقة الدفع بنجاح'
        ]);
    }

    public function destroy(PaymentWay $paymentWay)
    {
        // Check if payment way is being used in transactions
        if ($paymentWay->transactions()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'لا يمكن حذف طريقة الدفع لأنها مستخدمة في معاملات'
            ], 422);
        }
        
        $paymentWay->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم حذف طريقة الدفع بنجاح'
        ]);
    }

    public function toggleStatus(PaymentWay $paymentWay)
    {
        $paymentWay->update([
            'is_active' => !$paymentWay->is_active
        ]);

        $statusText = $paymentWay->is_active ? 'تم تفعيل' : 'تم إلغاء تفعيل';
        
        return response()->json([
            'success' => true,
            'message' => $statusText . ' طريقة الدفع بنجاح'
        ]);
    }
}