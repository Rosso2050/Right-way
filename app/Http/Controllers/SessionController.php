<?php

namespace App\Http\Controllers;

use App\Models\Session;
use App\Models\Patient;
use App\Models\User;
use App\Models\Service;
use App\Services\SessionService;
use App\Constants\SessionStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;

class SessionController extends Controller
{
    protected $sessionService;

    public function __construct(SessionService $sessionService)
    {
        $this->sessionService = $sessionService;
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $sessions = Session::with(['patient', 'doctor', 'service', 'createdBy'])
                ->latest();

            // Apply filters
            if ($request->status) {
                $sessions->where('status', $request->status);
            }

            if ($request->doctor_id) {
                $sessions->where('doctor_id', $request->doctor_id);
            }

            if ($request->date_from) {
                $sessions->whereDate('session_date', '>=', $request->date_from);
            }

            if ($request->date_to) {
                $sessions->whereDate('session_date', '<=', $request->date_to);
            }

            return DataTables::of($sessions)
                ->addColumn('action', function ($session) {
                    return view('sessions.actions', compact('session'));
                })
                ->addColumn('patient_info', function ($session) {
                    return $session->patient->name . '<br><small>' . $session->patient->mobile_1 . '</small>';
                })
                ->addColumn('doctor_info', function ($session) {
                    return $session->doctor->name;
                })
                ->addColumn('session_datetime', function ($session) {
                    return $session->session_date->format('Y-m-d') . '<br>' . 
                           $session->session_date->format('H:i');
                })
                ->addColumn('status_badge', function ($session) {
                    return '<span class="badge ' . $session->status_badge_class . '">' . 
                           $session->status_name . '</span>';
                })
                ->editColumn('created_at', function ($session) {
                    return $session->created_at->format('Y-m-d H:i');
                })
                ->rawColumns(['action', 'patient_info', 'session_datetime', 'status_badge'])
                ->make(true);
        }

        $doctors = User::whereHas('roles', function($q) {
            $q->where('name', 'doctor');
        })->get();
        $services = Service::active()->get();
        $statuses = SessionStatus::getAll();
        
