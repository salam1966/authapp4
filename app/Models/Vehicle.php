<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     * (Optional, since Laravel will pluralize Vehicle → vehicles automatically)
     */
    protected $table = 'vehicles';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'area',
        'registration_no',
        'brand',
        'model',
        'manufacture_year',
        'fuel_type',
        'location_pop',
        'purpose',
        'engine_no',
        'chassis_no',
        'mileage_from_purchase',
        'inst_date',
        'as_of_date',
        'yis',
        'unit_cost',
        'car_age_years',
    ];

    /**
     * The attributes that should be cast to native types.
     */
    protected $casts = [
        'manufacture_year' => 'integer',
        'mileage_from_purchase' => 'integer',
        'inst_date' => 'date',
        'as_of_date' => 'date',
        'yis' => 'integer',
        'unit_cost' => 'decimal:2',
        'car_age_years' => 'integer',
    ];

    /**
     * Accessors / Mutators can be added if needed.
     * Example: Format cost with commas automatically.
     */
    public function getFormattedCostAttribute(): ?string
    {
        return $this->unit_cost ? number_format($this->unit_cost, 2) : null;
    }

    /**
     * Example: Compute real age dynamically from manufacture year.
     */
    public function getComputedCarAgeAttribute(): ?int
    {
        return $this->manufacture_year
            ? now()->year - $this->manufacture_year
            : null;
    }
}
