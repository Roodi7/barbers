<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-slate-800">التقارير والتحليلات</h1>
                <p class="text-slate-600 mt-1">رؤى حول أداء صالون الحلاقة</p>
            </div>
            <div class="flex items-center space-x-3">
                <div class="bg-green-100 text-green-800 px-4 py-2 rounded-xl text-sm font-semibold flex items-center space-x-2">
                    <i class="fas fa-chart-line"></i>
                    <span>بيانات مباشرة</span>
                </div>
            </div>
        </div>
    </x-slot>

    <!-- Search Filters -->
    <div class="bg-white/70 backdrop-blur-sm border border-slate-200 rounded-2xl p-6 mb-8">
        <h3 class="text-lg font-bold text-slate-800 mb-4 flex items-center">
            <i class="fas fa-filter text-blue-500 ml-2"></i>
            تصفية التقارير
        </h3>
        <form method="GET" action="{{ route('reports') }}" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">تاريخ البداية</label>
                <input type="date" name="start_date" value="{{ $startDate->format('Y-m-d') }}" class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">تاريخ النهاية</label>
                <input type="date" name="end_date" value="{{ $endDate->format('Y-m-d') }}" class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">الحلاق</label>
                <select name="barber_id" class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">جميع الحلاقين</option>
                    @foreach($barbers as $barber)
                        <option value="{{ $barber->id }}" {{ $barberId == $barber->id ? 'selected' : '' }}>{{ $barber->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">بريد العميل</label>
                <input type="text" name="customer_email" value="{{ $customerEmail }}" placeholder="بحث بالبريد الإلكتروني..." class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="md:col-span-2 lg:col-span-4 flex justify-end space-x-3">
                <a href="{{ route('reports') }}" class="bg-slate-500 text-white px-4 py-2 rounded-lg hover:bg-slate-600 transition-colors">إعادة تعيين</a>
                <button type="submit" class="bg-gradient-to-r from-blue-500 to-blue-600 text-white px-6 py-2 rounded-lg hover:shadow-lg hover:shadow-blue-500/25 transition-all">
                    <i class="fas fa-search ml-2"></i>تطبيق الفلاتر
                </button>
            </div>
        </form>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white/70 backdrop-blur-sm border border-slate-200 rounded-2xl p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-slate-600 text-sm font-medium">الفترة: {{ $startDate->format('M d') }} - {{ $endDate->format('M d, Y') }}</p>
                    <p class="text-3xl font-bold text-slate-800 mt-1">{{ $dailyStats->sum('count') }}</p>
                    <p class="text-blue-600 text-sm mt-1">إجمالي المواعيد</p>
                </div>
                <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl flex items-center justify-center">
                    <i class="fas fa-calendar-check text-white"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white/70 backdrop-blur-sm border border-slate-200 rounded-2xl p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-slate-600 text-sm font-medium">الإيرادات (الفترة)</p>
                    <p class="text-3xl font-bold text-slate-800 mt-1">${{ number_format($dailyStats->sum('revenue'), 0) }}</p>
                    <p class="text-green-600 text-sm mt-1">إجمالي المكاسب</p>
                </div>
                <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-green-600 rounded-xl flex items-center justify-center">
                    <i class="fas fa-dollar-sign text-white"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white/70 backdrop-blur-sm border border-slate-200 rounded-2xl p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-slate-600 text-sm font-medium">متوسط يومي</p>
                    <p class="text-3xl font-bold text-slate-800 mt-1">{{ $dailyStats->count() > 0 ? number_format($dailyStats->sum('count') / $dailyStats->count(), 1) : 0 }}</p>
                    <p class="text-purple-600 text-sm mt-1">موعد</p>
                </div>
                <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-purple-600 rounded-xl flex items-center justify-center">
                    <i class="fas fa-chart-bar text-white"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Barber Performance -->
        <div class="bg-white/70 backdrop-blur-sm border border-slate-200 rounded-2xl p-6">
            <h3 class="text-xl font-bold text-slate-800 mb-6 flex items-center">
                <i class="fas fa-users text-blue-500 ml-2"></i>
                أداء الحلاقين
            </h3>
            <div class="space-y-4">
                @foreach($barberStats as $stat)
                <div class="flex items-center justify-between p-4 bg-slate-50 rounded-xl">
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-purple-500 rounded-full flex items-center justify-center text-white font-semibold mr-3">
                            {{ substr($stat->barber->name, 0, 1) }}
                        </div>
                        <div>
                            <p class="font-semibold text-slate-800">{{ $stat->barber->name }}</p>
                            <p class="text-slate-600 text-sm">{{ $stat->appointments }} موعد</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-green-600">${{ number_format($stat->revenue, 0) }}</p>
                        <p class="text-slate-500 text-sm">إيرادات</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Popular Services -->
        <div class="bg-white/70 backdrop-blur-sm border border-slate-200 rounded-2xl p-6">
            <h3 class="text-xl font-bold text-slate-800 mb-6 flex items-center">
                <i class="fas fa-cut text-green-500 ml-2"></i>
                الخدمات الشائعة
            </h3>
            <div class="space-y-4">
                @foreach($serviceStats->take(5) as $service)
                <div class="flex items-center justify-between p-4 bg-slate-50 rounded-xl">
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-gradient-to-r from-green-500 to-blue-500 rounded-full flex items-center justify-center mr-3">
                            <i class="fas fa-cut text-white text-sm"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-slate-800">{{ $service->name }}</p>
                            <p class="text-slate-600 text-sm">{{ $service->count }} حجز</p>
                        </div>
                    </div>
                    <div class="w-16 bg-slate-200 rounded-full h-2">
                        <div class="bg-gradient-to-r from-green-500 to-blue-500 h-2 rounded-full" style="width: {{ ($service->count / $serviceStats->max('count')) * 100 }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Daily Activity Chart -->
    <div class="mt-8 bg-white/70 backdrop-blur-sm border border-slate-200 rounded-2xl p-6">
        <h3 class="text-xl font-bold text-slate-800 mb-6 flex items-center">
            <i class="fas fa-chart-line text-purple-500 ml-2"></i>
            النشاط اليومي (آخر 30 يوم)
        </h3>
        <div class="h-64 flex items-end justify-between space-x-1">
            @foreach($dailyStats->take(30) as $day)
            <div class="flex-1 flex flex-col items-center">
                <div class="w-full bg-gradient-to-t from-blue-500 to-purple-500 rounded-t-lg hover:from-blue-600 hover:to-purple-600 transition-colors" 
                     style="height: {{ $dailyStats->max('count') > 0 ? ($day->count / $dailyStats->max('count')) * 200 : 0 }}px"
                     title="{{ $day->count }} appointments on {{ \Carbon\Carbon::parse($day->date)->format('M d') }}">
                </div>
                <p class="text-xs text-slate-500 mt-2 transform -rotate-45">{{ \Carbon\Carbon::parse($day->date)->format('M d') }}</p>
            </div>
            @endforeach
        </div>
    </div>
</x-app-layout>