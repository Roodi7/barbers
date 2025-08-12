<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-slate-800">إضافة خدمة جديدة</h1>
                <p class="text-slate-600 mt-1">إنشاء خدمة جديدة لصالون الحلاقة</p>
            </div>
            <a href="{{ route('services.index') }}" class="bg-slate-600 text-white px-4 py-2 rounded-xl hover:bg-slate-700 transition-colors flex items-center space-x-2">
                <i class="fas fa-arrow-left"></i>
                <span>العودة للخدمات</span>
            </a>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto">
        <div class="bg-white/70 backdrop-blur-sm border border-slate-200 rounded-2xl p-8">
            <form action="{{ route('services.store') }}" method="POST">
                @csrf
                
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">اسم الخدمة</label>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="مثال: قصة شعر كلاسيكية" class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all" required>
                    @error('name')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="grid md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">المدة (دقائق)</label>
                        <input type="number" name="duration_minutes" value="{{ old('duration_minutes') }}" min="1" placeholder="30" class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all" required>
                        @error('duration_minutes')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">السعر ($)</label>
                        <input type="number" name="price" value="{{ old('price') }}" min="0" step="0.01" placeholder="25.00" class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all" required>
                        @error('price')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="mb-8">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">الوصف</label>
                    <textarea name="description" rows="4" placeholder="اوصف ما تتضمنه هذه الخدمة..." class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all">{{ old('description') }}</textarea>
                    @error('description')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="flex justify-end space-x-4">
                    <a href="{{ route('services.index') }}" class="bg-slate-500 text-white px-6 py-3 rounded-xl hover:bg-slate-600 transition-colors">إلغاء</a>
                    <button type="submit" class="bg-gradient-to-r from-green-500 to-green-600 text-white px-6 py-3 rounded-xl hover:shadow-lg hover:shadow-green-500/25 transition-all transform hover:scale-105">
                        إنشاء خدمة
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>