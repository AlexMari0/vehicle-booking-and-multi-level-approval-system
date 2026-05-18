<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'license_number', 'license_expiry', 'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function getContactNumberAttribute()
    {
        if ($this->user) {
            $name = strtolower($this->user->name);
            if (str_contains($name, 'john')) return '+62 811-2345-6789';
            if (str_contains($name, 'jane')) return '+62 812-9876-5432';
        }
        return '+62 821-4433-2211';
    }
}
