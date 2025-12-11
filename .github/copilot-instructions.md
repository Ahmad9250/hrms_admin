# HRMS Laravel Project Instructions

This is a comprehensive Human Resource Management System built with:

- Laravel 12 (PHP 8.4)
- MySQL 8
- React + Vite frontend
- Tailwind CSS v4
- Redis + Horizon for queues
- Laravel Sanctum for API authentication
- Real-time features with WebSockets

## Key Modules

- Authentication & RBAC (Admin, HR Manager, Employee)
- Employee Management
- Departments & Designations
- Attendance System (with geolocation)
- Leave Management
- Payroll & Payslips
- Interactive Dashboard
- Notifications & Activity Logs

## Development Guidelines

- Follow PSR-12 coding standards
- Use Eloquent relationships and proper database indexing
- Implement comprehensive security (CSRF, XSS protection, rate limiting)
- Use middleware for role-based access control
- Encrypt sensitive data (bank details, national ID)
- Maintain audit logs for all CRUD operations
