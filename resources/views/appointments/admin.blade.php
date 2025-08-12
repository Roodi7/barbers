<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-slate-800">المواعيد</h1>
                <p class="text-slate-600 mt-1">إدارة جميع مواعيد العملاء</p>
            </div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('appointments.booking') }}" class="bg-gradient-to-r from-green-500 to-green-600 text-white px-4 py-2 rounded-xl text-sm font-semibold hover:shadow-lg transition-all flex items-center">
                    <i class="fas fa-plus ml-2"></i>
                    إضافة موعد
                </a>
                <div class="bg-blue-100 text-blue-800 px-4 py-2 rounded-xl text-sm font-semibold">
                    {{ $appointments->total() }} إجمالي المواعيد
                </div>
            </div>
        </div>
    </x-slot>

    <!-- Search Filters -->
    <div class="bg-white/70 backdrop-blur-sm border border-slate-200 rounded-2xl p-6 mb-8">
        <h3 class="text-lg font-bold text-slate-800 mb-4 flex items-center">
            <i class="fas fa-search text-blue-500 mr-2"></i>
            Search & Filter Appointments
        </h3>
        <form method="GET" action="{{ route('appointments.index') }}" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">بحث عن عميل</label>
                <input type="text" name="customer_search" value="{{ request('customer_search') }}" placeholder="الاسم أو البريد أو الهاتف..." class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">الحلاق</label>
                <select name="barber_id" class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">جميع الحلاقين</option>
                    @foreach($barbers as $barber)
                        <option value="{{ $barber->id }}" {{ request('barber_id') == $barber->id ? 'selected' : '' }}>{{ $barber->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">تاريخ البداية</label>
                <input type="date" name="start_date" value="{{ request('start_date') }}" class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">تاريخ النهاية</label>
                <input type="date" name="end_date" value="{{ request('end_date') }}" class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">الحالة</label>
                <select name="status" class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">جميع الحالات</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>في الانتظار</option>
                    <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>مؤكد</option>
                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>مكتمل</option>
                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>ملغي</option>
                </select>
            </div>
            <div class="md:col-span-2 lg:col-span-5 flex justify-end space-x-3">
                <a href="{{ route('appointments.index') }}" class="bg-slate-500 text-white px-4 py-2 rounded-lg hover:bg-slate-600 transition-colors">إعادة تعيين</a>
                <button type="submit" class="bg-gradient-to-r from-blue-500 to-blue-600 text-white px-6 py-2 rounded-lg hover:shadow-lg hover:shadow-blue-500/25 transition-all">
                    <i class="fas fa-search ml-2"></i>بحث
                </button>
            </div>
        </form>
    </div>

    <!-- Appointments Table -->
    <div class="bg-white/70 backdrop-blur-sm border border-slate-200 rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-slate-50/50">
                    <tr>
                        <th class="px-6 py-4 text-right text-xs font-semibold text-slate-600 uppercase tracking-wider">العميل</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold text-slate-600 uppercase tracking-wider">الحلاق</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold text-slate-600 uppercase tracking-wider">التاريخ والوقت</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold text-slate-600 uppercase tracking-wider">الخدمات</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold text-slate-600 uppercase tracking-wider">المدة</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold text-slate-600 uppercase tracking-wider">الإجمالي</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold text-slate-600 uppercase tracking-wider">الحالة</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold text-slate-600 uppercase tracking-wider">الإجراءات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($appointments as $appointment)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-purple-500 rounded-full flex items-center justify-center text-white font-semibold text-sm mr-3">
                                    {{ substr($appointment->customer_name, 0, 1) }}
                                </div>
                                <div>
                                    <p class="font-semibold text-slate-800">{{ $appointment->customer_name }}</p>
                                    <p class="text-slate-600 text-sm">{{ $appointment->customer_phone }}</p>
                                    <p class="text-slate-500 text-xs">{{ $appointment->customer_email }}</p>
                                </div>
                            </div>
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
                            <p class="font-semibold text-slate-800">{{ $appointment->appointment_date->format('M d, Y') }}</p>
                            <p class="text-slate-600 text-sm">{{ $appointment->start_time }} - {{ $appointment->end_time }}</p>
                            <p class="text-slate-500 text-xs">{{ $appointment->appointment_date->diffForHumans() }}</p>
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
                            <div class="text-center">
                                <p class="font-semibold text-slate-800">{{ $appointment->total_duration }}</p>
                                <p class="text-slate-500 text-xs">minutes</p>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <p class="font-bold text-green-600 text-lg">${{ $appointment->total_price }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold
                                {{ $appointment->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                {{ $appointment->status === 'confirmed' ? 'bg-blue-100 text-blue-800' : '' }}
                                {{ $appointment->status === 'completed' ? 'bg-green-100 text-green-800' : '' }}
                                {{ $appointment->status === 'cancelled' ? 'bg-red-100 text-red-800' : '' }}">
                                {{ ucfirst($appointment->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex space-x-1">
                                @if($appointment->status === 'pending')
                                <button onclick="updateStatus({{ $appointment->id }}, 'confirmed')" class="bg-blue-500 text-white px-2 py-1 rounded text-xs hover:bg-blue-600 transition-colors">
                                    Confirm
                                </button>
                                @endif
                                @if($appointment->status === 'confirmed')
                                <button onclick="updateStatus({{ $appointment->id }}, 'completed')" class="bg-green-500 text-white px-2 py-1 rounded text-xs hover:bg-green-600 transition-colors">
                                    Complete
                                </button>
                                @endif
                                @if(in_array($appointment->status, ['pending', 'confirmed']))
                                <button onclick="updateStatus({{ $appointment->id }}, 'cancelled')" class="bg-red-500 text-white px-2 py-1 rounded text-xs hover:bg-red-600 transition-colors">
                                    Cancel
                                </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-6 py-12 text-center">
                            <div class="text-slate-400">
                                <i class="fas fa-calendar-times text-6xl mb-4"></i>
                                <h3 class="text-xl font-semibold mb-2">No Appointments Found</h3>
                                <p>Try adjusting your search filters</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($appointments->hasPages())
        <div class="px-6 py-4 border-t border-slate-200">
            {{ $appointments->links() }}
        </div>
        @endif
    </div>
    
    <script>
        function updateStatus(appointmentId, status) {
            if (!confirm(`Are you sure you want to ${status} this appointment?`)) {
                return;
            }
            
            fetch(`/appointments/${appointmentId}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ status: status })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert('Error updating appointment status');
                }
            })
            .catch(error => {
                alert('Error updating appointment status');
            });
        }
    </script>
</x-app-layout>