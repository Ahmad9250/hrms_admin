# HRMS Admin - Human Resource Management System

A comprehensive, modern HRMS built with Laravel 12, React, and Tailwind CSS.

## 🚀 Features

- **Employee Management** - Complete CRUD operations for employee profiles
- **Department & Designation Management** - Organize your workforce structure
- **Attendance System** - Track employee check-ins, check-outs with geolocation
- **Leave Management** - Handle leave applications with approval workflows
- **Payroll Management** - Generate payslips and manage compensation
- **Role-Based Access Control** - Admin, HR Manager, and Employee roles
- **Interactive Dashboard** - Real-time analytics and KPI charts
- **Real-time Notifications** - WebSocket-powered live updates
- **Responsive Design** - Works perfectly on all devices

## 🛠️ Tech Stack

- **Backend**: Laravel 12, PHP 8.4, MySQL 8
- **Frontend**: React 18, Vite, Tailwind CSS v4
- **Authentication**: Laravel Sanctum
- **Permissions**: Spatie Laravel Permission
- **Real-time**: Laravel WebSockets, Pusher
- **Charts**: ApexCharts
- **UI Components**: Headless UI, Heroicons

## ⚡ Quick Start

### Prerequisites

- PHP 8.4+
- Node.js 18+
- MySQL 8.0+
- Redis (optional, for queues)
- Composer

### Installation

1. **Clone the repository**

   ```bash
   git clone <repository-url>
   cd hrms-admin
   ```

2. **Install PHP dependencies**

   ```bash
   composer install
   ```

3. **Install Node.js dependencies**

   ```bash
   npm install
   ```

4. **Environment setup**

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Database setup**

   ```bash
   # Configure your database in .env file
   DB_DATABASE=hrms_admin
   DB_USERNAME=your_username
   DB_PASSWORD=your_password

   # Run migrations and seeders
   php artisan migrate --seed
   ```

6. **Start development servers**

   ```bash
   # Terminal 1: Laravel backend
   php artisan serve

   # Terminal 2: Vite frontend
   npm run dev
   ```

7. **Access the application**
   - Frontend: http://localhost:8000
   - API: http://localhost:8000/api

## 👤 Default Login Credentials

| Role       | Email             | Password |
| ---------- | ----------------- | -------- |
| Admin      | admin@hrms.com    | password |
| HR Manager | hr@hrms.com       | password |
| Employee   | john.doe@hrms.com | password |

## 📊 Database Schema

### Core Tables

- `users` - User authentication and basic info
- `employees` - Detailed employee profiles
- `departments` - Company departments
- `designations` - Job roles and responsibilities
- `attendance` - Check-in/out records
- `leaves` - Leave applications and approvals
- `payrolls` - Salary and payslip data

### Permission Tables (Spatie)

- `roles` - User roles (admin, hr, employee)
- `permissions` - Granular permissions
- `model_has_roles` - User-role assignments
- `role_has_permissions` - Role-permission mappings

## 🔧 API Endpoints

### Authentication

- `POST /api/login` - User login
- `POST /api/logout` - User logout
- `GET /api/me` - Get current user

### Employees

- `GET /api/employees` - List employees
- `POST /api/employees` - Create employee
- `GET /api/employees/{id}` - Get employee details
- `PUT /api/employees/{id}` - Update employee
- `DELETE /api/employees/{id}` - Delete employee

### Dashboard

- `GET /api/dashboard/stats` - Get dashboard statistics
- `GET /api/dashboard/charts` - Get chart data

## 🐳 Docker Setup

```bash
# Build and start containers
docker-compose up -d

# Run migrations in container
docker-compose exec app php artisan migrate --seed
```

## 🔒 Security Features

- **CSRF Protection** - Built-in Laravel CSRF protection
- **Rate Limiting** - API rate limiting to prevent abuse
- **Data Encryption** - Sensitive data encrypted at rest
- **Role-Based Access** - Granular permission system
- **XSS Protection** - Input sanitization and validation
- **Secure Headers** - Security headers for browser protection

## 📱 Responsive Design

The application is fully responsive and works seamlessly on:

- 📱 Mobile devices (320px+)
- 📱 Tablets (768px+)
- 💻 Desktops (1024px+)
- 🖥️ Large screens (1440px+)

## 🎨 UI/UX Features

- **Dark Mode** - Toggle between light and dark themes
- **Smooth Animations** - CSS animations for better UX
- **Loading States** - Skeleton loaders and spinners
- **Toast Notifications** - Real-time feedback messages
- **Modal Dialogs** - Accessible modal components
- **Form Validation** - Client and server-side validation

## 🚀 Performance Optimizations

- **Code Splitting** - Lazy-loaded React components
- **Image Optimization** - Compressed and responsive images
- **Caching** - Redis caching for API responses
- **Database Indexing** - Optimized database queries
- **Asset Bundling** - Vite for fast builds

## 🧪 Testing

```bash
# Run PHP tests
php artisan test

# Run with coverage
php artisan test --coverage

# Run frontend tests
npm run test
```

## 📦 Building for Production

```bash
# Build frontend assets
npm run build

# Optimize Laravel
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## 📄 License

This project is licensed under the MIT License - see the [LICENSE.md](LICENSE.md) file for details.

## 🆘 Support

For support, please contact:

- Email: support@hrms.com
- Documentation: [docs.hrms.com](https://docs.hrms.com)
- Issues: [GitHub Issues](https://github.com/your-repo/issues)

## 🔄 Version History

- **v1.0.0** - Initial release with core HRMS features
- **v1.1.0** - Added real-time notifications
- **v1.2.0** - Enhanced dashboard analytics
- **v1.3.0** - Mobile app support

---

Made with ❤️ by the HRMS Team
