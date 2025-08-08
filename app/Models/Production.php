<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Production extends Model
{
    use HasFactory;

    protected $fillable = [
        'incoming_id',
        'operator_id',
        'coating_type',
        'method',
        'start_date',
        'end_date',
        'quantity_used',
        'quantity_output',
        'status',
        'notes',
    ];

    public function incoming()
    {
        return $this->belongsTo(Incoming::class);
    }

    public function operator()
    {
        return $this->belongsTo(User::class, 'operator_id');
    }

    public function product()
    {
        return $this->hasOne(Product::class);
    }
}
