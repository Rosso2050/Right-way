<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Package;
use App\Models\Service;
use Yajra\DataTables\Facades\DataTables;

class PackageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('packages.index');
    }

    /**
     * Get data for DataTables.
     */
    public function getData()
    {
        $packages = Package::with('service')->select(['id', 'title', 'price', 'quantity', 'service_id', 'is_active', 'created_at']);

        return DataTables::of($packages)
            ->addIndexColumn()
            ->addColumn('action', function ($package) {
                return view('packages.actions', compact('package'));
            })
            ->editColumn('price', function ($package) {
                return number_format($package->price, 2) . ' جنيه';
            })
            ->addColumn('service_name', function ($package) {
                return $package->service ? $package->service->title : 'غير محدد';
            })
            ->editColumn('is_active', function ($package) {
                return $package->is_active ? 'نشط' : 'غير نشط';
            })
            ->editColumn('created_at', function ($package) {
                return $package->created_at->format('Y-m-d');
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $services = Service::all();
        return view('packages.create', compact('services'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:1',
            'service_id' => 'required|exists:services,id',
            'is_active' => 'boolean'
        ]);

        Package::create($request->all());

        return redirect()->route('packages.index')
            ->with('success', 'تم إنشاء الباقة بنجاح');
    }

    /**
     * Display the specified resource.
     */
    public function show(Package $package)
    {
        $package->load('services');
        return view('packages.show', compact('package'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Package $package)
    {
        $services = Service::all();
        $package->load('services');
        return view('packages.edit', compact('package', 'services'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Package $package)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'sessions_count' => 'required|integer|min:1',
            'description' => 'nullable|string',
            'services' => 'required|array|min:1',
            'services.*' => 'exists:services,id'
        ]);

        $package->update($request->except('services'));
        $package->services()->sync($request->services);

        return redirect()->route('packages.index')
            ->with('success', 'تم تحديث الباقة بنجاح');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Package $package)
    {
        $package->services()->detach();
        $package->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم حذف الباقة بنجاح'
        ]);
    }
}
