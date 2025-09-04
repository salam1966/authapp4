<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    use HasFactory;

    // Table name is "locations" by default (no need to set explicitly)

    // Mass assignable attributes
    protected $fillable = [
        'name',
    ];
}
