<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barber;

class BarberController extends Controller
{
    public function index()
    {
        $barbers = Barber::orderBy('created_at', 'desc')->get();
        return view('barbers.index', compact('barbers'));
    }
    
    public function create()
    {
        return view('barbers.create');
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|unique:barbers',
            'specialties' => 'required|string',
            'working_hours' => 'required|array'
        ]);
        
        Barber::create($request->all());
        return redirect()->route('barbers.index')->with('success', 'Barber created successfully!');
    }
    
    public function edit(Barber $barber)
    {
        return view('barbers.edit', compact('barber'));
    }
    
    public function update(Request $request, Barber $barber)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|unique:barbers,email,' . $barber->id,
            'specialties' => 'required|string',
            'working_hours' => 'required|array'
        ]);
        
        $barber->update($request->all());
        return redirect()->route('barbers.index')->with('success', 'Barber updated successfully!');
    }
    
    public function destroy(Barber $barber)
    {
        $barber->delete();
        return redirect()->route('barbers.index')->with('success', 'Barber deleted successfully!');
    }
}
