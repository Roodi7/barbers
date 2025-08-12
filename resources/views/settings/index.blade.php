<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-slate-800">إعدادات الموقع</h1>
                <p class="text-slate-600 mt-1">تخصيص مظهر ومعلومات موقع صالون الحلاقة</p>
            </div>
            <div class="flex items-center space-x-3">
                <div class="bg-blue-100 text-blue-800 px-4 py-2 rounded-xl text-sm font-semibold flex items-center space-x-2">
                    <i class="fas fa-palette"></i>
                    <span>تخصيص</span>
                </div>
            </div>
        </div>
    </x-slot>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-6 py-4 rounded-xl mb-6 flex items-center space-x-2">
            <i class="fas fa-check-circle"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <form method="POST" action="{{ route('settings.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Site Information -->
            <div class="bg-white/70 backdrop-blur-sm border border-slate-200 rounded-2xl p-6">
                <h3 class="text-xl font-bold text-slate-800 mb-6 flex items-center">
                    <i class="fas fa-info-circle text-blue-500 ml-2"></i>
                    معلومات الموقع
                </h3>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">اسم الموقع</label>
                        <input type="text" name="site_name" value="{{ $settings['site_name'] }}" class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">وصف الموقع</label>
                        <input type="text" name="site_description" value="{{ $settings['site_description'] }}" class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">نص عنا</label>
                        <textarea name="about_text" rows="3" class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">{{ $settings['about_text'] }}</textarea>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">ساعات العمل</label>
                        <input type="text" name="working_hours" value="{{ $settings['working_hours'] }}" class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
            </div>

            <!-- Contact Information -->
            <div class="bg-white/70 backdrop-blur-sm border border-slate-200 rounded-2xl p-6">
                <h3 class="text-xl font-bold text-slate-800 mb-6 flex items-center">
                    <i class="fas fa-address-book text-green-500 ml-2"></i>
                    معلومات التواصل
                </h3>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">رقم الهاتف</label>
                        <input type="text" name="phone" value="{{ $settings['phone'] }}" class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">عنوان البريد الإلكتروني</label>
                        <input type="email" name="email" value="{{ $settings['email'] }}" class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">العنوان</label>
                        <textarea name="address" rows="2" class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-500">{{ $settings['address'] }}</textarea>
                    </div>
                </div>
            </div>


            <!-- System Settings -->
            <div class="bg-white/70 backdrop-blur-sm border border-slate-200 rounded-2xl p-6">
                <h3 class="text-xl font-bold text-slate-800 mb-6 flex items-center">
                    <i class="fas fa-cogs text-purple-500 ml-2"></i>
                    إعدادات النظام
                </h3>
                
                <div class="space-y-4">
                    <div class="flex items-center justify-between p-4 bg-slate-50 rounded-xl">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700">نظام الحجز</label>
                            <p class="text-xs text-slate-500">تفعيل أو إلغاء تفعيل نظام حجز المواعيد</p>
                        </div>
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" name="booking_enabled" value="1" {{ $settings['booking_enabled'] ? 'checked' : '' }} class="w-5 h-5 text-purple-600 bg-gray-100 border-gray-300 rounded focus:ring-purple-500 focus:ring-2">
                            <span class="mr-2 text-sm font-medium text-slate-700">تفعيل نظام الحجز</span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Social Media -->
            <div class="bg-white/70 backdrop-blur-sm border border-slate-200 rounded-2xl p-6">
                <h3 class="text-xl font-bold text-slate-800 mb-6 flex items-center">
                    <i class="fas fa-share-alt text-pink-500 ml-2"></i>
                    روابط وسائل التواصل الاجتماعي
                </h3>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">رابط فيسبوك</label>
                        <input type="url" name="facebook" value="{{ $settings['facebook'] }}" placeholder="https://facebook.com/yourpage" class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-pink-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">رابط إنستاغرام</label>
                        <input type="url" name="instagram" value="{{ $settings['instagram'] }}" placeholder="https://instagram.com/yourpage" class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-pink-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">رابط تويتر</label>
                        <input type="url" name="twitter" value="{{ $settings['twitter'] }}" placeholder="https://twitter.com/yourpage" class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-pink-500">
                    </div>
                </div>
            </div>
        </div>

        <!-- Images Section -->
        <div class="mt-8 bg-white/70 backdrop-blur-sm border border-slate-200 rounded-2xl p-6">
            <h3 class="text-xl font-bold text-slate-800 mb-6 flex items-center">
                <i class="fas fa-images text-amber-500 ml-2"></i>
                الصور والوسائط
            </h3>
            
            <div class="space-y-6">
                <!-- Hero Image -->
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">صورة الخلفية الرئيسية</label>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <input type="file" name="hero_image_file" accept="image/*" class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500">
                            <p class="text-xs text-slate-500 mt-1">الحجم الموصى به: 1920x1080px</p>
                        </div>
                        @if($settings['hero_image'])
                        <div class="relative">
                            <img src="{{ $settings['hero_image'] }}" alt="Hero Image" class="w-full h-24 object-cover rounded-lg">
                            <div class="absolute inset-0 bg-black/50 rounded-lg flex items-center justify-center">
                                <span class="text-white text-sm">الصورة الرئيسية الحالية</span>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                
                <!-- Gallery Settings -->
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <label class="block text-sm font-semibold text-slate-700">قسم المعرض</label>
                        <label class="flex items-center">
                            <input type="checkbox" name="show_gallery" value="1" {{ $settings['show_gallery'] ? 'checked' : '' }} class="mr-2">
                            <span class="text-sm text-slate-600">عرض المعرض</span>
                        </label>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">إضافة صور للمعرض</label>
                        <input type="file" name="gallery_images[]" accept="image/*" multiple class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-amber-500">
                        <p class="text-xs text-slate-500 mt-1">اختر صور متعددة للمعرض</p>
                    </div>
                    
                    @if(!empty($settings['gallery_images']))
                    <div class="mt-4">
                        <h4 class="text-sm font-semibold text-slate-700 mb-2">صور المعرض الحالية</h4>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-2" id="gallery-images">
                            @foreach($settings['gallery_images'] as $image)
                            <div class="relative group">
                                <img src="{{ $image }}" alt="Gallery" class="w-full h-20 object-cover rounded-lg">
                                <button type="button" onclick="deleteGalleryImage('{{ $image }}')" class="absolute top-1 right-1 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                    <i class="fas fa-times text-xs"></i>
                                </button>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Save Button -->
        <div class="mt-8 flex justify-end">
            <button type="submit" class="bg-gradient-to-r from-blue-500 to-purple-500 text-white px-8 py-3 rounded-xl hover:shadow-lg hover:shadow-blue-500/25 transition-all transform hover:scale-105 flex items-center space-x-2">
                <i class="fas fa-save"></i>
                <span>حفظ الإعدادات</span>
            </button>
        </div>
    </form>

    <script>
        function deleteGalleryImage(imagePath) {
            if (confirm('هل أنت متأكد من حذف هذه الصورة؟')) {
                fetch('{{ route('settings.delete-gallery-image') }}', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ image: imagePath })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    }
                });
            }
        }
    </script>
</x-app-layout>