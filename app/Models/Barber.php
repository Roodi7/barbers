<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barber extends Model
{
    protected $fillable = ['name', 'photo', 'phone', 'email', 'specialties', 'working_hours', 'status'];
    
    protected $casts = ['working_hours' => 'array'];
    
    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
}
