<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'status',
        'payment_method',
        'payment_proof',
        'note',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}

