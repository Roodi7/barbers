<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>حجز موعد - {{ $settings['site_name'] }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        h1,
        h2,
        h3,
        h4,
        h5,
        h6,
        p,
        a {
            font-family: 'Cairo', sans-serif !important;
        }
           :root {
            --primary-color: {{ $settings['primary_color'] ?? '#f59e0b' }};
            --secondary-color: {{ $settings['secondary_color'] ?? '#ea580c' }};
        }

        .gradient-primary {
            background: linear-gradient(to right, var(--primary-color), var(--secondary-color)) !important;
        }
    </style>
</head>

<body class="bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 text-white min-h-screen">
    <!-- Navigation -->
    <nav class="bg-slate-900/80 backdrop-blur-md border-b border-slate-700">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <a href="{{ route('home') }}" class="flex items-center space-x-2">
                    <div
                        class="w-10 h-10 bg-gradient-to-r from-amber-400 to-orange-500 rounded-lg flex items-center justify-center">
                        <i class="fas fa-cut text-slate-900 text-lg"></i>
                    </div>
                    <h1
                        class="text-2xl font-bold bg-gradient-to-r from-amber-400 to-orange-500 bg-clip-text text-transparent">
                        {{ $settings['site_name'] }}</h1>
                </a>

            </div>
        </div>
    </nav>

    <div class="max-w-4xl mx-auto py-8 px-4">
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold mb-4">
                <span class="bg-gradient-to-r from-amber-400 to-orange-500 bg-clip-text text-transparent">احجز</span>
                <span class="text-white">موعدك</span>
            </h1>
            <p class="text-slate-300 text-lg">استمتع بخدمات الحلاقة المميزة مع حلاقينا الخبراء</p>
        </div>

        <!-- Booking Card -->
        <div class="bg-slate-800/50 backdrop-blur-sm border border-slate-700 rounded-3xl p-8 shadow-2xl">
            <form id="booking-form" class="space-y-8">
                @csrf

                <!-- Step 1: Select Barber -->
                <div class="space-y-6">
                    <div class="flex items-center space-x-3">
                        <div
                            class="w-8 h-8 bg-gradient-to-r from-amber-400 to-orange-500 rounded-full flex items-center justify-center text-slate-900 font-bold">
                            1</div>
                        <h2 class="text-2xl font-bold text-white">اختر حلاقك</h2>
                    </div>

                    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach ($barbers as $barber)
                            <label class="barber-option cursor-pointer">
                                <input type="radio" name="barber_id" value="{{ $barber->id }}" class="sr-only">
                                <div
                                    class="barber-card bg-slate-900/50 border-2 border-slate-700 rounded-2xl p-6 transition-all duration-300 hover:border-amber-500 hover:shadow-lg hover:shadow-amber-500/20">
                                    <div class="text-center">
                                        <div
                                            class="w-16 h-16 bg-gradient-to-r from-amber-400 to-orange-500 rounded-full mx-auto mb-4 flex items-center justify-center">
                                            <i class="fas fa-user text-slate-900 text-xl"></i>
                                        </div>
                                        <h3 class="text-lg font-semibold text-white mb-2">{{ $barber->name }}</h3>
                                        <p class="text-slate-400 text-sm mb-2">{{ $barber->specialties }}</p>
                                        <div class="flex items-center justify-center space-x-1 text-slate-500 text-xs">
                                            <i class="fas fa-phone"></i>
                                            <span>{{ $barber->phone }}</span>
                                        </div>
                                    </div>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- Step 2: Select Services -->
                <div class="space-y-6">
                    <div class="flex items-center space-x-3">
                        <div
                            class="w-8 h-8 bg-gradient-to-r from-amber-400 to-orange-500 rounded-full flex items-center justify-center text-slate-900 font-bold">
                            2</div>
                        <h2 class="text-2xl font-bold text-white">اختر الخدمات</h2>
                    </div>

                    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach ($services as $service)
                            <label class="service-option cursor-pointer">
                                <input type="checkbox" name="services[]" value="{{ $service->id }}"
                                    data-duration="{{ $service->duration_minutes }}" data-price="{{ $service->price }}"
                                    class="sr-only">
                                <div
                                    class="service-card bg-slate-900/50 border-2 border-slate-700 rounded-2xl p-6 transition-all duration-300 hover:border-amber-500 hover:shadow-lg hover:shadow-amber-500/20">
                                    <div class="text-center">
                                        <div
                                            class="w-16 h-16 bg-gradient-to-r from-amber-400 to-orange-500 rounded-full mx-auto mb-4 flex items-center justify-center">
                                            <i class="fas fa-cut text-slate-900 text-xl"></i>
                                        </div>
                                        <h3 class="text-lg font-semibold text-white mb-2">{{ $service->name }}</h3>
                                        <p class="text-slate-400 text-sm mb-2">${{ $service->price }} •
                                            {{ $service->duration_minutes }} min</p>
                                        <div class="flex items-center justify-center space-x-1 text-slate-500 text-xs">
                                            <i class="fas fa-info-circle"></i>
                                            <span>{{ Str::limit($service->description, 30) }}</span>
                                        </div>
                                    </div>
                                </div>
                            </label>
                        @endforeach
                    </div>

                    <!-- Service Summary -->
                    <div id="service-summary" class="bg-slate-900/50 border border-slate-700 rounded-2xl p-6 hidden">
                        <div class="flex justify-between items-center">
                            <div>
                                <span class="text-slate-300">إجمالي المدة: </span>
                                <span class="font-semibold text-white" id="total-duration">0</span> دقيقة
                            </div>
                            <div>
                                <span class="text-slate-300">السعر الإجمالي: </span>
                                <span
                                    class="text-3xl font-bold bg-gradient-to-r from-amber-400 to-orange-500 bg-clip-text text-transparent">$<span
                                        id="total-price">0</span></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Step 3: Date & Time -->
                <div class="space-y-6">
                    <div class="flex items-center space-x-3">
                        <div
                            class="w-8 h-8 bg-gradient-to-r from-amber-400 to-orange-500 rounded-full flex items-center justify-center text-slate-900 font-bold">
                            3</div>
                        <h2 class="text-2xl font-bold text-white">اختر التاريخ والوقت</h2>
                    </div>

                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-slate-300 mb-3">اختر التاريخ</label>
                            <div
                                class="bg-slate-900/50 border-2 border-slate-700 rounded-2xl p-6 transition-all duration-300 hover:border-amber-500 hover:shadow-lg hover:shadow-amber-500/20">
                                <div class="text-center">
                                    <div
                                        class="w-16 h-16 bg-gradient-to-r from-amber-400 to-orange-500 rounded-full mx-auto mb-4 flex items-center justify-center">
                                        <i class="fas fa-calendar text-slate-900 text-xl"></i>
                                    </div>
                                    <input type="date" id="appointment-date" min="{{ date('Y-m-d') }}"
                                        class="w-full bg-transparent border-none text-white text-lg font-semibold focus:outline-none text-center">
                                </div>
                            </div>
                        </div>

                        <div id="time-slots-container" class="hidden">
                            <label class="block text-sm font-semibold text-slate-300 mb-3">الأوقات المتاحة</label>
                            <div class="grid grid-cols-2 gap-3" id="time-slots"></div>
                        </div>
                    </div>
                </div>

                <!-- Step 4: Customer Details -->
                <div class="space-y-6">
                    <div class="flex items-center space-x-3">
                        <div
                            class="w-8 h-8 bg-gradient-to-r from-amber-400 to-orange-500 rounded-full flex items-center justify-center text-slate-900 font-bold">
                            4</div>
                        <h2 class="text-2xl font-bold text-white">معلوماتك</h2>
                    </div>

                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-slate-300 mb-3">الاسم الكامل</label>
                            <div
                                class="bg-slate-900/50 border-2 border-slate-700 rounded-2xl p-6 transition-all duration-300 hover:border-amber-500 focus-within:border-amber-500 hover:shadow-lg hover:shadow-amber-500/20">
                                <div class="text-center">
                                    <div
                                        class="w-16 h-16 bg-gradient-to-r from-amber-400 to-orange-500 rounded-full mx-auto mb-4 flex items-center justify-center">
                                        <i class="fas fa-user text-slate-900 text-xl"></i>
                                    </div>
                                    <input type="text" id="customer-name"
                                        class="w-full bg-transparent border-none text-white text-lg font-semibold focus:outline-none text-center"
                                        placeholder="ادخل اسمك الكامل" required>
                                </div>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-300 mb-3">رقم الهاتف</label>
                            <div
                                class="bg-slate-900/50 border-2 border-slate-700 rounded-2xl p-6 transition-all duration-300 hover:border-amber-500 focus-within:border-amber-500 hover:shadow-lg hover:shadow-amber-500/20">
                                <div class="text-center">
                                    <div
                                        class="w-16 h-16 bg-gradient-to-r from-amber-400 to-orange-500 rounded-full mx-auto mb-4 flex items-center justify-center">
                                        <i class="fas fa-phone text-slate-900 text-xl"></i>
                                    </div>
                                    <input type="tel" id="customer-phone"
                                        class="w-full bg-transparent border-none text-white text-lg font-semibold focus:outline-none text-center"
                                        placeholder="ادخل رقم هاتفك" required>
                                </div>
                            </div>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-slate-300 mb-3">البريد الإلكتروني</label>
                            <div
                                class="bg-slate-900/50 border-2 border-slate-700 rounded-2xl p-6 transition-all duration-300 hover:border-amber-500 focus-within:border-amber-500 hover:shadow-lg hover:shadow-amber-500/20">
                                <div class="text-center">
                                    <div
                                        class="w-16 h-16 bg-gradient-to-r from-amber-400 to-orange-500 rounded-full mx-auto mb-4 flex items-center justify-center">
                                        <i class="fas fa-envelope text-slate-900 text-xl"></i>
                                    </div>
                                    <input type="email" id="customer-email"
                                        class="w-full bg-transparent border-none text-white text-lg font-semibold focus:outline-none text-center"
                                        placeholder="ادخل بريدك الإلكتروني" required>
                                </div>
                            </div>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-slate-300 mb-3">ملاحظات خاصة
                                (اختياري)</label>
                            <div
                                class="bg-slate-900/50 border-2 border-slate-700 rounded-2xl p-6 transition-all duration-300 hover:border-amber-500 focus-within:border-amber-500 hover:shadow-lg hover:shadow-amber-500/20">
                                <div class="text-center">
                                    <div
                                        class="w-16 h-16 bg-gradient-to-r from-amber-400 to-orange-500 rounded-full mx-auto mb-4 flex items-center justify-center">
                                        <i class="fas fa-sticky-note text-slate-900 text-xl"></i>
                                    </div>
                                    <textarea id="notes" rows="3"
                                        class="w-full bg-transparent border-none text-white resize-none focus:outline-none text-center"
                                        placeholder="أي طلبات أو تفضيلات خاصة..."></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="pt-6">
                    <button type="submit" id="submit-btn"
                        class="w-full bg-gradient-to-r from-amber-400 to-orange-500 text-slate-900 py-4 rounded-xl text-lg font-bold hover:shadow-2xl hover:shadow-amber-500/25 transition-all transform hover:scale-105 disabled:opacity-50 disabled:transform-none"
                        disabled>
                        <i class="fas fa-calendar-check ml-2"></i>
                        حجز موعد
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let selectedBarber = null;
        let selectedServices = [];
        let selectedDate = null;
        let selectedTime = null;
        let totalDuration = 0;
        let totalPrice = 0;
        let appointments_url = "{{ route('getAppointments') }}"


        // Barber selection
        document.querySelectorAll('.barber-option input').forEach(radio => {
            radio.addEventListener('change', function() {
                document.querySelectorAll('.barber-card').forEach(card => {
                    card.classList.remove('border-amber-500', 'bg-amber-500/10');
                    card.classList.add('border-slate-700');
                });

                if (this.checked) {
                    const card = this.closest('.barber-option').querySelector('.barber-card');
                    card.classList.remove('border-slate-700');
                    card.classList.add('border-amber-500', 'bg-amber-500/10');
                    selectedBarber = this.value;
                    validateForm();
                }
            });
        });

        // Service selection
        document.querySelectorAll('.service-option input').forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const card = this.closest('.service-option').querySelector('.service-card');

                if (this.checked) {
                    card.classList.remove('border-slate-700');
                    card.classList.add('border-amber-500', 'bg-amber-500/10');
                    selectedServices.push(this.value);
                } else {
                    card.classList.remove('border-amber-500', 'bg-amber-500/10');
                    card.classList.add('border-slate-700');
                    selectedServices = selectedServices.filter(id => id !== this.value);
                }

                updateServiceSummary();
                validateForm();
            });
        });

        function updateServiceSummary() {
            totalDuration = 0;
            totalPrice = 0;

            document.querySelectorAll('.service-option input:checked').forEach(checkbox => {
                totalDuration += parseInt(checkbox.dataset.duration);
                totalPrice += parseFloat(checkbox.dataset.price);
            });

            if (selectedServices.length > 0) {
                document.getElementById('service-summary').classList.remove('hidden');
                document.getElementById('total-duration').textContent = totalDuration;
                document.getElementById('total-price').textContent = totalPrice.toFixed(2);
            } else {
                document.getElementById('service-summary').classList.add('hidden');
            }
        }

        // Date selection
        document.getElementById('appointment-date').addEventListener('change', function() {
            selectedDate = this.value;
            if (selectedDate && selectedBarber && totalDuration > 0) {
                loadAvailableSlots();
            }
            validateForm();
        });

        function loadAvailableSlots() {
            fetch(appointments_url + '?' + new URLSearchParams({
                    barber_id: selectedBarber,
                    date: selectedDate,
                    duration: totalDuration
                }))
                .then(response => response.json())
                .then(slots => {
                    const container = document.getElementById('time-slots');
                    container.innerHTML = '';

                    if (slots.length > 0) {
                        slots.forEach(slot => {
                            const slotDiv = document.createElement('button');
                            slotDiv.type = 'button';

                            if (slot.available) {
                                slotDiv.className =
                                    'time-slot bg-slate-900/50 border-2 border-slate-700 rounded-2xl p-4 text-center hover:border-amber-500 transition-all duration-300 text-white font-semibold hover:shadow-lg hover:shadow-amber-500/20';
                                slotDiv.textContent = slot.time;
                                slotDiv.addEventListener('click', function() {
                                    document.querySelectorAll('.time-slot').forEach(s => {
                                        s.classList.remove('border-amber-500',
                                            'bg-amber-500/10');
                                        s.classList.add('border-slate-700');
                                    });
                                    this.classList.remove('border-slate-700');
                                    this.classList.add('border-amber-500', 'bg-amber-500/10');
                                    selectedTime = slot.time;
                                    validateForm();
                                });
                            } else {
                                slotDiv.className =
                                    'time-slot bg-red-900/30 border-2 border-red-700 rounded-2xl p-4 text-center text-red-300 font-semibold cursor-not-allowed';
                                slotDiv.innerHTML =
                                    `${slot.time}<br><span class="text-xs">${slot.status}</span>`;
                                slotDiv.disabled = true;
                            }

                            container.appendChild(slotDiv);
                        });
                        document.getElementById('time-slots-container').classList.remove('hidden');
                    } else {
                        container.innerHTML =
                            '<p class="col-span-3 text-center text-slate-400">لا توجد أوقات متاحة</p>';
                        document.getElementById('time-slots-container').classList.remove('hidden');
                    }
                });
        }

        // Form validation
        function validateForm() {
            const name = document.getElementById('customer-name').value;
            const phone = document.getElementById('customer-phone').value;
            const email = document.getElementById('customer-email').value;

            const isValid = selectedBarber && selectedServices.length > 0 && selectedDate && selectedTime && name &&
                phone && email;
            document.getElementById('submit-btn').disabled = !isValid;
        }

        // Customer details validation
        document.querySelectorAll('#customer-name, #customer-phone, #customer-email').forEach(input => {
            input.addEventListener('input', validateForm);
        });

        // Form submission
        document.getElementById('booking-form').addEventListener('submit', function(e) {
            e.preventDefault();

            const data = {
                barber_id: selectedBarber,
                services: selectedServices,
                customer_name: document.getElementById('customer-name').value,
                customer_phone: document.getElementById('customer-phone').value,
                customer_email: document.getElementById('customer-email').value,
                appointment_date: selectedDate,
                start_time: selectedTime,
                notes: document.getElementById('notes').value,
                _token: document.querySelector('meta[name="csrf-token"]').content
            };

            const submitBtn = document.getElementById('submit-btn');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin ml-2"></i>جاري الحجز...';

            fetch("{{ route('appointments.store') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': data._token
                    },
                    body: JSON.stringify(data)
                })
                .then(response => response.json())
                .then(result => {
                    if (result.success) {
                        submitBtn.innerHTML = '<i class="fas fa-check ml-2"></i>تم الحجز بنجاح!';
                        submitBtn.classList.remove('from-amber-400', 'to-orange-500');
                        submitBtn.classList.add('from-green-400', 'to-green-500');

                        setTimeout(() => {
                            window.location.href = "{{ route('home') }}";
                        }, 2000);
                    } else {
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = '<i class="fas fa-calendar-check ml-2"></i>حجز موعد';
                        alert('خطأ في حجز الموعد. يرجى المحاولة مرة أخرى.');
                    }
                })
                .catch(error => {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="fas fa-calendar-check ml-2"></i>حجز موعد';
                    alert('خطأ في حجز الموعد. يرجى المحاولة مرة أخرى.');
                });
        });
    </script>

    <!-- Mobile Bottom Navigation -->
    <div
        class="fixed bottom-0 left-0 right-0 bg-slate-900/95 backdrop-blur-md border-t border-slate-700 md:hidden z-50">
        <div class="flex justify-around items-center py-2">
            <a href="{{ route('home') }}"
                class="flex flex-col items-center p-2 text-slate-300 hover:text-amber-400 transition-colors">
                <i class="fas fa-home text-lg"></i>
                <span class="text-xs mt-1">الرئيسية</span>
            </a>
            <a href="{{ route('home') }}#services"
                class="flex flex-col items-center p-2 text-slate-300 hover:text-amber-400 transition-colors">
                <i class="fas fa-cut text-lg"></i>
                <span class="text-xs mt-1">الخدمات</span>
            </a>
            <a href="{{ route('appointments.booking') }}"
                class="flex flex-col items-center p-2 gradient-primary text-slate-900 rounded-lg">
                <i class="fas fa-calendar-plus text-lg"></i>
                <span class="text-xs mt-1 font-semibold">احجز</span>
            </a>
            <a href="{{ route('home') }}#contact"
                class="flex flex-col items-center p-2 text-slate-300 hover:text-amber-400 transition-colors">
                <i class="fas fa-envelope text-lg"></i>
                <span class="text-xs mt-1">تواصل</span>
            </a>
            @auth
                <a href="{{ route('dashboard') }}"
                    class="flex flex-col items-center p-2 text-slate-300 hover:text-amber-400 transition-colors">
                    <i class="fas fa-tachometer-alt text-lg"></i>
                    <span class="text-xs mt-1">لوحة</span>
                </a>
            @endauth
        </div>
    </div>

    <style>
        @media (max-width: 768px) {
            body {
                padding-bottom: 80px;
            }
        }
    </style>
</body>

</html>
