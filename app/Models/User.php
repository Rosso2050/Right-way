<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'email', 'password', 'mobile_1', 'mobile_2', 'national_id',
        'referral_commission_percent', 'session_percent', 'salary', 'user_type',
        'related_service_types'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'related_service_types' => 'array',
        'referral_commission_percent' => 'decimal:2',
        'session_percent' => 'decimal:2',
        'salary' => 'decimal:2',
    ];

    // User types constants
    const USER_TYPE_SUPERADMIN = 'superadmin';
    const USER_TYPE_EMPLOYEE = 'employee';
    const USER_TYPE_DOCTOR = 'doctor';

    public static function getUserTypes()
    {
        return [
            self::USER_TYPE_SUPERADMIN => 'مدير النظام',
            self::USER_TYPE_EMPLOYEE => 'موظف',
            self::USER_TYPE_DOCTOR => 'طبيب',
        ];
    }

    // Relationships
    public function sessions()
    {
        return $this->hasMany(Session::class, 'doctor_id');
    }

    public function bookedSessions()
    {
        return $this->hasMany(Session::class, 'booked_by');
    }

    public function doneSessions()
    {
        return $this->hasMany(Session::class, 'done_by');
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'to');
    }

    public function createdTransactions()
    {
        return $this->hasMany(Transaction::class, 'created_by');
    }

    public function cashBoxes()
    {
        return $this->hasMany(CashBox::class);
    }

    public function referredPatients()
    {
        return $this->hasMany(Patient::class, 'referral_id');
    }
}
