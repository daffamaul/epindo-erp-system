<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Incoming extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'raw_material_id',
        'quantity',
        'arrival_date',
        'coating_type_requested',
        'batch_number',
        'notes',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function rawMaterial()
    {
        return $this->belongsTo(RawMaterial::class);
    }

    public function productions()
    {
        return $this->hasMany(Production::class);
    }
}
