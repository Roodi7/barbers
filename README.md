# 💈 Elite Barbershop Management System

A comprehensive Arabic RTL barbershop management system built with Laravel, featuring appointment booking, customer management, and admin dashboard.

## ✨ Features

### 🎯 Core Features
- **Arabic RTL Interface** - Complete Arabic localization with proper RTL layout
- **Appointment Booking System** - Online booking with time slot management
- **Customer Management** - Track customer information and booking history
- **Barber Management** - Manage barber profiles, schedules, and specialties
- **Service Management** - Configure services, pricing, and duration
- **Admin Dashboard** - Comprehensive analytics and management tools

### 📱 User Experience
- **Responsive Design** - Mobile-first approach with bottom navigation
- **Real-time Availability** - Dynamic time slot checking
- **Booking Status Management** - Pending, confirmed, completed, cancelled states
- **Professional Landing Page** - Modern design with gallery and contact info

### ⚙️ Admin Features
- **Settings Management** - Site configuration and booking system toggle
- **Reports & Analytics** - Revenue tracking and appointment statistics
- **Customer Database** - Searchable customer records
- **Appointment Management** - Create, update, and manage all bookings

## 🚀 Installation

### Prerequisites
- PHP 8.1+
- Composer
- MySQL/MariaDB
- Node.js & NPM

### Setup Steps

1. **Clone Repository**
```bash
git clone https://github.com/Roodi7/barbers.git
cd barbers
```

2. **Install Dependencies**
```bash
composer install
npm install
```

3. **Environment Configuration**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Database Setup**
```bash
# Configure database in .env file
php artisan migrate
php artisan db:seed
```

5. **Build Assets**
```bash
npm run build
```

6. **Start Development Server**
```bash
php artisan serve
```

## 📋 Default Credentials

**Admin Account:**
- Email: `admin@admin.com`
- Password: `admin`

## 🛠️ Tech Stack

- **Backend:** Laravel 10
- **Frontend:** Blade Templates, Tailwind CSS
- **Database:** MySQL
- **Icons:** Font Awesome
- **Fonts:** Cairo (Arabic)

## 📱 Screenshots

### Landing Page
Modern Arabic landing page with services showcase and booking integration.

### Booking System
Step-by-step booking process with real-time availability checking.

### Admin Dashboard
Comprehensive management interface with analytics and reports.

## 🌟 Key Highlights

- **100% Arabic RTL** - Complete localization for Arabic-speaking markets
- **Mobile Responsive** - Bottom navigation bar for mobile users
- **Real-time Booking** - Dynamic slot availability with status indicators
- **Professional Design** - Modern UI with gradient effects and glassmorphism
- **Booking Control** - Admin can enable/disable booking system
- **Customer Friendly** - Intuitive booking flow with clear status updates

## 📁 Project Structure

```
├── app/
│   ├── Http/Controllers/     # Application controllers
│   ├── Models/              # Eloquent models
│   └── ...
├── database/
│   ├── migrations/          # Database migrations
│   └── seeders/            # Database seeders
├── resources/
│   ├── views/              # Blade templates
│   └── css/                # Stylesheets
└── routes/
    └── web.php             # Web routes
```

## 🤝 Contributing

1. Fork the repository
2. Create feature branch (`git checkout -b feature/NewFeature`)
3. Commit changes (`git commit -m 'Add NewFeature'`)
4. Push to branch (`git push origin feature/NewFeature`)
5. Open Pull Request

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 👨‍💻 Developer

- ✉️ Email: roodialali@gmail.com

---

⭐ **Star this repository if you find it helpful!**