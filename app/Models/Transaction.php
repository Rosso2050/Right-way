<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Constants\TransactionTypes;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'from', 'to', 'type', 'amount', 'paymentway_id', 'affecting', 'note', 'created_by'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'type' => 'integer',
    ];

    // Relationships
    public function fromUser()
    {
        return $this->belongsTo(User::class, 'from');
    }

    public function toUser()
    {
        return $this->belongsTo(User::class, 'to');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function paymentWay()
    {
        return $this->belongsTo(PaymentWay::class, 'paymentway_id');
    }

    public function fromReferralDoctor()
    {
        return $this->belongsTo(ReferralDoctor::class, 'from');
    }

    public function toReferralDoctor()
    {
        return $this->belongsTo(ReferralDoctor::class, 'to');
    }

    public function fromCashBox()
    {
        return $this->belongsTo(CashBox::class, 'from');
    }

    public function toCashBox()
    {
        return $this->belongsTo(CashBox::class, 'to');
    }

    public function patientOrder()
    {
        return $this->belongsTo(PatientOrder::class, 'affecting');
    }

    // Accessors
    public function getTypeNameAttribute()
    {
        return TransactionTypes::getTypeName($this->type);
    }

    // Scopes
    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeIncome($query)
    {
        return $query->where('type', TransactionTypes::ORDER);
    }

    public function scopeExpenses($query)
    {
        return $query->whereIn('type', [
            TransactionTypes::EXPENSES,
            TransactionTypes::EMPLOYEE_WITHDRAWALS,
            TransactionTypes::CASHBOX_DELIVER
        ]);
    }

    public function scopeUserBalance($query, $userId)
    {
        return $query->where(function($q) use ($userId) {
            $q->where('to', $userId)
              ->whereIn('type', [
                  TransactionTypes::USER_REFERRAL,
                  TransactionTypes::SALARIES,
                  TransactionTypes::SESSION_PERCENT,
                  TransactionTypes::DOCTOR_REFERRAL
              ]);
        })->orWhere(function($q) use ($userId) {
            $q->where('from', $userId)
              ->where('type', TransactionTypes::EMPLOYEE_WITHDRAWALS);
        });
    }
}