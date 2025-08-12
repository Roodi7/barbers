<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Appointment - Elite Cuts</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-slate-900 text-white min-h-screen">
    <style>
        :root {
            --primary-color: {{ $settings['primary_color'] ?? '#f59e0b' }};
            --secondary-color: {{ $settings['secondary_color'] ?? '#ea580c' }};
        }
        .bg-primary { background-color: var(--primary-color) !important; }
        .bg-secondary { background-color: var(--secondary-color) !important; }
        .text-primary { color: var(--primary-color) !important; }
        .border-primary { border-color: var(--primary-color) !important; }
        .gradient-primary { background: linear-gradient(to right, var(--primary-color), var(--secondary-color)) !important; }
        .gradient-text { background: linear-gradient(to right, var(--primary-color), var(--secondary-color)); -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent; }
    </style>
    <nav class="bg-slate-900/80 backdrop-blur-md border-b border-slate-700">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <a href="{{ route('home') }}" class="flex items-center space-x-2">
                    <div class="w-10 h-10 gradient-primary rounded-lg flex items-center justify-center">
                        <i class="fas fa-cut text-slate-900 text-lg"></i>
                    </div>
                    <h1 class="text-2xl font-bold gradient-text">{{ $settings['site_name'] }}</h1>
                </a>
                <div class="flex items-center gap-2">
                    <a href="{{ route('home') }}" class="text-slate-300 hover:text-primary transition-colors">Home</a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="text-slate-300 hover:text-primary transition-colors">Dashboard</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-6xl mx-auto py-12 px-4">
        <div class="text-center mb-12">
            <h1 class="text-5xl font-bold mb-4">
                <span class="gradient-text">Book Your</span>
                <span class="text-white">Appointment</span>
            </h1>
            <p class="text-slate-300 text-xl max-w-2xl mx-auto">Experience luxury grooming with our expert barbers</p>
        </div>

        <!-- Progress Steps -->
        <div class="flex justify-center mb-12">
            <div class="flex items-center space-x-4 bg-slate-800/50 backdrop-blur-sm border border-slate-700 rounded-2xl p-6">
                <div class="flex items-center">
                    <div class="w-12 h-12 gradient-primary text-slate-900 rounded-xl flex items-center justify-center text-sm font-bold shadow-lg" id="step-1-indicator">
                        <i class="fas fa-user"></i>
                    </div>
                    <span class="ml-3 text-sm font-semibold text-primary">Barber</span>
                </div>
                <div class="w-12 h-1 bg-slate-700 rounded-full" id="progress-1"></div>
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-slate-700 text-slate-400 rounded-xl flex items-center justify-center text-sm font-bold" id="step-2-indicator">
                        <i class="fas fa-cut"></i>
                    </div>
                    <span class="ml-3 text-sm font-semibold text-slate-400">Services</span>
                </div>
                <div class="w-12 h-1 bg-slate-700 rounded-full" id="progress-2"></div>
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-slate-700 text-slate-400 rounded-xl flex items-center justify-center text-sm font-bold" id="step-3-indicator">
                        <i class="fas fa-calendar"></i>
                    </div>
                    <span class="ml-3 text-sm font-semibold text-slate-400">Date & Time</span>
                </div>
                <div class="w-12 h-1 bg-slate-700 rounded-full" id="progress-3"></div>
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-slate-700 text-slate-400 rounded-xl flex items-center justify-center text-sm font-bold" id="step-4-indicator">
                        <i class="fas fa-info"></i>
                    </div>
                    <span class="ml-3 text-sm font-semibold text-slate-400">Details</span>
                </div>
                <div class="w-12 h-1 bg-slate-700 rounded-full" id="progress-4"></div>
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-slate-700 text-slate-400 rounded-xl flex items-center justify-center text-sm font-bold" id="step-5-indicator">
                        <i class="fas fa-check"></i>
                    </div>
                    <span class="ml-3 text-sm font-semibold text-slate-400">Confirm</span>
                </div>
            </div>
        </div>

        <!-- Step 1: Select Barber -->
        <div class="step bg-slate-800/50 backdrop-blur-sm border border-slate-700 rounded-3xl p-8 mb-6" id="step-1">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-bold mb-2 text-white">Choose Your Master Barber</h2>
                <p class="text-slate-400">Select from our team of skilled professionals</p>
            </div>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($barbers as $barber)
                <div class="barber-card group bg-slate-900/50 border-2 border-slate-700 rounded-2xl p-6 cursor-pointer hover:border-primary transition-all duration-300 hover:transform hover:scale-105" data-barber-id="{{ $barber->id }}">
                    <div class="text-center">
                        <div class="relative mb-6">
                            <div class="w-20 h-20 bg-gradient-to-r from-amber-400 to-orange-500 rounded-full mx-auto flex items-center justify-center group-hover:shadow-2xl group-hover:shadow-amber-500/25 transition-all">
                                <i class="fas fa-user text-slate-900 text-2xl"></i>
                            </div>
                            <div class="absolute -bottom-2 -right-2 w-6 h-6 bg-green-400 rounded-full border-2 border-slate-800"></div>
                        </div>
                        <h3 class="text-xl font-semibold mb-3 text-white group-hover:text-primary transition-colors">{{ $barber->name }}</h3>
                        <p class="text-slate-400 mb-3 leading-relaxed">{{ $barber->specialties }}</p>
                        <div class="flex items-center justify-center space-x-2 text-slate-500">
                            <i class="fas fa-phone text-xs"></i>
                            <span class="text-sm">{{ $barber->phone }}</span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="flex justify-end mt-8">
                <button class="gradient-primary text-slate-900 px-8 py-3 rounded-xl font-semibold hover:shadow-lg transition-all transform hover:scale-105 disabled:opacity-50 disabled:transform-none" onclick="nextStep(1)" disabled id="next-1">
                    Continue <i class="fas fa-arrow-right ml-2"></i>
                </button>
            </div>
        </div>

        <!-- Step 2: Select Services -->
        <div class="step bg-white rounded-lg shadow-lg p-8 mb-6 hidden" id="step-2">
            <h2 class="text-2xl font-bold mb-6">Choose Services</h2>
            <div class="grid md:grid-cols-2 gap-6">
                @foreach($services as $service)
                <div class="service-item border rounded-lg p-4">
                    <label class="flex items-start cursor-pointer">
                        <input type="checkbox" name="services[]" value="{{ $service->id }}" 
                               data-duration="{{ $service->duration_minutes }}" 
                               data-price="{{ $service->price }}" class="mt-1 mr-3">
                        <div class="flex-1">
                            <h3 class="font-semibold text-lg">{{ $service->name }}</h3>
                            <p class="text-gray-600 text-sm mb-2">{{ $service->description }}</p>
                            <div class="flex justify-between items-center">
                                <span class="text-blue-600 font-bold text-lg">${{ $service->price }}</span>
                                <span class="text-gray-500 text-sm">{{ $service->duration_minutes }} min</span>
                            </div>
                        </div>
                    </label>
                </div>
                @endforeach
            </div>
            <div class="bg-gray-50 rounded-lg p-4 mt-6 hidden" id="service-summary">
                <div class="flex justify-between items-center">
                    <div>
                        <span class="text-gray-600">Total Duration: </span>
                        <span class="font-semibold" id="total-duration">0</span> minutes
                    </div>
                    <div>
                        <span class="text-gray-600">Total Price: </span>
                        <span class="font-bold text-blue-600 text-xl">$<span id="total-price">0</span></span>
                    </div>
                </div>
            </div>
            <div class="flex justify-between mt-8">
                <button class="bg-gray-500 text-white px-6 py-3 rounded-lg hover:bg-gray-600" onclick="prevStep(2)">Back</button>
                <button class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 disabled:opacity-50" onclick="nextStep(2)" disabled id="next-2">Next</button>
            </div>
        </div>

        <!-- Step 3: Select Date & Time -->
        <div class="step bg-white rounded-lg shadow-lg p-8 mb-6 hidden" id="step-3">
            <h2 class="text-2xl font-bold mb-6">Choose Date & Time</h2>
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Select Date:</label>
                <input type="date" id="appointment-date" min="{{ date('Y-m-d') }}" class="border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div id="time-slots-container" class="hidden">
                <h3 class="text-lg font-semibold mb-4">Available Time Slots:</h3>
                <div class="grid grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3" id="time-slots"></div>
            </div>
            <div class="flex justify-between mt-8">
                <button class="bg-gray-500 text-white px-6 py-3 rounded-lg hover:bg-gray-600" onclick="prevStep(3)">Back</button>
                <button class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 disabled:opacity-50" onclick="nextStep(3)" disabled id="next-3">Next</button>
            </div>
        </div>

        <!-- Step 4: Customer Details -->
        <div class="step bg-white rounded-lg shadow-lg p-8 mb-6 hidden" id="step-4">
            <h2 class="text-2xl font-bold mb-6">Your Details</h2>
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                    <input type="text" id="customer-name" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                    <input type="tel" id="customer-phone" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                    <input type="email" id="customer-email" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Notes (Optional)</label>
                    <textarea id="notes" rows="3" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                </div>
            </div>
            <div class="flex justify-between mt-8">
                <button class="bg-gray-500 text-white px-6 py-3 rounded-lg hover:bg-gray-600" onclick="prevStep(4)">Back</button>
                <button class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 disabled:opacity-50" onclick="nextStep(4)" disabled id="next-4">Review</button>
            </div>
        </div>

        <!-- Step 5: Confirmation -->
        <div class="step bg-white rounded-lg shadow-lg p-8 mb-6 hidden" id="step-5">
            <h2 class="text-2xl font-bold mb-6">Confirm Your Appointment</h2>
            <div class="bg-gray-50 rounded-lg p-6" id="final-summary"></div>
            <div class="flex justify-between mt-8">
                <button class="bg-gray-500 text-white px-6 py-3 rounded-lg hover:bg-gray-600" onclick="prevStep(5)">Back</button>
                <button class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700" onclick="bookAppointment()">Confirm Booking</button>
            </div>
        </div>
    </div>

    <script>
        let currentStep = 1;
        let selectedBarber = null;
        let selectedServices = [];
        let selectedDate = null;
        let selectedTime = null;
        let totalDuration = 0;
        let totalPrice = 0;

        // Step navigation
        function nextStep(step) {
            document.getElementById('step-' + step).classList.add('hidden');
            document.getElementById('step-' + (step + 1)).classList.remove('hidden');
            updateProgress(step + 1);
            currentStep = step + 1;
            
            if (step === 4) {
                showFinalSummary();
            }
        }

        function prevStep(step) {
            document.getElementById('step-' + step).classList.add('hidden');
            document.getElementById('step-' + (step - 1)).classList.remove('hidden');
            updateProgress(step - 1);
            currentStep = step - 1;
        }

        function updateProgress(step) {
            for (let i = 1; i <= 5; i++) {
                const indicator = document.getElementById('step-' + i + '-indicator');
                const progress = document.getElementById('progress-' + i);
                
                if (i <= step) {
                    indicator.classList.remove('bg-slate-700', 'text-slate-400');
                    indicator.classList.add('gradient-primary', 'text-slate-900', 'shadow-lg');
                    indicator.nextElementSibling.classList.remove('text-slate-400');
                    indicator.nextElementSibling.classList.add('text-primary');
                } else {
                    indicator.classList.remove('gradient-primary', 'text-slate-900', 'shadow-lg');
                    indicator.classList.add('bg-slate-700', 'text-slate-400');
                    indicator.nextElementSibling.classList.remove('text-primary');
                    indicator.nextElementSibling.classList.add('text-slate-400');
                }
                
                if (progress && i < step) {
                    progress.classList.remove('bg-slate-700');
                    progress.classList.add('gradient-primary');
                } else if (progress) {
                    progress.classList.remove('gradient-primary');
                    progress.classList.add('bg-slate-700');
                }
            }
        }

        // Barber selection
        document.querySelectorAll('.barber-card').forEach(card => {
            card.addEventListener('click', function() {
                document.querySelectorAll('.barber-card').forEach(c => {
                    c.classList.remove('border-primary', 'bg-primary/10');
                    c.classList.add('border-slate-700');
                });
                this.classList.remove('border-slate-700');
                this.classList.add('border-primary', 'bg-primary/10');
                selectedBarber = this.dataset.barberId;
                document.getElementById('next-1').disabled = false;
            });
        });

        // Service selection
        document.querySelectorAll('input[name="services[]"]').forEach(checkbox => {
            checkbox.addEventListener('change', updateServiceSummary);
        });

        function updateServiceSummary() {
            selectedServices = [];
            totalDuration = 0;
            totalPrice = 0;

            document.querySelectorAll('input[name="services[]"]:checked').forEach(checkbox => {
                selectedServices.push(checkbox.value);
                totalDuration += parseInt(checkbox.dataset.duration);
                totalPrice += parseFloat(checkbox.dataset.price);
            });

            if (selectedServices.length > 0) {
                document.getElementById('service-summary').classList.remove('hidden');
                document.getElementById('total-duration').textContent = totalDuration;
                document.getElementById('total-price').textContent = totalPrice.toFixed(2);
                document.getElementById('next-2').disabled = false;
            } else {
                document.getElementById('service-summary').classList.add('hidden');
                document.getElementById('next-2').disabled = true;
            }
        }

        // Date selection
        document.getElementById('appointment-date').addEventListener('change', function() {
            selectedDate = this.value;
            if (selectedDate) {
                loadAvailableSlots();
            }
        });

        function loadAvailableSlots() {
            fetch('/available-slots?' + new URLSearchParams({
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
                        const slotDiv = document.createElement('div');
                        slotDiv.className = 'time-slot bg-white border-2 border-gray-200 rounded-lg p-3 text-center cursor-pointer hover:border-blue-500 transition';
                        slotDiv.textContent = slot;
                        slotDiv.addEventListener('click', function() {
                            document.querySelectorAll('.time-slot').forEach(s => {
                                s.classList.remove('border-blue-500', 'bg-blue-50');
                                s.classList.add('border-gray-200');
                            });
                            this.classList.remove('border-gray-200');
                            this.classList.add('border-blue-500', 'bg-blue-50');
                            selectedTime = slot;
                            document.getElementById('next-3').disabled = false;
                        });
                        container.appendChild(slotDiv);
                    });
                    document.getElementById('time-slots-container').classList.remove('hidden');
                } else {
                    container.innerHTML = '<p class="col-span-full text-center text-gray-500">No available slots for this date.</p>';
                    document.getElementById('time-slots-container').classList.remove('hidden');
                }
            });
        }

        // Customer details validation
        document.querySelectorAll('#customer-name, #customer-phone, #customer-email').forEach(input => {
            input.addEventListener('input', validateCustomerDetails);
        });

        function validateCustomerDetails() {
            const name = document.getElementById('customer-name').value;
            const phone = document.getElementById('customer-phone').value;
            const email = document.getElementById('customer-email').value;
            
            document.getElementById('next-4').disabled = !(name && phone && email);
        }

        function showFinalSummary() {
            const barberName = document.querySelector('.barber-card.bg-blue-50 h3').textContent;
            const serviceNames = Array.from(document.querySelectorAll('input[name="services[]"]:checked')).map(cb => 
                cb.closest('.service-item').querySelector('h3').textContent
            );
            
            const summary = `
                <div class="space-y-4">
                    <div><strong>Barber:</strong> ${barberName}</div>
                    <div><strong>Services:</strong> ${serviceNames.join(', ')}</div>
                    <div><strong>Date:</strong> ${new Date(selectedDate).toLocaleDateString()}</div>
                    <div><strong>Time:</strong> ${selectedTime}</div>
                    <div><strong>Duration:</strong> ${totalDuration} minutes</div>
                    <div><strong>Customer:</strong> ${document.getElementById('customer-name').value}</div>
                    <div><strong>Phone:</strong> ${document.getElementById('customer-phone').value}</div>
                    <div><strong>Email:</strong> ${document.getElementById('customer-email').value}</div>
                    <div class="text-xl font-bold text-blue-600"><strong>Total: $${totalPrice.toFixed(2)}</strong></div>
                </div>
            `;
            document.getElementById('final-summary').innerHTML = summary;
        }

        function bookAppointment() {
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

            fetch('/appointments', {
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
                    alert('Appointment booked successfully!');
                    window.location.href = '/';
                } else {
                    alert('Error booking appointment. Please try again.');
                }
            });
        }
    </script>
</body>
</html>