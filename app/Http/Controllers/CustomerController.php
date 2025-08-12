<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\User;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Appointment::selectRaw('customer_name, customer_email, customer_phone, COUNT(*) as total_appointments, SUM(total_price) as total_spent, MAX(appointment_date) as last_visit')
            ->groupBy('customer_email', 'customer_name', 'customer_phone')
            ->orderBy('total_appointments', 'desc')
            ->get();
            
        return view('customers.index', compact('customers'));
    }
    
    public function show($email)
    {
        $appointments = Appointment::where('customer_email', $email)
            ->with(['barber', 'services'])
            ->orderBy('appointment_date', 'desc')
            ->get();
            
        $customer = $appointments->first();
        
        return view('customers.show', compact('appointments', 'customer'));
    }
    
    public function create()
    {
        return view('customers.create');
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:20',
            'password' => 'required|string|min:8|confirmed',
        ]);
        
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => bcrypt($request->password),
        ]);
        
        return redirect()->route('customers.index')->with('success', 'تم إضافة العميل بنجاح');
    }
}
