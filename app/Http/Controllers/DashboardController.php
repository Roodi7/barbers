<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\Barber;
use App\Models\Service;
use App\Models\Setting;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalAppointments = Appointment::count();
        $todayAppointments = Appointment::whereDate('appointment_date', today())->count();
        $totalBarbers = Barber::count();
        $totalServices = Service::count();
        $totalRevenue = Appointment::sum('total_price');
        $bookingEnabled = Setting::get('booking_enabled', true);
        
        $recentAppointments = Appointment::with(['barber', 'services'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
            
        $monthlyRevenue = Appointment::selectRaw('MONTH(appointment_date) as month, SUM(total_price) as revenue')
            ->whereYear('appointment_date', date('Y'))
            ->groupBy('month')
            ->pluck('revenue', 'month')
            ->toArray();
            
        return view('dashboard', compact(
            'totalAppointments', 'todayAppointments', 'totalBarbers', 
            'totalServices', 'totalRevenue', 'recentAppointments', 'monthlyRevenue', 'bookingEnabled'
        ));
    }
    
    public function reports(Request $request)
    {
        $startDate = $request->start_date ? Carbon::parse($request->start_date) : Carbon::now()->subDays(30);
        $endDate = $request->end_date ? Carbon::parse($request->end_date) : Carbon::now();
        $barberId = $request->barber_id;
        $customerEmail = $request->customer_email;
        
        $query = Appointment::whereBetween('appointment_date', [$startDate, $endDate]);
        
        if ($barberId) {
            $query->where('barber_id', $barberId);
        }
        
        if ($customerEmail) {
            $query->where('customer_email', 'like', '%' . $customerEmail . '%');
        }
        
        $dailyStats = (clone $query)->selectRaw('DATE(appointment_date) as date, COUNT(*) as count, SUM(total_price) as revenue')
            ->groupBy('date')
            ->orderBy('date')
            ->get();
            
        $barberStats = (clone $query)->selectRaw('barber_id, COUNT(*) as appointments, SUM(total_price) as revenue')
            ->with('barber')
            ->groupBy('barber_id')
            ->get();
            
        $serviceStats = (clone $query)->join('appointment_services', 'appointments.id', '=', 'appointment_services.appointment_id')
            ->join('services', 'appointment_services.service_id', '=', 'services.id')
            ->selectRaw('services.name, COUNT(*) as count')
            ->groupBy('services.id', 'services.name')
            ->orderBy('count', 'desc')
            ->get();
            
        $barbers = Barber::where('status', true)->get();
        
        return view('reports', compact('dailyStats', 'barberStats', 'serviceStats', 'barbers', 'startDate', 'endDate', 'barberId', 'customerEmail'));
    }
}
