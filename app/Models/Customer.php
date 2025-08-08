<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'industry_type',
        'address',
        'contact_person',
        'phone',
        'email',
    ];

    public function incomings()
    {
        return $this->hasMany(Incoming::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }
}
