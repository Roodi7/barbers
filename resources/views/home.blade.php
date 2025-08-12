<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>صالون حلاقة مميز</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        h1,h2,h3,h4,h5,h6,p,a { font-family: 'Cairo', sans-serif !important; }
    </style>
</head>
<body class="bg-slate-900 text-white overflow-x-hidden">
    <style>
        :root {
            --primary-color: {{ $settings['primary_color'] ?? '#f59e0b' }};
            --secondary-color: {{ $settings['secondary_color'] ?? '#ea580c' }};
        }
        .bg-primary { background-color: var(--primary-color) !important; }
        .bg-secondary { background-color: var(--secondary-color) !important; }
        .text-primary { color: var(--primary-color) !important; }
        .text-secondary { color: var(--secondary-color) !important; }
        .border-primary { border-color: var(--primary-color) !important; }
        .gradient-primary { background: linear-gradient(to right, var(--primary-color), var(--secondary-color)) !important; }
        .gradient-text { background: linear-gradient(to right, var(--primary-color), var(--secondary-color)); -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent; }
    </style>
    <!-- Navigation -->
    <nav class="fixed w-full z-50 bg-slate-900/80 backdrop-blur-md border-b border-slate-700">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-2">
                    <div class="w-10 h-10 gradient-primary rounded-lg flex items-center justify-center">
                        <i class="fas fa-cut text-slate-900 text-lg"></i>
                    </div>
                    <h1 class="text-2xl font-bold gradient-text">{{ $settings['site_name'] }}</h1>
                </div>
                <div class="hidden md:flex items-center gap-4 space-x-reverse">
                    <a href="#home" class="text-slate-300 hover:text-amber-400 transition-colors">الرئيسية</a>
                    <a href="#services" class="text-slate-300 hover:text-amber-400 transition-colors">الخدمات</a>
                    <a href="#barbers" class="text-slate-300 hover:text-amber-400 transition-colors">الحلاقين</a>
                    <a href="#contact" class="text-slate-300 hover:text-primary transition-colors">اتصل بنا</a>
                    @if($settings['booking_enabled'])
                        <a href="{{ route('appointments.booking') }}" class="gradient-primary text-slate-900 px-6 py-2 rounded-full font-semibold hover:shadow-lg transition-all transform hover:scale-105">احجز الآن</a>
                    @else
                        <a href="tel:{{ $settings['phone'] }}" class="bg-orange-500 text-white px-6 py-2 rounded-full font-semibold hover:shadow-lg transition-all transform hover:scale-105">اتصل بنا</a>
                    @endif
                
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="relative min-h-screen flex items-center justify-center overflow-hidden">
        @if($settings['hero_image'])
        <div class="absolute inset-0 bg-[url('{{ $settings['hero_image'] }}')] bg-cover bg-center"></div>
        <div class="absolute inset-0 bg-slate-900/70"></div>
        @else
        <div class="absolute inset-0 bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900"></div>
        <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%23374151" fill-opacity="0.1"%3E%3Ccircle cx="30" cy="30" r="2"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')] opacity-20"></div>
        @endif
        
        <div class="relative z-10 max-w-7xl mx-auto px-4 py-20 text-center">
            <div class="mb-8">
                <div class="inline-flex items-center space-x-2 bg-slate-800/50 backdrop-blur-sm border border-slate-700 rounded-full px-4 py-2 mb-6">
                    @if($settings['booking_enabled'])
                        <div class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></div>
                        <span class="text-slate-300 text-sm">متاح للحجز</span>
                    @else
                        <div class="w-2 h-2 bg-orange-400 rounded-full"></div>
                        <span class="text-slate-300 text-sm">الحجز معطل مؤقتاً</span>
                    @endif
                </div>
            </div>
            
            <h1 class="text-6xl md:text-7xl font-bold mb-6">
                <span class="gradient-text">{{ explode(' ', $settings['site_name'])[0] ?? 'Elite' }}</span>
                <span class="text-white">{{ explode(' ', $settings['site_name'])[1] ?? 'Barbershop' }}</span>
            </h1>
            
            <p class="text-xl md:text-2xl mb-8 text-slate-300 max-w-3xl mx-auto leading-relaxed">
                {{ $settings['about_text'] }}
            </p>
            
            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                @if($settings['booking_enabled'])
                    <a href="{{ route('appointments.booking') }}" class="group gradient-primary text-slate-900 px-8 py-4 rounded-full text-lg font-semibold hover:shadow-2xl transition-all transform hover:scale-105 flex items-center space-x-2 space-x-reverse">
                        <span>احجز موعد</span>
                        <i class="fas fa-arrow-left group-hover:-translate-x-1 transition-transform"></i>
                    </a>
                @else
                    <a href="tel:{{ $settings['phone'] }}" class="group bg-orange-500 text-white px-8 py-4 rounded-full text-lg font-semibold hover:shadow-2xl transition-all transform hover:scale-105 flex items-center space-x-2 space-x-reverse">
                        <span>اتصل بنا</span>
                        <i class="fas fa-phone group-hover:rotate-12 transition-transform"></i>
                    </a>
                @endif
                <a href="#services" class="border border-slate-600 text-slate-300 px-8 py-4 rounded-full text-lg font-semibold hover:bg-slate-800 hover:border-slate-500 transition-all flex items-center space-x-2 space-x-reverse">
                    <span>عرض الخدمات</span>
                    <i class="fas fa-chevron-down"></i>
                </a>
            </div>
            
            <div class="mt-16 grid grid-cols-1 md:grid-cols-3 gap-8 max-w-4xl mx-auto">
                <div class="text-center">
                    <div class="w-16 h-16 gradient-primary rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-award text-slate-900 text-xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold mb-2">جودة مميزة</h3>
                    <p class="text-slate-400">فقط أجود الأدوات والمنتجات</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 bg-gradient-to-r from-amber-400 to-orange-500 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-users text-slate-900 text-xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold mb-2">حلاقين خبراء</h3>
                    <p class="text-slate-400">محترفين مهرة بسنوات من الخبرة</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 bg-gradient-to-r from-amber-400 to-orange-500 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-clock text-slate-900 text-xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold mb-2">ساعات مرنة</h3>
                    <p class="text-slate-400">مفتوح 7 أيام في الأسبوع لراحتك</p>
                </div>
            </div>
        </div>
        
        <!-- Floating elements -->
        <div class="absolute top-20 left-10 w-20 h-20 bg-gradient-to-r from-amber-400/20 to-orange-500/20 rounded-full blur-xl animate-pulse"></div>
        <div class="absolute bottom-20 right-10 w-32 h-32 bg-gradient-to-r from-orange-500/20 to-red-500/20 rounded-full blur-xl animate-pulse delay-1000"></div>
    </section>

    @if($settings['show_gallery'] && !empty($settings['gallery_images']))
    <!-- Gallery Section -->
    <section class="py-20 bg-slate-800 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-r from-slate-900/90 to-slate-800/90"></div>
        <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1585747860715-2ba37e788b70?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80')] bg-cover bg-center opacity-20"></div>
        
        <div class="relative z-10 max-w-7xl mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold mb-4">
                    <span class="gradient-text">معرضنا</span>
                </h2>
                <p class="text-slate-300 text-lg max-w-2xl mx-auto">شاهد عملنا وبيئة صالون الحلاقة العصرية</p>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                @foreach($settings['gallery_images'] as $image)
                <div class="group relative overflow-hidden rounded-2xl aspect-square">
                    <img src="{{ $image }}" alt="Gallery" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Services Section -->
    <section id="services" class="py-20 bg-slate-900 relative">
        <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1585747860715-2ba37e788b70?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80')] bg-cover bg-center opacity-5"></div>
        <div class="relative z-10 max-w-7xl mx-auto px-4">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold mb-4">
                    <span class="gradient-text">خدماتنا</span>
                </h2>
                <p class="text-slate-300 text-lg max-w-2xl mx-auto">خدمات عناية مهنية مصممة بإتقان</p>
            </div>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($services as $service)
                <div class="group bg-slate-900/50 backdrop-blur-sm border border-slate-700 p-8 rounded-2xl hover:border-amber-500/50 transition-all duration-300 hover:transform hover:scale-105">
                    <div class="w-12 h-12 gradient-primary rounded-xl flex items-center justify-center mb-6 group-hover:shadow-lg transition-all">
                        <i class="fas fa-cut text-slate-900"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3 text-white group-hover:text-primary transition-colors">{{ $service->name }}</h3>
                    <p class="text-slate-400 mb-6 leading-relaxed">{{ $service->description }}</p>
                    <div class="flex justify-between items-center">
                        <span class="text-2xl font-bold gradient-text">${{ $service->price }}</span>
                        <span class="text-slate-500 bg-slate-800 px-3 py-1 rounded-full text-sm">{{ $service->duration_minutes }} min</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Barbers Section -->
    <section id="barbers" class="py-20 bg-slate-900">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold mb-4">
                    <span class="gradient-text"> الحلاقون</span>
                </h2>
                <p class="text-slate-300 text-lg max-w-2xl mx-auto">تعرف على حرفيينا المهرة الذين يحققون رؤيتك</p>
            </div>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($barbers as $barber)
                <div class="group bg-slate-800/50 backdrop-blur-sm border border-slate-700 p-8 rounded-2xl text-center hover:border-amber-500/50 transition-all duration-300 hover:transform hover:scale-105">
                    <div class="relative mb-6">
                        <div class="w-24 h-24 gradient-primary rounded-full mx-auto flex items-center justify-center group-hover:shadow-2xl transition-all">
                            <i class="fas fa-user text-slate-900 text-2xl"></i>
                        </div>
                        <div class="absolute -bottom-2 -right-2 w-6 h-6 bg-green-400 rounded-full border-2 border-slate-800"></div>
                    </div>
                    <h3 class="text-xl font-semibold mb-3 text-white group-hover:text-primary transition-colors">{{ $barber->name }}</h3>
                    <p class="text-slate-400 mb-4 leading-relaxed">{{ $barber->specialties }}</p>
                    <div class="flex items-center justify-center space-x-2 text-slate-500">
                        <i class="fas fa-phone text-xs"></i>
                        <span class="text-sm">{{ $barber->phone }}</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-20 bg-slate-800">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold mb-4">
                    <span class="gradient-text">زرنا</span>
                </h2>
                <p class="text-slate-300 text-lg">استمتع بالعناية الفاخرة في مساحتنا العصرية</p>
            </div>
            <div class="grid md:grid-cols-2 gap-12">
                <div class="bg-slate-900/50 backdrop-blur-sm border border-slate-700 p-8 rounded-2xl">
                    <h3 class="text-2xl font-semibold mb-6 text-white">معلومات التواصل</h3>
                    <div class="space-y-6">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 gradient-primary rounded-xl flex items-center justify-center">
                                <i class="fas fa-map-marker-alt text-slate-900"></i>
                            </div>
                            <div>
                                <p class="text-white font-medium">الموقع</p>
                                <p class="text-slate-400">{{ $settings['address'] }}</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-gradient-to-r from-amber-400 to-orange-500 rounded-xl flex items-center justify-center">
                                <i class="fas fa-phone text-slate-900"></i>
                            </div>
                            <div>
                                <p class="text-white font-medium">الهاتف</p>
                                <p class="text-slate-400">{{ $settings['phone'] }}</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-gradient-to-r from-amber-400 to-orange-500 rounded-xl flex items-center justify-center">
                                <i class="fas fa-envelope text-slate-900"></i>
                            </div>
                            <div>
                                <p class="text-white font-medium">البريد الإلكتروني</p>
                                <p class="text-slate-400">{{ $settings['email'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-slate-900/50 backdrop-blur-sm border border-slate-700 p-8 rounded-2xl">
                    <h3 class="text-2xl font-semibold mb-6 text-white">ساعات العمل</h3>
                    <div class="bg-slate-800 rounded-xl p-4">
                        <p class="text-primary font-semibold text-lg">{{ $settings['working_hours'] }}</p>
                    </div>
                    <div class="mt-8">
                        @if($settings['booking_enabled'])
                            <a href="{{ route('appointments.booking') }}" class="w-full gradient-primary text-slate-900 px-6 py-3 rounded-xl font-semibold hover:shadow-lg transition-all transform hover:scale-105 flex items-center justify-center space-x-2">
                                <span>احجز الآن</span>
                                <i class="fas fa-calendar-plus"></i>
                            </a>
                        @else
                            <a href="tel:{{ $settings['phone'] }}" class="w-full bg-orange-500 text-white px-6 py-3 rounded-xl font-semibold hover:shadow-lg transition-all transform hover:scale-105 flex items-center justify-center space-x-2">
                                <span>اتصل بنا</span>
                                <i class="fas fa-phone"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- Mobile Bottom Navigation -->
    <div class="fixed bottom-0 left-0 right-0 bg-slate-900/95 backdrop-blur-md border-t border-slate-700 md:hidden z-50">
        <div class="flex justify-around items-center py-2">
            <a href="#home" class="flex flex-col items-center p-2 text-slate-300 hover:text-amber-400 transition-colors">
                <i class="fas fa-home text-lg"></i>
                <span class="text-xs mt-1">الرئيسية</span>
            </a>
            <a href="#services" class="flex flex-col items-center p-2 text-slate-300 hover:text-amber-400 transition-colors">
                <i class="fas fa-cut text-lg"></i>
                <span class="text-xs mt-1">الخدمات</span>
            </a>
            <a href="#barbers" class="flex flex-col items-center p-2 text-slate-300 hover:text-amber-400 transition-colors">
                <i class="fas fa-users text-lg"></i>
                <span class="text-xs mt-1">الحلاقين</span>
            </a>
            @if($settings['booking_enabled'])
                <a href="{{ route('appointments.booking') }}" class="flex flex-col items-center p-2 gradient-primary text-slate-900 rounded-lg">
                    <i class="fas fa-calendar-plus text-lg"></i>
                    <span class="text-xs mt-1 font-semibold">احجز</span>
                </a>
            @else
                <a href="tel:{{ $settings['phone'] }}" class="flex flex-col items-center p-2 bg-orange-500 text-white rounded-lg">
                    <i class="fas fa-phone text-lg"></i>
                    <span class="text-xs mt-1 font-semibold">اتصل</span>
                </a>
            @endif
            <a href="#contact" class="flex flex-col items-center p-2 text-slate-300 hover:text-amber-400 transition-colors">
                <i class="fas fa-envelope text-lg"></i>
                <span class="text-xs mt-1">تواصل</span>
            </a>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-slate-900 border-t border-slate-800 py-12 pb-20 md:pb-12">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid md:grid-cols-4 gap-8 mb-8">
                <div class="md:col-span-2">
                    <div class="flex items-center space-x-2 mb-4">
                        <div class="w-10 h-10 gradient-primary rounded-lg flex items-center justify-center">
                            <i class="fas fa-cut text-slate-900 text-lg"></i>
                        </div>
                        <h3 class="text-2xl font-bold gradient-text">{{ $settings['site_name'] }}</h3>
                    </div>
                    <p class="text-slate-400 mb-4 max-w-md">{{ $settings['about_text'] }}</p>
                    <div class="flex gap-3">
                        @if($settings['facebook'])
                        <a href="{{ $settings['facebook'] }}" target="_blank" class="w-10 h-10 bg-slate-800 rounded-lg flex items-center justify-center text-slate-400 hover:text-primary hover:bg-slate-700 transition-colors">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        @endif
                        @if($settings['instagram'])
                        <a href="{{ $settings['instagram'] }}" target="_blank" class="w-10 h-10 bg-slate-800 rounded-lg flex items-center justify-center text-slate-400 hover:text-primary hover:bg-slate-700 transition-colors">
                            <i class="fab fa-instagram"></i>
                        </a>
                        @endif
                        @if($settings['twitter'])
                        <a href="{{ $settings['twitter'] }}" target="_blank" class="w-10 h-10 bg-slate-800 rounded-lg flex items-center justify-center text-slate-400 hover:text-primary hover:bg-slate-700 transition-colors">
                            <i class="fab fa-twitter"></i>
                        </a>
                        @endif
                    </div>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-4">روابط سريعة</h4>
                    <ul class="space-y-2">
                        <li><a href="#services" class="text-slate-400 hover:text-primary transition-colors">الخدمات</a></li>
                        <li><a href="#barbers" class="text-slate-400 hover:text-primary transition-colors">الحلاقين</a></li>
                        @if($settings['booking_enabled'])
                            <li><a href="{{ route('appointments.booking') }}" class="text-slate-400 hover:text-primary transition-colors">حجز موعد</a></li>
                        @else
                            <li><a href="tel:{{ $settings['phone'] }}" class="text-slate-400 hover:text-primary transition-colors">اتصل بنا</a></li>
                        @endif
                        <li><a href="#contact" class="text-slate-400 hover:text-primary transition-colors">اتصل بنا</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-4">اتصل بنا</h4>
                    <ul class="space-y-2 text-slate-400">
                        <li>{{ $settings['address'] }}</li>
                        <li>{{ $settings['phone'] }}</li>
                        <li>{{ $settings['email'] }}</li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-slate-800 pt-8 text-center space-y-4">
                <div class="bg-gradient-to-r from-amber-400/10 to-orange-500/10 border border-amber-500/20 rounded-xl p-4">
                    <p class="text-amber-400 font-semibold mb-2">🚀 هل تريد نظام إدارة مشابه لمشروعك؟</p>
                    <p class="text-slate-300 text-sm mb-3">نقدم حلول برمجية متكاملة وأنظمة إدارة مخصصة لجميع أنواع الأعمال</p>
                    <div class="flex flex-col sm:flex-row gap-2 justify-center items-center">
                        <a href="tel:+9647506546544" class="bg-gradient-to-r from-amber-400 to-orange-500 text-slate-900 px-4 py-2 rounded-lg font-semibold hover:shadow-lg transition-all text-sm">
                            📞 اتصل بنا: +9647506546544
                        </a>
                        <a href="mailto:dev@mr-robot.co" class="border border-amber-500 text-amber-400 px-4 py-2 rounded-lg font-semibold hover:bg-amber-500/10 transition-all text-sm">
                            ✉️ info @mr-robot.co
                        </a>
                    </div>
                </div>
                <div class="text-slate-400 text-sm">
                    <p>&copy; 2024 {{ $settings['site_name'] }} - جميع الحقوق محفوظة</p>
                    <p class="mt-2">تطوير وتصميم: <span class="text-amber-400 font-semibold">Mr-Robot Development Team</span></p>
                    <p class="text-xs mt-1">متخصصون في تطوير الأنظمة الإدارية والمواقع الإلكترونية والتطبيقات</p>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>