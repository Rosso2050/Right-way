<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ServiceType;
use Yajra\DataTables\Facades\DataTables;

class ServiceTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('settings.service-types');
    }

    /**
     * Get data for DataTables.
     */
    public function getData()
    {
        $serviceTypes = ServiceType::select(['id', 'title', 'is_active', 'created_at']);

        return DataTables::of($serviceTypes)
            ->addColumn('action', function ($serviceType) {
                return view('settings.service-types-actions', compact('serviceType'));
            })
            ->editColumn('is_active', function ($serviceType) {
                return $serviceType->is_active 
                    ? '<span class="badge bg-success">نشط</span>' 
                    : '<span class="badge bg-danger">غير نشط</span>';
            })
            ->editColumn('created_at', function ($serviceType) {
                return $serviceType->created_at->format('Y-m-d H:i');
            })
            ->rawColumns(['action', 'is_active'])
            ->make(true);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('settings.service-types-create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255|unique:service_types,title',
            'is_active' => 'boolean'
        ]);

        ServiceType::create([
            'title' => $request->title,
            'is_active' => $request->has('is_active')
        ]);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'تم إنشاء نوع الخدمة بنجاح'
            ]);
        }

        return redirect()->route('settings.service-types')
            ->with('success', 'تم إنشاء نوع الخدمة بنجاح');
    }

    /**
     * Display the specified resource.
     */
    public function show(ServiceType $serviceType)
    {
        return view('settings.service-types-show', compact('serviceType'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ServiceType $serviceType)
    {
        if (request()->ajax()) {
            return response()->json($serviceType);
        }
        
        return view('settings.service-types-edit', compact('serviceType'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ServiceType $serviceType)
    {
        $request->validate([
            'title' => 'required|string|max:255|unique:service_types,title,' . $serviceType->id,
            'is_active' => 'boolean'
        ]);

        $serviceType->update([
            'title' => $request->title,
            'is_active' => $request->has('is_active')
        ]);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'تم تحديث نوع الخدمة بنجاح'
            ]);
        }

        return redirect()->route('settings.service-types')
            ->with('success', 'تم تحديث نوع الخدمة بنجاح');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ServiceType $serviceType)
    {
        // Check if service type is being used by any services
        if ($serviceType->services()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'لا يمكن حذف نوع الخدمة لأنه مرتبط بخدمات أخرى'
            ]);
        }

        $serviceType->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم حذف نوع الخدمة بنجاح'
        ]);
    }

    /**
     * Toggle the active status of the service type.
     */
    public function toggleStatus(ServiceType $serviceType)
    {
        $serviceType->update([
            'is_active' => !$serviceType->is_active
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم تغيير حالة نوع الخدمة بنجاح',
            'is_active' => $serviceType->is_active
        ]);
    }
}