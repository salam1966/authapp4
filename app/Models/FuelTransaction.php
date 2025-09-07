<?php

// app/Models/FuelTransaction.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FuelTransaction extends Model
{
    protected $fillable = [
        'tx_date','vehicle_id','initiator_id','fuel_type','odometer',
        'litres','rate_per_litre','amount',
        'payment_method','payment_ref','payer_phone','attachment_path',
        'status','submitted_by','submitted_at',
        'supervisor_id','supervisor_at','director_id','director_at',
        'paid_by','paid_at','payment_note','reject_reason'
    ];

    protected $casts = [
        'tx_date' => 'date',
        'submitted_at' => 'datetime',
        'supervisor_at' => 'datetime',
        'director_at' => 'datetime',
        'paid_at' => 'datetime',
    ];

    public function vehicle()     { return $this->belongsTo(Vehicle::class); }
    public function initiator()   { return $this->belongsTo(Employee::class, 'initiator_id'); }
    public function submittedBy() { return $this->belongsTo(User::class, 'submitted_by'); }
    public function supervisor()  { return $this->belongsTo(User::class, 'supervisor_id'); }
    public function director()    { return $this->belongsTo(User::class, 'director_id'); }
    public function paidBy()      { return $this->belongsTo(User::class, 'paid_by'); }

    // Convenience
    public function isEditableByCreator(): bool
    {
        return in_array($this->status, ['draft','submitted'])
            && is_null($this->supervisor_at)
            && is_null($this->director_at);
    }
}
