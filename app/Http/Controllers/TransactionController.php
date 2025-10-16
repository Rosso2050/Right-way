<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Patient;
use App\Models\User;
use App\Models\PaymentWay;
use App\Models\CashBox;
use App\Models\ReferralDoctor;
use App\Services\TransactionService;
use App\Constants\TransactionTypes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class TransactionController extends Controller
{
    protected $transactionService;

    public function __construct(TransactionService $transactionService)
    {
        $this->transactionService = $transactionService;
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $transactions = Transaction::with([
                'fromUser', 'toUser', 'creator', 'paymentWay', 
                'fromReferralDoctor', 'toReferralDoctor', 'patientOrder.patient'
            ])->latest();

            // Apply filters
            if ($request->type) {
                $transactions->where('type', $request->type);
            }

            if ($request->payment_way_id) {
                $transactions->where('paymentway_id', $request->payment_way_id);
            }

            if ($request->date_from) {
                $transactions->whereDate('created_at', '>=', $request->date_from);
            }

            if ($request->date_to) {
                $transactions->whereDate('created_at', '<=', $request->date_to);
            }

            return DataTables::of($transactions)
                ->addColumn('action', function ($transaction) {
                    return view('transactions.actions', compact('transaction'));
                })
                ->addColumn('from_info', function ($transaction) {
                    if ($transaction->fromUser) {
                        return $transaction->fromUser->name;
                    } elseif ($transaction->fromReferralDoctor) {
                        return $transaction->fromReferralDoctor->name;
                    }
                    return '-';
                })
                ->addColumn('to_info', function ($transaction) {
                    if ($transaction->toUser) {
                        return $transaction->toUser->name;
                    } elseif ($transaction->toReferralDoctor) {
                        return $transaction->toReferralDoctor->name;
                    }
                    return '-';
                })
                ->addColumn('patient_info', function ($transaction) {
                    if ($transaction->patientOrder && $transaction->patientOrder->patient) {
                        return $transaction->patientOrder->patient->name;
                    }
                    return '-';
                })
                ->editColumn('amount', function ($transaction) {
                    return number_format($transaction->amount, 2);
                })
                ->editColumn('type', function ($transaction) {
                    return $transaction->type_name;
                })
                ->editColumn('created_at', function ($transaction) {
                    return $transaction->created_at->format('Y-m-d H:i');
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        $paymentWays = PaymentWay::active()->get();
        $transactionTypes = TransactionTypes::getTypes();
        
        return view('transactions.index', compact('paymentWays', 'transactionTypes'));
    }

    public function create()
    {
        $paymentWays = PaymentWay::active()->get();
        $cashBoxes = CashBox::active()->get();
        $users = User::select('id', 'name')->get();
        $referralDoctors = ReferralDoctor::active()->get();
        $transactionTypes = TransactionTypes::getTypes();
        
        return view('transactions.create', compact(
            'paymentWays', 'cashBoxes', 'users', 'referralDoctors', 'transactionTypes'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|string',
            'amount' => 'required|numeric|min:0.01',
            'paymentway_id' => 'required|exists:payment_ways,id',
            'from' => 'nullable|integer',
            'to' => 'nullable|integer',
            'affecting' => 'nullable|integer',
            'note' => 'nullable|string|max:500',
        ]);

        try {
            DB::beginTransaction();

            $transactionData = $request->all();
            $transactionData['created_by'] = Auth::id();

            $transaction = $this->transactionService->createTransaction($transactionData);

            DB::commit();

            return redirect()->route('transactions.index')
                ->with('success', 'تم إنشاء المعاملة بنجاح');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()
                ->with('error', 'حدث خطأ أثناء إنشاء المعاملة: ' . $e->getMessage());
        }
    }

    public function show(Transaction $transaction)
    {
        $transaction->load([
            'fromUser', 'toUser', 'creator', 'paymentWay', 
            'fromReferralDoctor', 'toReferralDoctor', 'patientOrder.patient'
        ]);
        
        return view('transactions.show', compact('transaction'));
    }

    public function edit(Transaction $transaction)
    {
        $paymentWays = PaymentWay::active()->get();
        $cashBoxes = CashBox::active()->get();
        $users = User::select('id', 'name')->get();
        $referralDoctors = ReferralDoctor::active()->get();
        $transactionTypes = TransactionTypes::getTypes();
        
        return view('transactions.edit', compact(
            'transaction', 'paymentWays', 'cashBoxes', 'users', 'referralDoctors', 'transactionTypes'
        ));
    }

    public function update(Request $request, Transaction $transaction)
    {
        $request->validate([
            'type' => 'required|string',
            'amount' => 'required|numeric|min:0.01',
            'paymentway_id' => 'required|exists:payment_ways,id',
            'from' => 'nullable|integer',
            'to' => 'nullable|integer',
            'affecting' => 'nullable|integer',
            'note' => 'nullable|string|max:500',
        ]);

        try {
            DB::beginTransaction();

            $this->transactionService->updateTransaction($transaction, $request->all());

            DB::commit();

            return redirect()->route('transactions.index')
                ->with('success', 'تم تحديث المعاملة بنجاح');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()
                ->with('error', 'حدث خطأ أثناء تحديث المعاملة: ' . $e->getMessage());
        }
    }

    public function destroy(Transaction $transaction)
    {
        try {
            DB::beginTransaction();

            // Check if transaction affects patient balance
            if ($transaction->affecting && $transaction->type === TransactionTypes::ORDER) {
                return response()->json([
                    'success' => false,
                    'message' => 'لا يمكن حذف معاملة مرتبطة بطلب مريض'
                ]);
            }

            $transaction->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'تم حذف المعاملة بنجاح'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء حذف المعاملة: ' . $e->getMessage()
            ]);
        }
    }

    public function patientPayment(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'amount' => 'required|numeric|min:0.01',
            'paymentway_id' => 'required|exists:payment_ways,id',
            'note' => 'nullable|string|max:500',
        ]);

        try {
            DB::beginTransaction();

            $transaction = $this->transactionService->createPatientPayment(
                $request->patient_id,
                $request->amount,
                $request->paymentway_id,
                $request->note
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'تم تسجيل الدفعة بنجاح',
                'transaction' => $transaction
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء تسجيل الدفعة: ' . $e->getMessage()
            ]);
        }
    }

    public function refund(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'amount' => 'required|numeric|min:0.01',
            'paymentway_id' => 'required|exists:payment_ways,id',
            'note' => 'nullable|string|max:500',
        ]);

        try {
            DB::beginTransaction();

            $transaction = $this->transactionService->createRefund(
                $request->patient_id,
                $request->amount,
                $request->paymentway_id,
                $request->note
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'تم تسجيل المرتجع بنجاح',
                'transaction' => $transaction
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء تسجيل المرتجع: ' . $e->getMessage()
            ]);
        }
    }

    public function getBalanceSummary(Request $request)
    {
        $paymentWayId = $request->get('payment_way_id');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');
        
        $summary = $this->transactionService->getBalanceSummary($paymentWayId, $startDate, $endDate);
        
        return response()->json($summary);
    }

    public function getDailyReport(Request $request)
    {
        $date = $request->get('date', now()->toDateString());
        $paymentWayId = $request->get('payment_way_id');
        
        $report = $this->transactionService->getDailyReport($date, $paymentWayId);
        
        return response()->json($report);
    }
}