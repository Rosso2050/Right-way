<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PatientBalance extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_order_id', 'balance', 'service'
    ];

    protected $casts = [
        'balance' => 'decimal:2',
    ];

    // Relationships
    public function patientOrder()
    {
        return $this->belongsTo(PatientOrder::class);
    }

    public function patient()
    {
        return $this->hasOneThrough(Patient::class, PatientOrder::class, 'id', 'id', 'patient_order_id', 'patient_id');
    }

    // Scopes
    public function scopeWithBalance($query)
    {
        return $query->where('balance', '>', 0);
    }

    // Accessors
    public function getIsFullyPaidAttribute()
    {
        return $this->balance <= 0;
    }

    public function getHasBalanceAttribute()
    {
        return $this->balance > 0;
    }

    public function scopeFullyPaid($query)
    {
        return $query->where('balance', '<=', 0);
    }

    // Methods
    public function decreaseBalance($amount)
    {
        if ($this->balance >= $amount) {
            $this->balance -= $amount;
            $this->save();
            return true;
        }
        return false;
    }

    public function increaseBalance($amount)
    {
        $this->balance += $amount;
        $this->save();
        return true;
    }

    // Accessors
    public function getStatusTextAttribute()
    {
        return $this->balance > 0 ? 'متاح' : 'منتهي';
    }
}