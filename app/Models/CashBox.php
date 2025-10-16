<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Constants\TransactionTypes;

class CashBox extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'user_id', 'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'to');
    }

    public function fromTransactions()
    {
        return $this->hasMany(Transaction::class, 'from');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    // Methods
    public function calculateBalance($paymentWayId = null)
    {
        $query = Transaction::where(function($q) {
            $q->where('to', $this->id)
              ->where('type', TransactionTypes::ORDER);
        })->orWhere(function($q) {
            $q->where('from', $this->id)
              ->whereIn('type', [
                  TransactionTypes::EXPENSES,
                  TransactionTypes::EMPLOYEE_WITHDRAWALS,
                  TransactionTypes::CASHBOX_DELIVER
              ]);
        });

        if ($paymentWayId) {
            $query->where('paymentway_id', $paymentWayId);
        }

        $income = Transaction::where('to', $this->id)
            ->where('type', TransactionTypes::ORDER)
            ->when($paymentWayId, function($q) use ($paymentWayId) {
                return $q->where('paymentway_id', $paymentWayId);
            })
            ->sum('amount');

        $expenses = Transaction::where('from', $this->id)
            ->whereIn('type', [
                TransactionTypes::EXPENSES,
                TransactionTypes::EMPLOYEE_WITHDRAWALS,
                TransactionTypes::CASHBOX_DELIVER
            ])
            ->when($paymentWayId, function($q) use ($paymentWayId) {
                return $q->where('paymentway_id', $paymentWayId);
            })
            ->sum('amount');

        return $income - $expenses;
    }

    public function deliverBalance($paymentWayId, $amount, $deliveredBy)
    {
        // Create delivery transaction
        Transaction::create([
            'from' => $this->id,
            'to' => null,
            'type' => TransactionTypes::CASHBOX_DELIVER,
            'amount' => $amount,
            'paymentway_id' => $paymentWayId,
            'affecting' => null,
            'note' => 'تسليم رصيد صندوق ' . $this->title,
            'created_by' => $deliveredBy
        ]);

        return true;
    }

    // Accessors
    public function getStatusTextAttribute()
    {
        return $this->is_active ? 'نشط' : 'غير نشط';
    }

    public function getFullNameAttribute()
    {
        return $this->title . ' - ' . ($this->user ? $this->user->name : 'غير محدد');
    }
}