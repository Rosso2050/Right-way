<?php

namespace App\Http\Controllers;

use App\Models\ExpenseType;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ExpenseTypeController extends Controller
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
        return view('settings.expense-types');
    }

    public function getData()
    {
        $expenseTypes = ExpenseType::select(['id', 'title', 'is_active', 'created_at']);

        return DataTables::of($expenseTypes)
            ->addColumn('status', function ($expenseType) {
                $statusClass = $expenseType->is_active ? 'success' : 'danger';
                $statusText = $expenseType->is_active ? 'نشط' : 'غير نشط';
                return '<span class="badge badge-' . $statusClass . '">' . $statusText . '</span>';
            })
            ->addColumn('actions', function ($expenseType) {
                return view('settings.expense-types-actions', compact('expenseType'))->render();
            })
            ->editColumn('created_at', function ($expenseType) {
                return $expenseType->created_at->format('Y-m-d');
            })
            ->rawColumns(['status', 'actions'])
            ->make(true);
    }

    public function create()
    {
        return view('settings.expense-types.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255|unique:expense_types,title',
        ]);

        ExpenseType::create([
            'title' => $request->title,
            'is_active' => true,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم إضافة نوع المصروف بنجاح'
        ]);
    }

    public function show(ExpenseType $expenseType)
    {
        return view('settings.expense-types.show', compact('expenseType'));
    }

    public function edit(ExpenseType $expenseType)
    {
        return response()->json($expenseType);
    }

    public function update(Request $request, ExpenseType $expenseType)
    {
        $request->validate([
            'title' => 'required|string|max:255|unique:expense_types,title,' . $expenseType->id,
        ]);

        $expenseType->update([
            'title' => $request->title,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث نوع المصروف بنجاح'
        ]);
    }

    public function destroy(ExpenseType $expenseType)
    {
        // Check if expense type is being used
        // Add relationship checks here if needed
        
        $expenseType->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم حذف نوع المصروف بنجاح'
        ]);
    }

    public function toggleStatus(ExpenseType $expenseType)
    {
        $expenseType->update([
            'is_active' => !$expenseType->is_active
        ]);

        $statusText = $expenseType->is_active ? 'تم تفعيل' : 'تم إلغاء تفعيل';
        
        return response()->json([
            'success' => true,
            'message' => $statusText . ' نوع المصروف بنجاح'
        ]);
    }
}