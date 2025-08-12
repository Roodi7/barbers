<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-slate-800">العملاء</h1>
                <p class="text-slate-600 mt-1">إدارة قاعدة بيانات العملاء والتاريخ</p>
            </div>
            <div class="flex items-center space-x-3 space-x-reverse">
                <a href="{{ route('customers.create') }}" class="bg-gradient-to-r from-blue-500 to-blue-600 text-white px-6 py-3 rounded-xl hover:shadow-lg hover:shadow-blue-500/25 transition-all transform hover:scale-105 flex items-center space-x-2 space-x-reverse">
                    <i class="fas fa-plus"></i>
                    <span>إضافة عميل</span>
                </a>
                <div class="bg-blue-100 text-blue-800 px-4 py-2 rounded-xl text-sm font-semibold">
                    {{ $customers->count() }} إجمالي العملاء
                </div>
            </div>
        </div>
    </x-slot>

    <div class="bg-white/70 backdrop-blur-sm border border-slate-200 rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-slate-50/50">
                    <tr>
                        <th class="px-6 py-4 text-right text-xs font-semibold text-slate-600 uppercase tracking-wider">العميل</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold text-slate-600 uppercase tracking-wider">التواصل</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold text-slate-600 uppercase tracking-wider">المواعيد</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold text-slate-600 uppercase tracking-wider">إجمالي الإنفاق</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold text-slate-600 uppercase tracking-wider">آخر زيارة</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold text-slate-600 uppercase tracking-wider">الإجراءات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($customers as $customer)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-purple-500 rounded-full flex items-center justify-center text-white font-bold text-lg mr-4">
                                    {{ substr($customer->customer_name, 0, 1) }}
                                </div>
                                <div>
                                    <p class="font-semibold text-slate-800">{{ $customer->customer_name }}</p>
                                    <p class="text-slate-600 text-sm">رقم العميل: #{{ substr(md5($customer->customer_email), 0, 8) }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="space-y-1">
                                <p class="text-slate-800 flex items-center">
                                    <i class="fas fa-envelope text-slate-400 ml-2 text-sm"></i>
                                    {{ $customer->customer_email }}
                                </p>
                                <p class="text-slate-600 flex items-center">
                                    <i class="fas fa-phone text-slate-400 ml-2 text-sm"></i>
                                    {{ $customer->customer_phone }}
                                </p>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-center">
                                <p class="text-2xl font-bold text-blue-600">{{ $customer->total_appointments }}</p>
                                <p class="text-xs text-slate-500">إجمالي الزيارات</p>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-center">
                                <p class="text-2xl font-bold text-green-600">${{ number_format($customer->total_spent, 2) }}</p>
                                <p class="text-xs text-slate-500">قيمة مدى الحياة</p>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-slate-800">{{ \Carbon\Carbon::parse($customer->last_visit)->format('M d, Y') }}</p>
                            <p class="text-slate-600 text-sm">{{ \Carbon\Carbon::parse($customer->last_visit)->diffForHumans() }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <a href="{{ route('customers.show', $customer->customer_email) }}" class="bg-blue-500 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-blue-600 transition-colors inline-flex items-center space-x-1">
                                <i class="fas fa-eye"></i>
                                <span>عرض التفاصيل</span>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center">
                            <div class="text-slate-400">
                                <i class="fas fa-users text-6xl mb-4"></i>
                                <h3 class="text-xl font-semibold mb-2">لا يوجد عملاء بعد</h3>
                                <p>سيظهر العملاء هنا بعد موعدهم الأول</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>