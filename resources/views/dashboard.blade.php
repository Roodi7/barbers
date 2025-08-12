<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-slate-800">لوحة التحكم</h1>
                <p class="text-slate-600 mt-1">مرحباً بعودتك! هذا ما يحدث اليوم.</p>
            </div>
            <div class="flex items-center space-x-3">
                <div class="bg-{{ $bookingEnabled ? 'green' : 'red' }}-100 text-{{ $bookingEnabled ? 'green' : 'red' }}-800 px-3 py-1 rounded-full text-sm font-medium flex items-center space-x-1">
                    <div class="w-2 h-2 bg-{{ $bookingEnabled ? 'green' : 'red' }}-400 rounded-full animate-pulse"></div>
                    <span>
                        
                        {{ $bookingEnabled ? 'نظام الحجز يعمل' : 'نظام الحجز معطل' }}
                        </span>
                </div>
            </div>
        </div>
    </x-slot>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="group bg-white/70 backdrop-blur-sm border border-slate-200 rounded-2xl p-6 hover:shadow-xl hover:shadow-blue-500/10 transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-slate-600 text-sm font-medium">إجمالي المواعيد</p>
                    <p class="text-3xl font-bold text-slate-800 mt-1">{{ $totalAppointments }}</p>
                    <p class="text-blue-600 text-sm mt-1 flex items-center">
                        كافة الحجوزات
                    </p>
                </div>
                <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                    <i class="fas fa-calendar-check text-white"></i>
                </div>
            </div>
        </div>
        
        <div class="group bg-white/70 backdrop-blur-sm border border-slate-200 rounded-2xl p-6 hover:shadow-xl hover:shadow-green-500/10 transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-slate-600 text-sm font-medium">مواعيد اليوم</p>
                    <p class="text-3xl font-bold text-slate-800 mt-1">{{ $todayAppointments }}</p>
                    <p class="text-green-600 text-sm mt-1 flex items-center">
                        <i class="fas fa-clock text-xs ml-1"></i>
                        {{ $todayAppointments > 0 ? 'نشط' : 'لا توجد حجوزات' }}
                    </p>
                </div>
                <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-green-600 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                    <i class="fas fa-calendar-day text-white"></i>
                </div>
            </div>
        </div>
        
        <div class="group bg-white/70 backdrop-blur-sm border border-slate-200 rounded-2xl p-6 hover:shadow-xl hover:shadow-purple-500/10 transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-slate-600 text-sm font-medium">الحلاقين النشطين</p>
                    <p class="text-3xl font-bold text-slate-800 mt-1">{{ $totalBarbers }}</p>
                    <p class="text-purple-600 text-sm mt-1 flex items-center">
                        <i class="fas fa-user-check text-xs ml-1"></i>
                        جميعهم متاحين
                    </p>
                </div>
                <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-purple-600 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                    <i class="fas fa-users text-white"></i>
                </div>
            </div>
        </div>
        
        <div class="group bg-white/70 backdrop-blur-sm border border-slate-200 rounded-2xl p-6 hover:shadow-xl hover:shadow-amber-500/10 transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-slate-600 text-sm font-medium">إجمالي الإيرادات</p>
                    <p class="text-3xl font-bold text-slate-800 mt-1">{{ number_format($totalRevenue, 0) }}</p>
                    <p class="text-amber-600 text-sm mt-1 flex items-center">
                        <i class="fas fa-arrow-up text-xs ml-1"></i>
                        الايرادات الكلية
                    </p>
                </div>
                <div class="w-12 h-12 bg-gradient-to-r from-amber-500 to-amber-600 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                    <i class="fas fa-dollar-sign text-white"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white/70 backdrop-blur-sm border border-slate-200 rounded-2xl p-6 mb-8">
        <h3 class="text-xl font-bold text-slate-800 mb-6 flex items-center">
            <i class="fas fa-bolt text-amber-500 ml-2"></i>
            إجراءات سريعة
        </h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <a href="{{ route('barbers.create') }}" class="group bg-gradient-to-r from-blue-500 to-blue-600 text-white p-4 rounded-xl hover:shadow-lg hover:shadow-blue-500/25 transition-all transform hover:scale-105 text-center">
                <i class="fas fa-user-plus text-2xl mb-2 group-hover:scale-110 transition-transform"></i>
                <p class="font-semibold">إضافة حلاق</p>
            </a>
            <a href="{{ route('services.create') }}" class="group bg-gradient-to-r from-green-500 to-green-600 text-white p-4 rounded-xl hover:shadow-lg hover:shadow-green-500/25 transition-all transform hover:scale-105 text-center">
                <i class="fas fa-plus-circle text-2xl mb-2 group-hover:scale-110 transition-transform"></i>
                <p class="font-semibold">إضافة خدمة</p>
            </a>
            <a href="{{ route('appointments.index') }}" class="group bg-gradient-to-r from-purple-500 to-purple-600 text-white p-4 rounded-xl hover:shadow-lg hover:shadow-purple-500/25 transition-all transform hover:scale-105 text-center">
                <i class="fas fa-calendar-alt text-2xl mb-2 group-hover:scale-110 transition-transform"></i>
                <p class="font-semibold">المواعيد</p>
            </a>
            <a href="{{ route('reports') }}" class="group bg-gradient-to-r from-amber-500 to-amber-600 text-white p-4 rounded-xl hover:shadow-lg hover:shadow-amber-500/25 transition-all transform hover:scale-105 text-center">
                <i class="fas fa-chart-line text-2xl mb-2 group-hover:scale-110 transition-transform"></i>
                <p class="font-semibold">التقارير</p>
            </a>
        </div>
    </div>

    <!-- Recent Appointments -->
    <div class="bg-white/70 backdrop-blur-sm border border-slate-200 rounded-2xl overflow-hidden">
        <div class="p-6 border-b border-slate-200">
            <h3 class="text-xl font-bold text-slate-800 flex items-center">
                <i class="fas fa-history text-slate-600 ml-2"></i>
                المواعيد الأخيرة
            </h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-slate-50/50">
                    <tr>
                        <th class="px-6 py-4 text-right text-xs font-semibold text-slate-600 uppercase tracking-wider">العميل</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold text-slate-600 uppercase tracking-wider">الحلاق</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold text-slate-600 uppercase tracking-wider">التاريخ</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold text-slate-600 uppercase tracking-wider">الخدمات</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold text-slate-600 uppercase tracking-wider">الإجمالي</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold text-slate-600 uppercase tracking-wider">الحالة</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($recentAppointments as $appointment)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-purple-500 rounded-full flex items-center justify-center text-white font-semibold text-sm ml-3">
                                    {{ substr($appointment->customer_name, 0, 1) }}
                                </div>
                                <div>
                                    <p class="font-semibold text-slate-800">{{ $appointment->customer_name }}</p>
                                    <p class="text-slate-600 text-sm">{{ $appointment->customer_phone }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <p class="font-medium text-slate-800">{{ $appointment->barber->name }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-slate-800">{{ $appointment->appointment_date->format('M d, Y') }}</p>
                            <p class="text-slate-600 text-sm">{{ $appointment->start_time }} - {{ $appointment->end_time }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex flex-wrap gap-1">
                                @foreach($appointment->services as $service)
                                <span class="bg-slate-100 text-slate-700 px-2 py-1 rounded-full text-xs font-medium">
                                    {{ $service->name }}
                                </span>
                                @endforeach
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <p class="font-bold text-green-600">${{ $appointment->total_price }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold
                                {{ $appointment->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                {{ $appointment->status === 'confirmed' ? 'bg-blue-100 text-blue-800' : '' }}
                                {{ $appointment->status === 'completed' ? 'bg-green-100 text-green-800' : '' }}
                                {{ $appointment->status === 'cancelled' ? 'bg-red-100 text-red-800' : '' }}">
                                {{ $appointment->status === 'pending' ? 'في الانتظار' : ($appointment->status === 'confirmed' ? 'مؤكد' : ($appointment->status === 'completed' ? 'مكتمل' : 'ملغي')) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center">
                            <div class="text-slate-400">
                                <i class="fas fa-calendar-times text-4xl mb-4"></i>
                                <p class="text-lg font-medium">لا توجد مواعيد بعد</p>
                                <p class="text-sm">ستظهر المواعيد هنا عندما يبدأ العملاء في الحجز</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>