        return view('sessions.index', compact('doctors', 'services', 'statuses'));
    }

    public function create()
    {
        $doctors = User::whereHas('roles', function($q) {
            $q->where('name', 'doctor');
        })->get();
        $services = Service::active()->get();
        
        return view('sessions.create', compact('doctors', 'services'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:users,id',
            'service_id' => 'required|exists:services,id',
            'session_date' => 'required|date|after_or_equal:today',
            'session_time' => 'required|date_format:H:i',
            'duration' => 'nullable|integer|min:15|max:240',
            'notes' => 'nullable|string|max:500',
        ]);

        try {
            DB::beginTransaction();

            // Combine date and time into a single datetime field
            $sessionDateTime = Carbon::parse($request->session_date . ' ' . $request->session_time);
            
            $sessionData = $request->all();
            $sessionData['session_date'] = $sessionDateTime;
            $sessionData['booked_by'] = Auth::id();
            $sessionData['status'] = SessionStatus::BOOKED;
            
            // Remove the separate session_time field as it's now combined
            unset($sessionData['session_time']);

            $session = $this->sessionService->bookSession($sessionData);

            DB::commit();

            return redirect()->route('sessions.index')
                ->with('success', 'تم حجز الجلسة بنجاح');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()
                ->with('error', 'حدث خطأ أثناء حجز الجلسة: ' . $e->getMessage());
        }
    }

    public function show(Session $session)
    {
        $session->load(['patient', 'doctor', 'service', 'createdBy']);
        
        return view('sessions.show', compact('session'));
    }

    public function edit(Session $session)
    {
        if (!$session->can_be_rescheduled) {
            return redirect()->route('sessions.index')
                ->with('error', 'لا يمكن تعديل هذه الجلسة');
        }

        $doctors = User::whereHas('roles', function($q) {
            $q->where('name', 'doctor');
        })->get();
        $services = Service::active()->get();
        
        return view('sessions.edit', compact('session', 'doctors', 'services'));
    }

    public function update(Request $request, Session $session)
    {
        if (!$session->can_be_rescheduled) {
            return redirect()->route('sessions.index')
                ->with('error', 'لا يمكن تعديل هذه الجلسة');
        }

        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:users,id',
            'service_id' => 'required|exists:services,id',
            'session_date' => 'required|date|after_or_equal:today',
            'session_time' => 'required|date_format:H:i',
            'duration' => 'nullable|integer|min:15|max:240',
            'notes' => 'nullable|string|max:500',
        ]);

        try {
            DB::beginTransaction();

            // Check for conflicts (excluding current session)
            $conflicts = $this->sessionService->checkTimeSlotAvailability(
                $request->doctor_id,
                $request->session_date,
                $request->session_time,
                $request->duration ?? 60,
                $session->id
            );

            if (!empty($conflicts)) {
                return back()->withInput()
                    ->with('error', 'الوقت المحدد غير متاح. يوجد تعارض مع جلسة أخرى.');
            }

            $this->sessionService->rescheduleSession($session, $request->all());

            DB::commit();

            return redirect()->route('sessions.index')
                ->with('success', 'تم تحديث الجلسة بنجاح');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()
                ->with('error', 'حدث خطأ أثناء تحديث الجلسة: ' . $e->getMessage());
        }
    }

    public function destroy(Session $session)
    {
        try {
            if (!$session->can_be_cancelled) {
                return response()->json([
                    'success' => false,
                    'message' => 'لا يمكن حذف هذه الجلسة'
                ]);
            }

            $session->delete();

            return response()->json([
                'success' => true,
                'message' => 'تم حذف الجلسة بنجاح'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء حذف الجلسة: ' . $e->getMessage()
            ]);
        }
    }

    public function confirm(Session $session)
    {
        try {
            $this->sessionService->confirmSession($session);
            
            return response()->json([
                'success' => true,
                'message' => 'تم تأكيد الجلسة بنجاح'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء تأكيد الجلسة: ' . $e->getMessage()
            ]);
        }
    }

    public function start(Session $session)
    {
        try {
            $this->sessionService->startSession($session);
            
            return response()->json([
                'success' => true,
                'message' => 'تم بدء الجلسة بنجاح'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء بدء الجلسة: ' . $e->getMessage()
            ]);
        }
    }

    public function complete(Request $request, Session $session)
    {
        $request->validate([
            'notes' => 'nullable|string|max:1000',
        ]);

        try {
            $this->sessionService->completeSession($session, $request->notes);
            
            return response()->json([
                'success' => true,
                'message' => 'تم إنهاء الجلسة بنجاح'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء إنهاء الجلسة: ' . $e->getMessage()
            ]);
        }
    }

    public function cancel(Request $request, Session $session)
    {
        $request->validate([
            'cancellation_reason' => 'required|string|max:500',
        ]);

        try {
            $this->sessionService->cancelSession($session, $request->cancellation_reason);
            
            return response()->json([
                'success' => true,
                'message' => 'تم إلغاء الجلسة بنجاح'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء إلغاء الجلسة: ' . $e->getMessage()
            ]);
        }
    }

    public function markNoShow(Request $request, Session $session)
    {
        $request->validate([
            'reason' => 'nullable|string|max:500',
        ]);

        try {
            $this->sessionService->markNoShow($session, $request->reason);
            
            return response()->json([
                'success' => true,
                'message' => 'تم تسجيل عدم الحضور بنجاح'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء تسجيل عدم الحضور: ' . $e->getMessage()
            ]);
        }
    }

    public function getAvailableSlots(Request $request)
    {
        $request->validate([
            'doctor_id' => 'required|exists:users,id',
            'date' => 'required|date|after_or_equal:today',
            'duration' => 'nullable|integer|min:15|max:240',
        ]);

        $slots = $this->sessionService->getAvailableTimeSlots(
            $request->doctor_id,
            $request->date,
            $request->duration ?? 60
        );

        return response()->json($slots);
    }

    public function getDoctorSchedule(Request $request)
    {
        $request->validate([
            'doctor_id' => 'required|exists:users,id',
            'date' => 'required|date',
        ]);

        $schedule = $this->sessionService->getDoctorSchedule(
            $request->doctor_id,
            $request->date
        );

        return response()->json($schedule);
    }

    public function getPatientHistory(Patient $patient)
    {
        $history = $this->sessionService->getPatientSessionHistory($patient->id);
        
        return response()->json($history);
    }

    public function getDoctorStats(User $doctor, Request $request)
    {
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');
        
        $stats = $this->sessionService->getDoctorSessionStats(
            $doctor->id,
            $startDate,
            $endDate
        );
        
        return response()->json($stats);
    }

    public function calendar(Request $request)
    {
        $doctorId = $request->get('doctor_id');
        $startDate = $request->get('start', now()->startOfMonth()->toDateString());
        $endDate = $request->get('end', now()->endOfMonth()->toDateString());
        
        $sessions = Session::with(['patient', 'doctor', 'service'])
            ->whereBetween('session_date', [$startDate, $endDate]);
        
        if ($doctorId) {
            $sessions->where('doctor_id', $doctorId);
        }
        
        $events = $sessions->get()->map(function ($session) {
            return [
                'id' => $session->id,
                'title' => $session->patient->name . ' - ' . $session->service->name,
                'start' => $session->session_date_time->toISOString(),
                'end' => $session->session_date_time->addMinutes($session->duration ?? 60)->toISOString(),
                'backgroundColor' => $this->getStatusColor($session->status),
                'borderColor' => $this->getStatusColor($session->status),
                'textColor' => '#fff',
                'extendedProps' => [
                    'patient' => $session->patient->name,
                    'doctor' => $session->doctor->name,
                    'service' => $session->service->name,
                    'status' => $session->status_name,
                    'mobile' => $session->patient->mobile_1,
                ]
            ];
        });
        
        return response()->json($events);
    }

    private function getStatusColor($status)
    {
        return match($status) {
            SessionStatus::BOOKED => '#007bff',
            SessionStatus::CONFIRMED => '#28a745',
            SessionStatus::IN_PROGRESS => '#ffc107',
            SessionStatus::COMPLETED => '#6c757d',
            SessionStatus::CANCELLED => '#dc3545',
            SessionStatus::NO_SHOW => '#fd7e14',
            default => '#6c757d'
        };
    }
}