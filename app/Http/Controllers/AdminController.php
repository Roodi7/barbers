<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\Barber;
use App\Models\Service;

class AdminController extends Controller
{
    public function dashboard()
    {
        $appointments = Appointment::with(['barber', 'services'])
            ->orderBy('appointment_date', 'desc')
            ->orderBy('start_time', 'desc')
            ->get();
            
        return view('admin.dashboard', compact('appointments'));
    }
    
    public function appointments()
    {
        $appointments = Appointment::with(['barber', 'services'])
            ->whereDate('appointment_date', '>=', today())
            ->orderBy('appointment_date')
            ->orderBy('start_time')
            ->get();
            
        return response()->json($appointments);
    }
}
