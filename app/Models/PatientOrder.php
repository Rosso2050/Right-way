<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Constants\TransactionTypes;

class PatientOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id', 'service_id', 'package_id', 'price', 'discount', 
        'final_price', 'notes', 'created_by'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'discount' => 'decimal:2',
        'final_price' => 'decimal:2',
    ];

    // Relationships
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function package()
    {
        return $this->belongsTo(Package::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'affecting');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function balance()
    {
        return $this->hasOne(PatientBalance::class);
    }

    // Boot method to handle automatic calculations
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($order) {
            // Set price based on package or service
            if ($order->package_id) {
                $package = Package::find($order->package_id);
                $order->price = $package ? $package->price : 0;
            } else {
                $service = Service::find($order->service_id);
                $order->price = $service ? $service->price : 0;
            }
        });

        static::created(function ($order) {
            $order->handleOrderCreation();
        });
    }

    // Methods
    public function handleOrderCreation()
    {
        // 1. Create patient balance if service has balance
        if ($this->service && $this->hasBalance()) {
            $this->createPatientBalance();
        }

        // 2. Create referral doctor transaction if applicable
        if ($this->patient->referral_doctor_id) {
            $referralDoctor = $this->patient->referralDoctor;
            if ($referralDoctor && $referralDoctor->referral_percent > 0) {
                $this->createReferralDoctorTransaction($referralDoctor);
            }
        }

        // 3. Create user referral transaction if applicable
        if ($this->patient->referral_id) {
            $referralUser = $this->patient->referralUser;
            if ($referralUser && $referralUser->referral_commission_percent > 0) {
                $this->createUserReferralTransaction($referralUser);
            }
        }
    }

    private function hasBalance()
    {
        // Determine if service has balance (you can customize this logic)
        return $this->package_id ? $this->package->quantity > 1 : false;
    }

    private function createPatientBalance()
    {
        PatientBalance::create([
            'patient_order_id' => $this->id,
            'balance' => $this->package ? $this->package->quantity : $this->quantity,
            'service' => $this->service->title
        ]);
    }

    private function createReferralDoctorTransaction($referralDoctor)
    {
        $amount = ($this->price * $referralDoctor->referral_percent) / 100;
        
        Transaction::create([
            'from' => $this->patient_id,
            'to' => $referralDoctor->id,
            'type' => TransactionTypes::DOCTOR_REFERRAL,
            'amount' => $amount,
            'affecting' => $this->id,
            'note' => 'عمولة إحالة طبيب للطلب رقم ' . $this->id,
            'created_by' => auth()->id() ?? 1
        ]);
    }

    private function createUserReferralTransaction($referralUser)
    {
        $amount = ($this->price * $referralUser->referral_commission_percent) / 100;
        
        Transaction::create([
            'from' => $this->patient_id,
            'to' => $referralUser->id,
            'type' => TransactionTypes::USER_REFERRAL,
            'amount' => $amount,
            'affecting' => $this->id,
            'note' => 'عمولة إحالة مستخدم للطلب رقم ' . $this->id,
            'created_by' => auth()->id() ?? 1
        ]);
    }

    // Accessors
    public function getOrderTypeAttribute()
    {
        return $this->package_id ? 'باقة' : 'خدمة';
    }

    public function getItemNameAttribute()
    {
        return $this->package_id ? $this->package->title : $this->service->title;
    }
}