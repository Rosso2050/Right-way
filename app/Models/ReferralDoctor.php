<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReferralDoctor extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'mobile', 'speciality', 'referral_percent', 'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'referral_percent' => 'decimal:2',
    ];

    // Relationships
    public function patients()
    {
        return $this->hasMany(Patient::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'to');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeWithReferralPercent($query)
    {
        return $query->where('referral_percent', '>', 0);
    }

    // Accessors
    public function getStatusTextAttribute()
    {
        return $this->is_active ? 'نشط' : 'غير نشط';
    }

    public function getFullNameAttribute()
    {
        return $this->name . ' - ' . $this->speciality;
    }

    // Methods
    public function calculateBalance()
    {
        $income = $this->transactions()
            ->where('type', \App\Constants\TransactionTypes::DOCTOR_REFERRAL)
            ->sum('amount');
        
        $withdrawals = Transaction::where('from', $this->id)
            ->where('type', \App\Constants\TransactionTypes::EMPLOYEE_WITHDRAWALS)
            ->sum('amount');
        
        return $income - $withdrawals;
    }
}