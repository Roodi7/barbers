<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barber;
use App\Models\Service;
use App\Models\Appointment;
use App\Models\Setting;
use Carbon\Carbon;

class AppointmentController extends Controller
{
    public function index()
    {
        $barbers = Barber::where('status', true)->get();
        $services = Service::where('status', true)->get();
        
        $settings = [
            'site_name' => Setting::get('site_name', 'Elite Cuts')
        ];
        
        return view('appointments.index', compact('barbers', 'services', 'settings'));
    }
    
    public function booking()
    {
        $bookingEnabled = Setting::get('booking_enabled', true);
        
        if (!$bookingEnabled) {
            return view('appointments.booking-disabled');
        }
        
        $barbers = Barber::where('status', true)->get();
        $services = Service::where('status', true)->get();
        
        $settings = [
            'site_name' => Setting::get('site_name', 'Elite Cuts')
        ];
        
        return view('appointments.booking', compact('barbers', 'services', 'settings'));
    }
    
    public function getAvailableSlots(Request $request)
    {
        $barber = Barber::find($request->barber_id);
        $date = Carbon::parse($request->date);
        $duration = (int) $request->duration;
        
        $workingHours = $barber->working_hours;
        $dayOfWeek = strtolower($date->format('l'));
        
        if (!isset($workingHours[$dayOfWeek])) {
            return response()->json([]);
        }
        
        $startTime = Carbon::parse($workingHours[$dayOfWeek]['start']);
        $endTime = Carbon::parse($workingHours[$dayOfWeek]['end']);
        
        $existingAppointments = Appointment::where('barber_id', $request->barber_id)
            ->where('appointment_date', $date->format('Y-m-d'))
            ->whereIn('status', ['confirmed', 'pending'])
            ->get();
        
        $slots = [];
        $current = $startTime->copy();
        
        while ($current->addMinutes($duration)->lte($endTime)) {

            $slotStart = $current->copy()->subMinutes($duration);
            $slotEnd = $current->copy();
            
            $isAvailable = true;
            $status = 'available';
            
            foreach ($existingAppointments as $appointment) {
                $appointmentStart = Carbon::parse($appointment->start_time);
                $appointmentEnd = Carbon::parse($appointment->end_time);
                
                if ($slotStart->lt($appointmentEnd) && $slotEnd->gt($appointmentStart)) {
                    $isAvailable = false;
                    $status = $appointment->status;
                    break;
                }
            }
            
            $slots[] = [
                'time' => $slotStart->format('H:i'),
                'available' => $isAvailable,
                'status' => $status
            ];
            
            $current->addMinutes(30);
        }
        
        return response()->json($slots);
    }
    
    public function store(Request $request)
    {
        $bookingEnabled = Setting::get('booking_enabled', true);
        
        if (!$bookingEnabled) {
            return response()->json(['error' => 'نظام الحجز معطل حالياً'], 403);
        }
        
        $request->validate([
            'barber_id' => 'required|exists:barbers,id',
            'services' => 'required|array',
            'customer_name' => 'required|string',
            'customer_phone' => 'required|string',
            'customer_email' => 'required|email',
            'appointment_date' => 'required|date',
            'start_time' => 'required'
        ]);
        
        $services = Service::whereIn('id', $request->services)->get();
        $totalDuration = $services->sum('duration_minutes');
        $totalPrice = $services->sum('price');
        
        $startTime = Carbon::parse($request->start_time);
        $endTime = $startTime->copy()->addMinutes($totalDuration);
        
        $appointment = Appointment::create([
            'barber_id' => $request->barber_id,
            'customer_name' => $request->customer_name,
            'customer_phone' => $request->customer_phone,
            'customer_email' => $request->customer_email,
            'appointment_date' => $request->appointment_date,
            'start_time' => $startTime->format('H:i'),
            'end_time' => $endTime->format('H:i'),
            'total_duration' => $totalDuration,
            'total_price' => $totalPrice,
            'status' => 'pending',
            'notes' => $request->notes
        ]);
        
        $appointment->services()->attach($request->services);
        
        return response()->json(['success' => true, 'appointment_id' => $appointment->id]);
    }
    
    public function adminIndex(Request $request)
    {
        $query = Appointment::with(['barber', 'services']);
        
        if ($request->barber_id) {
            $query->where('barber_id', $request->barber_id);
        }
        
        if ($request->customer_search) {
            $query->where(function($q) use ($request) {
                $q->where('customer_name', 'like', '%' . $request->customer_search . '%')
                  ->orWhere('customer_email', 'like', '%' . $request->customer_search . '%')
                  ->orWhere('customer_phone', 'like', '%' . $request->customer_search . '%');
            });
        }
        
        if ($request->start_date) {
            $query->where('appointment_date', '>=', $request->start_date);
        }
        
        if ($request->end_date) {
            $query->where('appointment_date', '<=', $request->end_date);
        }
        
        if ($request->status) {
            $query->where('status', $request->status);
        }
        
        $appointments = $query->orderBy('appointment_date', 'desc')
            ->orderBy('start_time', 'desc')
            ->paginate(20)
            ->withQueryString();
            
        $barbers = Barber::where('status', true)->get();
        
        return view('appointments.admin', compact('appointments', 'barbers'));
    }
    
    public function update(Request $request, Appointment $appointment)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,completed,cancelled'
        ]);
        
        $appointment->update([
            'status' => $request->status
        ]);
        
        return response()->json(['success' => true]);
    }
}
