<?php

namespace App\Http\Controllers;

use App\Models\Surgery;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class SurgeryController extends Controller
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
        return view('settings.surgeries');
    }

    public function getData()
    {
        $surgeries = Surgery::select(['id', 'title', 'is_active', 'created_at']);

        return DataTables::of($surgeries)
            ->addColumn('status', function ($surgery) {
                $statusClass = $surgery->is_active ? 'success' : 'danger';
                $statusText = $surgery->is_active ? 'نشط' : 'غير نشط';
                return '<span class="badge badge-' . $statusClass . '">' . $statusText . '</span>';
            })
            ->addColumn('actions', function ($surgery) {
                return view('settings.surgeries-actions', compact('surgery'))->render();
            })
            ->editColumn('created_at', function ($surgery) {
                return $surgery->created_at->format('Y-m-d');
            })
            ->rawColumns(['status', 'actions'])
            ->make(true);
    }

    public function create()
    {
        return view('settings.surgeries.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255|unique:surgeries,title',
        ]);

        Surgery::create([
            'title' => $request->title,
            'is_active' => true,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم إضافة العملية الجراحية بنجاح'
        ]);
    }

    public function show(Surgery $surgery)
    {
        return view('settings.surgeries.show', compact('surgery'));
    }

    public function edit(Surgery $surgery)
    {
        return response()->json($surgery);
    }

    public function update(Request $request, Surgery $surgery)
    {
        $request->validate([
            'title' => 'required|string|max:255|unique:surgeries,title,' . $surgery->id,
        ]);

        $surgery->update([
            'title' => $request->title,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث العملية الجراحية بنجاح'
        ]);
    }

    public function destroy(Surgery $surgery)
    {
        // Check if surgery is being used by patients
        // This would require checking the patients table for this surgery ID in the surgeries JSON column
        
        $surgery->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم حذف العملية الجراحية بنجاح'
        ]);
    }

    public function toggleStatus(Surgery $surgery)
    {
        $surgery->update([
            'is_active' => !$surgery->is_active
        ]);

        $statusText = $surgery->is_active ? 'تم تفعيل' : 'تم إلغاء تفعيل';
        
        return response()->json([
            'success' => true,
            'message' => $statusText . ' العملية الجراحية بنجاح'
        ]);
    }
}