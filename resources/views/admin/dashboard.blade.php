<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Barbershop</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; }
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        .header { background: white; padding: 20px; border-radius: 10px; margin-bottom: 20px; }
        .appointments-table { background: white; padding: 20px; border-radius: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f8f9fa; font-weight: bold; }
        .status { padding: 4px 8px; border-radius: 4px; font-size: 12px; }
        .status.confirmed { background: #d4edda; color: #155724; }
        .status.pending { background: #fff3cd; color: #856404; }
        .status.cancelled { background: #f8d7da; color: #721c24; }
        .nav-links { margin-bottom: 20px; }
        .nav-links a { padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px; margin-right: 10px; }
        .nav-links a:hover { background: #0056b3; }
    </style>
</head>
<body>
    <div class="container">
        <div class="nav-links">
            <a href="/">Book Appointment</a>
            <a href="/admin">Admin Dashboard</a>
        </div>
        
        <div class="header">
            <h1>Admin Dashboard</h1>
            <p>Manage appointments and view booking statistics</p>
        </div>

        <div class="appointments-table">
            <h2>Recent Appointments</h2>
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Customer</th>
                        <th>Barber</th>
                        <th>Services</th>
                        <th>Duration</th>
                        <th>Price</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($appointments as $appointment)
                    <tr>
                        <td>{{ $appointment->appointment_date->format('M d, Y') }}</td>
                        <td>{{ $appointment->start_time }} - {{ $appointment->end_time }}</td>
                        <td>
                            <strong>{{ $appointment->customer_name }}</strong><br>
                            <small>{{ $appointment->customer_phone }}</small><br>
                            <small>{{ $appointment->customer_email }}</small>
                        </td>
                        <td>{{ $appointment->barber->name }}</td>
                        <td>
                            @foreach($appointment->services as $service)
                                {{ $service->name }}@if(!$loop->last), @endif
                            @endforeach
                        </td>
                        <td>{{ $appointment->total_duration }} min</td>
                        <td>${{ $appointment->total_price }}</td>
                        <td><span class="status {{ $appointment->status }}">{{ ucfirst($appointment->status) }}</span></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 40px;">No appointments found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>