<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\PatientOrder;
use App\Models\Service;
use App\Models\Package;
use App\Models\ReferralDoctor;
use App\Services\PatientService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class PatientController extends Controller
{
    protected $patientService;

    public function __construct(PatientService $patientService)
    {
        $this->patientService = $patientService;
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $patients = Patient::with(['referralPatient', 'createdBy'])
                ->select('patients.*');

            return DataTables::of($patients)
                ->addColumn('action', function ($patient) {
                    return view('patients.actions', compact('patient'));
                })
                ->addColumn('referral_info', function ($patient) {
                    if ($patient->referralPatient) {
                        return $patient->referralPatient->name;
                    }
                    return '-';
                })
                ->addColumn('balance', function ($patient) {
                    return $this->patientService->getPatientBalance($patient->id);
                })
                ->editColumn('created_at', function ($patient) {
                    return $patient->created_at->format('Y-m-d H:i');
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('patients.index');
    }

    public function create()
    {

        $referralDoctors = ReferralDoctor::active()->get();

        return view('patients.create', compact( 'referralDoctors'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'mobile_1' => 'required|string|max:20',
            'mobile_2' => 'nullable|string|max:20',
            'national_id' => 'nullable|string|max:20|unique:patients',
            'birth_date' => 'nullable|date',
            'gender' => 'nullable|in:male,female',
            'notes' => 'nullable|string',
            'referral_source' => 'nullable|in:patient,doctor,other',
            'referral_patient_id' => 'nullable|exists:patients,id',
            'referral_doctor_id' => 'nullable|exists:referral_doctors,id',
        ]);

        try {
            DB::beginTransaction();

            $patientData = $request->all();
            $patientData['created_by'] = Auth::id();

            $patient = $this->patientService->createPatient($patientData);

            DB::commit();

            return redirect()->route('patients.index')
                ->with('success', 'تم إنشاء المريض بنجاح');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()
                ->with('error', 'حدث خطأ أثناء إنشاء المريض: ' . $e->getMessage());
        }
    }

    public function show(Patient $patient)
    {
        $patient->load(['orders.service', 'orders.package', 'orders.balance']);
        $balance = $this->patientService->getPatientBalance($patient->id);
        $summary = $this->patientService->getPatientFinancialSummary($patient->id);

        return view('patients.show', compact('patient', 'balance', 'summary'));
    }

    public function edit(Patient $patient)
    {
        $referralPatients = Patient::where('id', '!=', $patient->id)
            ->select('id', 'name')->get();
        $referralDoctors = ReferralDoctor::active()->get();

        return view('patients.edit', compact('patient', 'referralPatients', 'referralDoctors'));
    }

    public function update(Request $request, Patient $patient)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'mobile_1' => 'required|string|max:20',
            'mobile_2' => 'nullable|string|max:20',
            'national_id' => 'nullable|string|max:20|unique:patients,national_id,' . $patient->id,
            'birth_date' => 'nullable|date',
            'gender' => 'nullable|in:male,female',
            'notes' => 'nullable|string',
            'referral_source' => 'nullable|in:patient,doctor,other',
            'referral_patient_id' => 'nullable|exists:patients,id',
            'referral_doctor_id' => 'nullable|exists:referral_doctors,id',
        ]);

        try {
            DB::beginTransaction();

            $this->patientService->updatePatient($patient, $request->all());

            DB::commit();

            return redirect()->route('patients.index')
                ->with('success', 'تم تحديث بيانات المريض بنجاح');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()
                ->with('error', 'حدث خطأ أثناء تحديث بيانات المريض: ' . $e->getMessage());
        }
    }

    public function destroy(Patient $patient)
    {
        try {
            // Check if patient has orders
            if ($patient->orders()->count() > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'لا يمكن حذف المريض لوجود طلبات مرتبطة به'
                ]);
            }

            $patient->delete();

            return response()->json([
                'success' => true,
                'message' => 'تم حذف المريض بنجاح'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء حذف المريض: ' . $e->getMessage()
            ]);
        }
    }

    public function createOrder(Patient $patient)
    {
        $services = Service::active()->get();
        $packages = Package::active()->get();

        return view('patients.create-order', compact('patient', 'services', 'packages'));
    }

    public function storeOrder(Request $request, Patient $patient)
    {
        $request->validate([
            'service_id' => 'nullable|exists:services,id',
            'package_id' => 'nullable|exists:packages,id',
            'price' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        // Validate that either service or package is selected
        if (!$request->service_id && !$request->package_id) {
            return back()->withInput()
                ->with('error', 'يجب اختيار خدمة أو باقة');
        }

        try {
            DB::beginTransaction();

            $orderData = $request->all();
            $orderData['patient_id'] = $patient->id;
            $orderData['created_by'] = Auth::id();

            $order = $this->patientService->createPatientOrder($orderData);

            DB::commit();

            return redirect()->route('patients.show', $patient)
                ->with('success', 'تم إنشاء الطلب بنجاح');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()
                ->with('error', 'حدث خطأ أثناء إنشاء الطلب: ' . $e->getMessage());
        }
    }

    public function search(Request $request)
    {
        $query = $request->get('q');

        // If no query provided, return all patients (limited to 50)
        if (empty($query)) {
            $patients = Patient::select('id', 'name', 'mobile_1')
                ->orderBy('name')
                ->limit(50)
                ->get();
        } else {
            if (strlen($query) < 2) {
                return response()->json([]);
            }
            $patients = $this->patientService->searchPatients($query, 10);
        }

        return response()->json($patients->map(function ($patient) {
            return [
                'id' => $patient->id,
                'text' => $patient->name . ' - ' . $patient->mobile_1,
                'name' => $patient->name,
                'mobile' => $patient->mobile_1,
            ];
        }));
    }

    public function getBalance(Patient $patient)
    {
        $balance = $this->patientService->getPatientBalance($patient->id);
        $summary = $this->patientService->getPatientFinancialSummary($patient->id);

        return response()->json([
            'balance' => $balance,
            'summary' => $summary
        ]);
    }

    /**
     * Export patients data
     */
    public function export(Request $request)
    {
        $format = $request->get('format', 'excel');
        $searchInput = $request->get('search_input');
        $gender = $request->get('gender');
        $referralSource = $request->get('referral_source');

        $query = Patient::with(['referralPatient', 'referralDoctor', 'createdBy']);

        // Apply filters
        if ($searchInput) {
            $query->where(function($q) use ($searchInput) {
                $q->where('name', 'like', '%' . $searchInput . '%')
                  ->orWhere('mobile_1', 'like', '%' . $searchInput . '%')
                  ->orWhere('mobile_2', 'like', '%' . $searchInput . '%')
                  ->orWhere('national_id', 'like', '%' . $searchInput . '%');
            });
        }

        if ($gender) {
            $query->where('gender', $gender);
        }

        if ($referralSource) {
            $query->where('referral_source', $referralSource);
        }

        $patients = $query->get();

        // For now, return a simple response indicating export functionality
        // In a real implementation, you would generate Excel/PDF files here
        return response()->json([
            'success' => true,
            'message' => 'سيتم تصدير بيانات المرضى قريباً',
            'count' => $patients->count(),
            'format' => $format
        ]);
    }
}
