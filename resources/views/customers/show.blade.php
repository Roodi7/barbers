<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-slate-800">Customer Details</h1>
                <p class="text-slate-600 mt-1">View customer information and appointment history</p>
            </div>
            <a href="{{ route('customers.index') }}" class="bg-slate-600 text-white px-4 py-2 rounded-xl hover:bg-slate-700 transition-colors flex items-center space-x-2">
                <i class="fas fa-arrow-left"></i>
                <span>Back to Customers</span>
            </a>
        </div>
    </x-slot>

    @if($customer)
    <!-- Customer Info -->
    <div class="bg-white/70 backdrop-blur-sm border border-slate-200 rounded-2xl p-8 mb-8">
        <div class="flex items-center mb-6">
            <div class="w-20 h-20 bg-gradient-to-r from-blue-500 to-purple-500 rounded-full flex items-center justify-center text-white font-bold text-2xl mr-6">
                {{ substr($customer->customer_name, 0, 1) }}
            </div>
            <div>
                <h2 class="text-2xl font-bold text-slate-800">{{ $customer->customer_name }}</h2>
                <p class="text-slate-600">Customer since {{ $appointments->last()->created_at->format('M Y') }}</p>
            </div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="text-center p-4 bg-slate-50 rounded-xl">
                <i class="fas fa-envelope text-blue-500 text-2xl mb-2"></i>
                <p class="text-slate-600 text-sm">Email</p>
                <p class="font-semibold text-slate-800">{{ $customer->customer_email }}</p>
            </div>
            <div class="text-center p-4 bg-slate-50 rounded-xl">
                <i class="fas fa-phone text-green-500 text-2xl mb-2"></i>
                <p class="text-slate-600 text-sm">Phone</p>
                <p class="font-semibold text-slate-800">{{ $customer->customer_phone }}</p>
            </div>
            <div class="text-center p-4 bg-slate-50 rounded-xl">
                <i class="fas fa-calendar-check text-purple-500 text-2xl mb-2"></i>
                <p class="text-slate-600 text-sm">Total Visits</p>
                <p class="font-semibold text-slate-800 text-2xl">{{ $appointments->count() }}</p>
            </div>
        </div>
    </div>

    <!-- Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white/70 backdrop-blur-sm border border-slate-200 rounded-2xl p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-slate-600 text-sm font-medium">Total Spent</p>
                    <p class="text-3xl font-bold text-green-600 mt-1">${{ number_format($appointments->sum('total_price'), 2) }}</p>
                </div>
                <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-green-600 rounded-xl flex items-center justify-center">
                    <i class="fas fa-dollar-sign text-white"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white/70 backdrop-blur-sm border border-slate-200 rounded-2xl p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-slate-600 text-sm font-medium">Average per Visit</p>
                    <p class="text-3xl font-bold text-blue-600 mt-1">${{ number_format($appointments->avg('total_price'), 2) }}</p>
                </div>
                <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl flex items-center justify-center">
                    <i class="fas fa-chart-line text-white"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white/70 backdrop-blur-sm border border-slate-200 rounded-2xl p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-slate-600 text-sm font-medium">Last Visit</p>
                    <p class="text-3xl font-bold text-purple-600 mt-1">{{ $appointments->first()->appointment_date->diffInDays() }}</p>
                    <p class="text-slate-500 text-sm">days ago</p>
                </div>
                <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-purple-600 rounded-xl flex items-center justify-center">
                    <i class="fas fa-clock text-white"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Appointment History -->
    <div class="bg-white/70 backdrop-blur-sm border border-slate-200 rounded-2xl overflow-hidden">
        <div class="p-6 border-b border-slate-200">
            <h3 class="text-xl font-bold text-slate-800 flex items-center">
                <i class="fas fa-history text-blue-500 mr-2"></i>
                Appointment History
            </h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-slate-50/50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Barber</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Services</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Duration</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Total</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @foreach($appointments as $appointment)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-6 py-4">
                            <p class="font-semibold text-slate-800">{{ $appointment->appointment_date->format('M d, Y') }}</p>
                            <p class="text-slate-600 text-sm">{{ $appointment->start_time }} - {{ $appointment->end_time }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-gradient-to-r from-green-500 to-blue-500 rounded-full flex items-center justify-center text-white font-semibold text-xs mr-2">
                                    {{ substr($appointment->barber->name, 0, 1) }}
                                </div>
                                <p class="font-medium text-slate-800">{{ $appointment->barber->name }}</p>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex flex-wrap gap-1">
                                @foreach($appointment->services as $service)
                                <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs font-medium">
                                    {{ $service->name }}
                                </span>
                                @endforeach
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <p class="font-semibold text-slate-800">{{ $appointment->total_duration }} min</p>
                        </td>
                        <td class="px-6 py-4">
                            <p class="font-bold text-green-600">${{ $appointment->total_price }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold
                                {{ $appointment->status === 'confirmed' ? 'bg-blue-100 text-blue-800' : '' }}
                                {{ $appointment->status === 'completed' ? 'bg-green-100 text-green-800' : '' }}
                                {{ $appointment->status === 'cancelled' ? 'bg-red-100 text-red-800' : '' }}">
                                {{ ucfirst($appointment->status) }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
</x-app-layout>