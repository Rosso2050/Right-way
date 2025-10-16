<?php

namespace App\Http\Controllers;

use App\Models\Allergy;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class AllergyController extends Controller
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
        return view('settings.allergies');
    }

    public function getData()
    {
        $allergies = Allergy::select(['id', 'title', 'is_active', 'created_at']);

        return DataTables::of($allergies)
            ->addColumn('status', function ($allergy) {
                $statusClass = $allergy->is_active ? 'success' : 'danger';
                $statusText = $allergy->is_active ? 'نشط' : 'غير نشط';
                return '<span class="badge badge-' . $statusClass . '">' . $statusText . '</span>';
            })
            ->addColumn('actions', function ($allergy) {
                return view('settings.allergies-actions', compact('allergy'))->render();
            })
            ->editColumn('created_at', function ($allergy) {
                return $allergy->created_at->format('Y-m-d');
            })
            ->rawColumns(['status', 'actions'])
            ->make(true);
    }

    public function create()
    {
        return view('settings.allergies.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255|unique:allergies,title',
        ]);

        Allergy::create([
            'title' => $request->title,
            'is_active' => true,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم إضافة الحساسية بنجاح'
        ]);
    }

    public function show(Allergy $allergy)
    {
        return view('settings.allergies.show', compact('allergy'));
    }

    public function edit(Allergy $allergy)
    {
        return response()->json($allergy);
    }

    public function update(Request $request, Allergy $allergy)
    {
        $request->validate([
            'title' => 'required|string|max:255|unique:allergies,title,' . $allergy->id,
        ]);

        $allergy->update([
            'title' => $request->title,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث الحساسية بنجاح'
        ]);
    }

    public function destroy(Allergy $allergy)
    {
        // Check if allergy is being used by patients
        // This would require checking the patients table for this allergy ID in the allergies JSON column
        
        $allergy->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم حذف الحساسية بنجاح'
        ]);
    }

    public function toggleStatus(Allergy $allergy)
    {
        $allergy->update([
            'is_active' => !$allergy->is_active
        ]);

        $statusText = $allergy->is_active ? 'تم تفعيل' : 'تم إلغاء تفعيل';
        
        return response()->json([
            'success' => true,
            'message' => $statusText . ' الحساسية بنجاح'
        ]);
    }
}