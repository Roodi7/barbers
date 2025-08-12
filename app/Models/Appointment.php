<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = [
        'barber_id', 'customer_name', 'customer_phone', 'customer_email',
        'appointment_date', 'start_time', 'end_time', 'total_duration',
        'total_price', 'status', 'notes'
    ];
    
    protected $casts = [
        'appointment_date' => 'date',
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i'
    ];
    
    public function barber()
    {
        return $this->belongsTo(Barber::class);
    }
    
    public function services()
    {
        return $this->belongsToMany(Service::class, 'appointment_services');
    }
}
