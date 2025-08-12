<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-slate-800">تعديل الحلاق</h1>
                <p class="text-slate-600 mt-1">تحديث معلومات وجدول الحلاق</p>
            </div>
            <a href="{{ route('barbers.index') }}" class="bg-slate-600 text-white px-4 py-2 rounded-xl hover:bg-slate-700 transition-colors flex items-center space-x-2">
                <i class="fas fa-arrow-left"></i>
                <span>العودة للحلاقين</span>
            </a>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto">
        <div class="bg-white/70 backdrop-blur-sm border border-slate-200 rounded-2xl p-8">
            <form action="{{ route('barbers.update', $barber) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="grid md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">الاسم الكامل</label>
                        <input type="text" name="name" value="{{ old('name', $barber->name) }}" class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all" required>
                        @error('name')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">رقم الهاتف</label>
                        <input type="text" name="phone" value="{{ old('phone', $barber->phone) }}" class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all" required>
                        @error('phone')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">عنوان البريد الإلكتروني</label>
                    <input type="email" name="email" value="{{ old('email', $barber->email) }}" class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all" required>
                    @error('email')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">التخصصات</label>
                    <textarea name="specialties" rows="3" class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all" required>{{ old('specialties', $barber->specialties) }}</textarea>
                    @error('specialties')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="mb-8">
                    <label class="block text-sm font-semibold text-slate-700 mb-4">جدول العمل</label>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach(['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'] as $day)
                        @php
                            $daySchedule = $barber->working_hours[$day] ?? null;
                            $isWorking = $daySchedule !== null;
                        @endphp
                        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4">
                            <div class="flex items-center mb-3">
                                <input type="checkbox" id="{{ $day }}" name="working_days[]" value="{{ $day }}" 
                                       class="mr-3 w-4 h-4 text-amber-500 rounded focus:ring-amber-500" 
                                       {{ $isWorking ? 'checked' : '' }}>
                                <label for="{{ $day }}" class="font-semibold capitalize text-slate-700">{{ $day == 'monday' ? 'الاثنين' : ($day == 'tuesday' ? 'الثلاثاء' : ($day == 'wednesday' ? 'الأربعاء' : ($day == 'thursday' ? 'الخميس' : ($day == 'friday' ? 'الجمعة' : ($day == 'saturday' ? 'السبت' : 'الأحد'))))) }}</label>
                            </div>
                            <div class="grid grid-cols-2 gap-2">
                                <input type="time" name="working_hours[{{ $day }}][start]" 
                                       value="{{ $daySchedule['start'] ?? '' }}"
                                       class="border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-500" 
                                       {{ !$isWorking ? 'disabled' : '' }}>
                                <input type="time" name="working_hours[{{ $day }}][end]" 
                                       value="{{ $daySchedule['end'] ?? '' }}"
                                       class="border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-500" 
                                       {{ !$isWorking ? 'disabled' : '' }}>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="flex justify-end space-x-4">
                    <a href="{{ route('barbers.index') }}" class="bg-slate-500 text-white px-6 py-3 rounded-xl hover:bg-slate-600 transition-colors">إلغاء</a>
                    <button type="submit" class="bg-gradient-to-r from-amber-500 to-orange-500 text-white px-6 py-3 rounded-xl hover:shadow-lg hover:shadow-amber-500/25 transition-all transform hover:scale-105">
                        تحديث الحلاق
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.querySelectorAll('input[name="working_days[]"]').forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const day = this.value;
                const startInput = document.querySelector(`input[name="working_hours[${day}][start]"]`);
                const endInput = document.querySelector(`input[name="working_hours[${day}][end]"]`);
                
                if (this.checked) {
                    startInput.disabled = false;
                    endInput.disabled = false;
                    if (!startInput.value) startInput.value = '09:00';
                    if (!endInput.value) endInput.value = '17:00';
                } else {
                    startInput.disabled = true;
                    endInput.disabled = true;
                    startInput.value = '';
                    endInput.value = '';
                }
            });
        });
    </script>
</x-app-layout>