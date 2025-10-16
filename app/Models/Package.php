<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'is_active', 'service_id', 'quantity', 'price'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'quantity' => 'integer',
        'price' => 'decimal:2',
    ];

    // Relationships
    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function patientOrders()
    {
        return $this->hasMany(PatientOrder::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByService($query, $serviceId)
    {
        return $query->where('service_id', $serviceId);
    }

    // Accessors
    public function getStatusTextAttribute()
    {
        return $this->is_active ? 'نشط' : 'غير نشط';
    }

    public function getPricePerSessionAttribute()
    {
        return $this->quantity > 0 ? $this->price / $this->quantity : 0;
    }
}