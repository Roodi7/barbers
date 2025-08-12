<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-slate-800">الخدمات</h1>
                <p class="text-slate-600 mt-1">إدارة خدمات صالون الحلاقة والأسعار</p>
            </div>
            <a href="{{ route('services.create') }}" class="bg-gradient-to-r from-green-500 to-green-600 text-white px-6 py-3 rounded-xl hover:shadow-lg hover:shadow-green-500/25 transition-all transform hover:scale-105 flex items-center space-x-2">
                <i class="fas fa-plus"></i>
                <span>إضافة خدمة</span>
            </a>
        </div>
    </x-slot>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-6 py-4 rounded-xl mb-6 flex items-center space-x-2">
            <i class="fas fa-check-circle"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($services as $service)
        <div class="group bg-white/70 backdrop-blur-sm border border-slate-200 rounded-2xl p-6 hover:shadow-xl hover:shadow-slate-200/50 transition-all duration-300">
            <div class="flex items-start justify-between mb-4">
                <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-purple-500 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                    <i class="fas fa-cut text-white"></i>
                </div>
                <span class="px-3 py-1 text-xs rounded-full font-semibold {{ $service->status ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                    {{ $service->status ? 'نشط' : 'غير نشط' }}
                </span>
            </div>
            
            <h3 class="text-xl font-bold text-slate-800 mb-2 group-hover:text-blue-600 transition-colors">{{ $service->name }}</h3>
            <p class="text-slate-600 mb-4 leading-relaxed">{{ $service->description ?: 'لا يوجد وصف متاح' }}</p>
            
            <div class="flex items-center justify-between mb-6">
                <div class="text-center">
                    <p class="text-2xl font-bold text-green-600">${{ $service->price }}</p>
                    <p class="text-xs text-slate-500">السعر</p>
                </div>
                <div class="text-center">
                    <p class="text-2xl font-bold text-blue-600">{{ $service->duration_minutes }}</p>
                    <p class="text-xs text-slate-500">دقيقة</p>
                </div>
            </div>
            
            <div class="flex space-x-2">
                <a href="{{ route('services.edit', $service) }}" class="flex-1 bg-amber-500 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-amber-600 transition-colors text-center">
                    <i class="fas fa-edit ml-1"></i> تعديل
                </a>
                <form action="{{ route('services.destroy', $service) }}" method="POST" class="flex-1">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full bg-red-500 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-red-600 transition-colors" onclick="return confirm('هل أنت متأكد؟')">
                        <i class="fas fa-trash ml-1"></i> حذف
                    </button>
                </form>
            </div>
        </div>
        @empty
        <div class="col-span-full text-center py-12">
            <div class="text-slate-400">
                <i class="fas fa-cut text-6xl mb-4"></i>
                <h3 class="text-xl font-semibold mb-2">لا توجد خدمات بعد</h3>
                <p class="mb-4">ابدأ بإضافة خدمتك الأولى</p>
                <a href="{{ route('services.create') }}" class="bg-gradient-to-r from-green-500 to-green-600 text-white px-6 py-3 rounded-xl hover:shadow-lg hover:shadow-green-500/25 transition-all transform hover:scale-105 inline-flex items-center space-x-2">
                    <i class="fas fa-plus"></i>
                    <span>إضافة أول خدمة</span>
                </a>
            </div>
        </div>
        @endforelse
    </div>
</x-app-layout>