<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

protected $fillable = [
        'car_id',
        'user_id',
        'nama_lengkap',
        'alamat_lengkap', 
        'nomer_wa',
        'no_ktp',
        'jaminan',
        'pbb_asli',
        'status',
        'va_number'
    ];

public function car()
    {
        return $this->belongsTo(Car::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
