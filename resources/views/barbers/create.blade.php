<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">إضافة حلاق جديد</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form action="{{ route('barbers.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">الاسم</label>
                            <input type="text" name="name" value="{{ old('name') }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                            @error('name')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">الهاتف</label>
                            <input type="text" name="phone" value="{{ old('phone') }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                            @error('phone')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">البريد الإلكتروني</label>
                            <input type="email" name="email" value="{{ old('email') }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                            @error('email')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">التخصصات</label>
                            <textarea name="specialties" rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>{{ old('specialties') }}</textarea>
                            @error('specialties')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">ساعات العمل</label>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                @foreach(['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'] as $day)
                                <div class="border rounded-lg p-3">
                                    <div class="flex items-center mb-2">
                                        <input type="checkbox" id="{{ $day }}" name="working_days[]" value="{{ $day }}" class="mr-2">
                                        <label for="{{ $day }}" class="font-medium capitalize">{{ $day == 'monday' ? 'الاثنين' : ($day == 'tuesday' ? 'الثلاثاء' : ($day == 'wednesday' ? 'الأربعاء' : ($day == 'thursday' ? 'الخميس' : ($day == 'friday' ? 'الجمعة' : ($day == 'saturday' ? 'السبت' : 'الأحد'))))) }}</label>
                                    </div>
                                    <div class="grid grid-cols-2 gap-2">
                                        <input type="time" name="working_hours[{{ $day }}][start]" class="border border-gray-300 rounded px-2 py-1 text-sm" disabled>
                                        <input type="time" name="working_hours[{{ $day }}][end]" class="border border-gray-300 rounded px-2 py-1 text-sm" disabled>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="flex justify-end space-x-4">
                            <a href="{{ route('barbers.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">إلغاء</a>
                            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">إنشاء حلاق</button>
                        </div>
                    </form>
                </div>
            </div>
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
                    startInput.value = '09:00';
                    endInput.value = '17:00';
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