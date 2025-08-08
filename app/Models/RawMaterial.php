<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RawMaterial extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'unit',
        'description',
        'current_stock',
    ];

    public function incomings()
    {
        return $this->hasMany(Incoming::class);
    }
}
