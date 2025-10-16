<?php

namespace App\Http\Controllers;

use App\Models\ChronicDisease;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ChronicDiseaseController extends Controller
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
        return view('settings.chronic-diseases');
    }

    public function getData()
    {
        $chronicDiseases = ChronicDisease::select(['id', 'title', 'is_active', 'created_at']);

        return DataTables::of($chronicDiseases)
            ->addColumn('status', function ($chronicDisease) {
                $statusClass = $chronicDisease->is_active ? 'success' : 'danger';
                $statusText = $chronicDisease->is_active ? 'نشط' : 'غير نشط';
                return '<span class="badge badge-' . $statusClass . '">' . $statusText . '</span>';
            })
            ->addColumn('actions', function ($chronicDisease) {
                return view('settings.chronic-diseases-actions', compact('chronicDisease'))->render();
            })
            ->editColumn('created_at', function ($chronicDisease) {
                return $chronicDisease->created_at->format('Y-m-d');
            })
            ->rawColumns(['status', 'actions'])
            ->make(true);
    }

    public function create()
    {
        return view('settings.chronic-diseases.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255|unique:chronic_diseases,title',
        ]);

        ChronicDisease::create([
            'title' => $request->title,
            'is_active' => true,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم إضافة المرض المزمن بنجاح'
        ]);
    }

    public function show(ChronicDisease $chronicDisease)
    {
        return view('settings.chronic-diseases.show', compact('chronicDisease'));
    }

    public function edit(ChronicDisease $chronicDisease)
    {
        return response()->json($chronicDisease);
    }

    public function update(Request $request, ChronicDisease $chronicDisease)
    {
        $request->validate([
            'title' => 'required|string|max:255|unique:chronic_diseases,title,' . $chronicDisease->id,
        ]);

        $chronicDisease->update([
            'title' => $request->title,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث المرض المزمن بنجاح'
        ]);
    }

    public function destroy(ChronicDisease $chronicDisease)
    {
        // Check if chronic disease is being used by patients
        // This would require checking the patients table for this disease ID in the chronic_diseases JSON column
        
        $chronicDisease->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم حذف المرض المزمن بنجاح'
        ]);
    }

    public function toggleStatus(ChronicDisease $chronicDisease)
    {
        $chronicDisease->update([
            'is_active' => !$chronicDisease->is_active
        ]);

        $statusText = $chronicDisease->is_active ? 'تم تفعيل' : 'تم إلغاء تفعيل';
        
        return response()->json([
            'success' => true,
            'message' => $statusText . ' المرض المزمن بنجاح'
        ]);
    }
}