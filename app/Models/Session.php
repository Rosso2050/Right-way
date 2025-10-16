<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Constants\TransactionTypes;

class Session extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id', 'doctor_id', 'service_id', 'service_type_id', 'session_date', 'duration', 'status', 'notes', 'booked_by', 'done_by'
    ];

    protected $casts = [
        'session_date' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Session status constants
    const STATUS_WAITING = 'waiting';
    const STATUS_IN_PROGRESS = 'in_progress';
    const STATUS_COMPLETED = 'completed';
    const STATUS_CANCELLED = 'cancelled';

    // Relationships
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function serviceType()
    {
        return $this->belongsTo(ServiceType::class);
    }

    public function bookedByUser()
    {
        return $this->belongsTo(User::class, 'booked_by');
    }

    public function doneByUser()
    {
        return $this->belongsTo(User::class, 'done_by');
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'affecting');
    }

    // Scopes
    public function scopeWaiting($query)
    {
        return $query->whereNull('done_by');
    }

    public function scopeCompleted($query)
    {
        return $query->whereNotNull('done_by');
    }

    public function scopeForDoctor($query, $doctorId)
    {
        return $query->where('doctor_id', $doctorId);
    }

    public function scopeByServiceType($query, $serviceTypeId)
    {
        return $query->where('service_type_id', $serviceTypeId);
    }

    // Methods
    public function markAsCompleted($doneBy = null)
    {
        $this->done_by = $doneBy ?? auth()->id();
        $this->save();

        // Create doctor session percentage transaction
        $this->createDoctorSessionTransaction();

        // Decrease patient balance if applicable
        $this->decreasePatientBalance();

        return true;
    }

    private function createDoctorSessionTransaction()
    {
        $doctor = $this->doctor;
        if (!$doctor || !$doctor->session_percent || $doctor->session_percent <= 0) {
            return;
        }

        $amount = $this->calculateDoctorSessionPercent();
        
        if ($amount > 0) {
            Transaction::create([
                'from' => $this->patient_id,
                'to' => $this->doctor_id,
                'type' => TransactionTypes::SESSION_PERCENT,
                'amount' => $amount,
                'affecting' => $this->id,
                'note' => 'نسبة طبيب للجلسة رقم ' . $this->id,
                'created_by' => $this->done_by
            ]);
        }
    }

    private function calculateDoctorSessionPercent()
    {
        $doctor = $this->doctor;
        if (!$doctor || !$doctor->session_percent) {
            return 0;
        }

        // Find related patient order
        $patientOrder = PatientOrder::where('patient_id', $this->patient_id)
            ->where('service_id', $this->service_id)
            ->latest()
            ->first();

        if (!$patientOrder) {
            return 0;
        }

        $sessionPercent = $doctor->session_percent / 100;

        if ($patientOrder->package_id) {
            // Package order: (Package price ÷ number of sessions) * doctor session_percent / 100
            $package = $patientOrder->package;
            if ($package && $package->quantity > 0) {
                $pricePerSession = $package->price / $package->quantity;
                return $pricePerSession * $sessionPercent;
            }
        } else {
            // Service order: order price * doctor session_percent / 100
            return $patientOrder->price * $sessionPercent;
        }

        return 0;
    }

    private function decreasePatientBalance()
    {
        // Find patient balance for this service
        $patientBalance = PatientBalance::whereHas('patientOrder', function($query) {
            $query->where('patient_id', $this->patient_id)
                  ->where('service_id', $this->service_id);
        })->where('balance', '>', 0)->first();

        if ($patientBalance) {
            $patientBalance->decreaseBalance(1);
        }
    }

    // Accessors
    public function getStatusAttribute()
    {
        if ($this->done_by) {
            return self::STATUS_COMPLETED;
        }
        return self::STATUS_WAITING;
    }

    public function getStatusTextAttribute()
    {
        switch ($this->status) {
            case self::STATUS_WAITING:
                return 'في الانتظار';
            case self::STATUS_COMPLETED:
                return 'مكتملة';
            case self::STATUS_IN_PROGRESS:
                return 'جارية';
            case self::STATUS_CANCELLED:
                return 'ملغية';
            default:
                return 'غير محدد';
        }
    }

    public function getDurationAttribute()
    {
        if ($this->done_by && $this->updated_at && $this->created_at) {
            return $this->created_at->diffInMinutes($this->updated_at) . ' دقيقة';
        }
        return 'غير محدد';
    }
}