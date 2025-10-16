<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Patient extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'mobile_1', 'mobile_2', 'national_id', 'birth_date', 'gender', 
        'address', 'chronic_diseases', 'allergies', 'surgeries', 'notes',
        'referral_source', 'referral_doctor_id', 'referral_patient_id', 'created_by'
    ];

    protected $casts = [
        'birth_date' => 'date',
        'chronic_diseases' => 'array',
        'allergies' => 'array',
        'surgeries' => 'array',
    ];

    // Relationships
    public function referralDoctor()
    {
        return $this->belongsTo(ReferralDoctor::class);
    }

    public function referralPatient()
    {
        return $this->belongsTo(Patient::class, 'referral_patient_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function orders()
    {
        return $this->hasMany(PatientOrder::class);
    }

    public function sessions()
    {
        return $this->hasMany(Session::class);
    }

    public function balances()
    {
        return $this->hasManyThrough(PatientBalance::class, PatientOrder::class, 'patient_id', 'patient_order_id');
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'from');
    }

    // Chronic diseases relationship
    public function chronicDiseasesList()
    {
        if (!$this->chronic_diseases) {
            return collect();
        }
        return ChronicDisease::whereIn('id', $this->chronic_diseases)->get();
    }

    // Allergies relationship
    public function allergiesList()
    {
        if (!$this->allergies) {
            return collect();
        }
        return Allergy::whereIn('id', $this->allergies)->get();
    }

    // Surgeries relationship
    public function surgeriesList()
    {
        if (!$this->surgeries) {
            return collect();
        }
        return Surgery::whereIn('id', $this->surgeries)->get();
    }

    // Accessors
    public function getAgeAttribute()
    {
        return $this->dob ? Carbon::parse($this->dob)->age : null;
    }

    public function getReferralSourceAttribute()
    {
        if ($this->referral_doctor_id) {
            return 'referral_doctor';
        } elseif ($this->referral_id) {
            return 'user';
        }
        return null;
    }

    public function getReferralNameAttribute()
    {
        if ($this->referral_doctor_id && $this->referralDoctor) {
            return $this->referralDoctor->name;
        } elseif ($this->referral_id && $this->referralUser) {
            return $this->referralUser->name;
        }
        return 'لا يوجد';
    }

    // Methods
    public function getTotalBalance()
    {
        $patientService = app(\App\Services\PatientService::class);
        return $patientService->getPatientBalance($this->id);
    }

    public function getAvailableServices()
    {
        $balances = $this->patientBalances()->where('balance', '>', 0)->get();
        $services = [];
        
        foreach ($balances as $balance) {
            $serviceId = $balance->patientOrder->service_id;
            
            // Count completed sessions for this service
            $completedSessions = $this->sessions()
                ->where('service_id', $serviceId)
                ->whereNotNull('done_by')
                ->count();
            
            // Calculate remaining balance
            $remainingBalance = $balance->balance - $completedSessions;
            
            if ($remainingBalance > 0) {
                $services[] = [
                    'service' => $balance->service,
                    'balance' => $remainingBalance
                ];
            }
        }
        
        return $services;
    }
}