<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'is_active', 'price', 'service_type_id'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'price' => 'decimal:2',
    ];

    // Relationships
    public function serviceType()
    {
        return $this->belongsTo(ServiceType::class);
    }

    public function packages()
    {
        return $this->hasMany(Package::class);
    }

    public function patientOrders()
    {
        return $this->hasMany(PatientOrder::class);
    }

    public function sessions()
    {
        return $this->hasMany(Session::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByServiceType($query, $serviceTypeId)
    {
        return $query->where('service_type_id', $serviceTypeId);
    }

    // Accessors
    public function getStatusTextAttribute()
    {
        return $this->is_active ? 'نشط' : 'غير نشط';
    }
}