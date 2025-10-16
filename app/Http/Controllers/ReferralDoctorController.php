<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ReferralDoctor;
use Yajra\DataTables\Facades\DataTables;

class ReferralDoctorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('referral-doctors.index');
    }

    /**
     * Get data for DataTables.
     */
    public function getData()
    {
        $doctors = ReferralDoctor::select(['id', 'name', 'mobile', 'speciality', 'referral_percent', 'is_active', 'created_at']);
        
        return DataTables::of($doctors)
            ->addIndexColumn()
            ->addColumn('action', function ($doctor) {
                return view('referral-doctors.actions', compact('doctor'));
            })
            ->editColumn('referral_percent', function ($doctor) {
                return $doctor->referral_percent . '%';
            })
            ->editColumn('is_active', function ($doctor) {
                return $doctor->is_active ? 'نشط' : 'غير نشط';
            })
            ->editColumn('created_at', function ($doctor) {
                return $doctor->created_at->format('Y-m-d');
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('referral-doctors.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'specialty' => 'required|string|max:255',
            'commission_rate' => 'required|numeric|min:0|max:100',
            'address' => 'nullable|string'
        ]);

        ReferralDoctor::create($request->all());

        return redirect()->route('referral-doctors.index')
            ->with('success', 'تم إنشاء الطبيب المحول بنجاح');
    }

    /**
     * Display the specified resource.
     */
    public function show(ReferralDoctor $referralDoctor)
    {
        return view('referral-doctors.show', compact('referralDoctor'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ReferralDoctor $referralDoctor)
    {
        return view('referral-doctors.edit', compact('referralDoctor'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ReferralDoctor $referralDoctor)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'specialty' => 'required|string|max:255',
            'commission_rate' => 'required|numeric|min:0|max:100',
            'address' => 'nullable|string'
        ]);

        $referralDoctor->update($request->all());

        return redirect()->route('referral-doctors.index')
            ->with('success', 'تم تحديث الطبيب المحول بنجاح');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ReferralDoctor $referralDoctor)
    {
        $referralDoctor->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم حذف الطبيب المحول بنجاح'
        ]);
    }

    /**
     * Get referral doctor statistics.
     */
    public function getStatistics(ReferralDoctor $referralDoctor)
    {
        // This would contain statistics logic
        return response()->json([
            'total_referrals' => 0,
            'total_commission' => 0
        ]);
    }
}