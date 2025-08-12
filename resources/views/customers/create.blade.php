<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-slate-800">إضافة عميل جديد</h1>
                <p class="text-slate-600 mt-1">إنشاء حساب عميل جديد في النظام</p>
            </div>
            <a href="{{ route('customers.index') }}" class="bg-slate-600 text-white px-4 py-2 rounded-xl hover:bg-slate-700 transition-colors flex items-center space-x-2">
                <i class="fas fa-arrow-left"></i>
                <span>العودة للعملاء</span>
            </a>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto">
        <div class="bg-white/70 backdrop-blur-sm border border-slate-200 rounded-2xl p-8">
            <form action="{{ route('customers.store') }}" method="POST">
                @csrf
                
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">الاسم الكامل</label>
                    <input type="text" name="name" value="{{ old('name') }}" class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" required>
                    @error('name')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="grid md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">البريد الإلكتروني</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" required>
                        @error('email')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">رقم الهاتف</label>
                        <input type="tel" name="phone" value="{{ old('phone') }}" class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" required>
                        @error('phone')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="grid md:grid-cols-2 gap-6 mb-8">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">كلمة المرور</label>
                        <input type="password" name="password" class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" required>
                        @error('password')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">تأكيد كلمة المرور</label>
                        <input type="password" name="password_confirmation" class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" required>
                    </div>
                </div>

                <div class="flex justify-end space-x-4">
                    <a href="{{ route('customers.index') }}" class="bg-slate-500 text-white px-6 py-3 rounded-xl hover:bg-slate-600 transition-colors">إلغاء</a>
                    <button type="submit" class="bg-gradient-to-r from-blue-500 to-blue-600 text-white px-6 py-3 rounded-xl hover:shadow-lg hover:shadow-blue-500/25 transition-all transform hover:scale-105">
                        إنشاء عميل
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>