<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Constants\TransactionTypes;

class PaymentWay extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Relationships
    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'paymentway_id');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Methods
    public function calculateBalance()
    {
        $income = $this->transactions()
            ->where('type', TransactionTypes::ORDER)
            ->sum('amount');

        $expenses = $this->transactions()
            ->whereIn('type', [
                TransactionTypes::EXPENSES,
                TransactionTypes::EMPLOYEE_WITHDRAWALS,
                TransactionTypes::CASHBOX_DELIVER
            ])
            ->sum('amount');

        return $income - $expenses;
    }

    public function getIncomeTransactions()
    {
        return $this->transactions()
            ->where('type', TransactionTypes::ORDER)
            ->with(['fromUser', 'toUser', 'creator'])
            ->latest();
    }

    public function getExpenseTransactions()
    {
        return $this->transactions()
            ->whereIn('type', [
                TransactionTypes::EXPENSES,
                TransactionTypes::EMPLOYEE_WITHDRAWALS,
                TransactionTypes::CASHBOX_DELIVER
            ])
            ->with(['fromUser', 'toUser', 'creator'])
            ->latest();
    }

    // Accessors
    public function getStatusTextAttribute()
    {
        return $this->is_active ? 'نشط' : 'غير نشط';
    }

    public function getBalanceStatusAttribute()
    {
        $balance = $this->calculateBalance();
        if ($balance > 0) {
            return 'موجب';
        } elseif ($balance < 0) {
            return 'سالب';
        } else {
            return 'صفر';
        }
    }
}