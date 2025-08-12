# Complete Barbershop Management System

## 🚀 Features

### ✅ **Landing Page**
- Modern, responsive design with Tailwind CSS
- Hero section with call-to-action
- Services showcase
- Barber profiles
- Contact information

### ✅ **Authentication System**
- Laravel Breeze integration
- Admin-only access control
- Secure login/logout

### ✅ **Admin Dashboard**
- Real-time statistics (appointments, revenue, barbers)
- Recent appointments overview
- Quick action buttons
- Monthly revenue tracking

### ✅ **Barber Management**
- Add/Edit/Delete barbers
- Working hours configuration
- Specialties management
- Status control (active/inactive)

### ✅ **Service Management**
- Create/Update/Delete services
- Duration and pricing control
- Service descriptions

### ✅ **Appointment System**
- 5-step booking process
- Real-time availability checking
- Service selection with pricing
- Customer information collection
- Appointment confirmation

### ✅ **Customer Management**
- Customer database with visit history
- Total spent tracking
- Contact information management

### ✅ **Reports Section**
- Daily/Monthly statistics
- Barber performance metrics
- Service popularity analysis
- Revenue tracking

## 🛠️ Setup Instructions

### 1. **Database Setup**
```sql
-- Create database in phpMyAdmin or MySQL
CREATE DATABASE barbers;
```

### 2. **Install Dependencies**
```bash
composer install
npm install
```

### 3. **Environment Configuration**
- Copy `.env.example` to `.env`
- Update database credentials:
```
DB_DATABASE=barbers
DB_USERNAME=root
DB_PASSWORD=
```

### 4. **Run Migrations & Seed Data**
```bash
php artisan migrate
php artisan db:seed --class=BarbershopSeeder
```

### 5. **Build Assets**
```bash
npm run build
```

### 6. **Start Development Server**
```bash
php artisan serve
```

## 🔐 **Default Admin Credentials**
- **Email:** admin@barbershop.com
- **Password:** password

## 📱 **URLs**

### Public Pages
- **Landing Page:** http://localhost:8000
- **Book Appointment:** http://localhost:8000/book
- **Login:** http://localhost:8000/login

### Admin Pages (Requires Login)
- **Dashboard:** http://localhost:8000/dashboard
- **Barbers:** http://localhost:8000/barbers
- **Services:** http://localhost:8000/services
- **Customers:** http://localhost:8000/customers
- **Appointments:** http://localhost:8000/appointments
- **Reports:** http://localhost:8000/reports

## 🎨 **Design Features**
- **Tailwind CSS** for modern styling
- **Responsive design** for all devices
- **Interactive components** with smooth transitions
- **Professional color scheme** (Blue/Gray palette)
- **Clean typography** and spacing

## 📊 **Database Structure**

### Tables Created:
1. **users** - Admin authentication
2. **barbers** - Barber profiles and schedules
3. **services** - Available services with pricing
4. **appointments** - Customer bookings
5. **appointment_services** - Many-to-many relationship

### Sample Data Included:
- 1 Admin user
- 2 Sample barbers with different schedules
- 5 Services (haircut, beard trim, shave, styling, fade)

## 🔧 **Key Features**

### Appointment Booking Flow:
1. **Select Barber** - Choose from available barbers
2. **Choose Services** - Multiple service selection with real-time pricing
3. **Pick Date & Time** - Dynamic slot generation based on barber availability
4. **Enter Details** - Customer information form
5. **Confirm Booking** - Final review and confirmation

### Admin Capabilities:
- **Full CRUD** operations for barbers and services
- **Appointment management** with filtering and search
- **Customer insights** with visit history
- **Revenue reports** with charts and analytics
- **Working hours** configuration per barber

## 🚀 **Production Deployment**
1. Set `APP_ENV=production` in `.env`
2. Run `php artisan config:cache`
3. Run `php artisan route:cache`
4. Run `php artisan view:cache`
5. Set proper file permissions
6. Configure web server (Apache/Nginx)

## 📞 **Support**
For any issues or questions, check the Laravel documentation or contact the development team.

---
**Built with Laravel 11, Tailwind CSS, and modern web technologies.**