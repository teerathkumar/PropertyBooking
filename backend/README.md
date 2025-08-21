# Anser Property Booking Platform

A modern, full-stack property booking system built with Laravel 11 backend and React frontend.

## 🚀 Features

### **Core Functionality**
- **User Authentication & Authorization** - Register, login, logout with role-based access (admin/guest)
- **Property Management** - CRUD operations for properties with amenities and images
- **Booking System** - Create, view, and manage property bookings
- **Availability Management** - Year-round availability with conflict detection
- **Admin Dashboard** - Comprehensive admin panel for property and booking management

### **Advanced Features**
- **Laravel Queues** - Asynchronous email notifications for booking confirmations
- **Real-time Validation** - Date conflict detection and availability checking
- **Pagination** - Efficient data loading for large datasets
- **CORS Support** - Cross-origin resource sharing for frontend integration
- **API Documentation** - Complete Swagger/OpenAPI documentation

### **Email System**
- **Automated Notifications** - Booking confirmation emails sent via queues
- **Professional Templates** - Beautiful HTML email templates with booking details
- **Retry Logic** - Failed emails are automatically retried (3 attempts)
- **Error Handling** - Comprehensive logging for failed email jobs

## 🏗️ Architecture

### **Backend (Laravel 11)**
- **Framework**: Laravel 11 with PHP 8.2+
- **Database**: MySQL with Eloquent ORM
- **Authentication**: Laravel Sanctum for API tokens
- **Queues**: Database-driven job queues for background processing
- **Testing**: PHPUnit with 44 comprehensive tests

### **Frontend (React)**
- **Framework**: React 18 with Create React App
- **Routing**: React Router DOM with protected routes
- **Styling**: Tailwind CSS for modern, responsive design
- **State Management**: React Context API for authentication
- **HTTP Client**: Axios with interceptors for API communication

## 📋 Requirements

### **System Requirements**
- PHP 8.2 or higher
- MySQL 8.0 or higher
- Node.js 18+ and npm
- Composer
- WAMP/XAMPP (Windows) or equivalent

### **PHP Extensions**
- BCMath PHP Extension
- Ctype PHP Extension
- JSON PHP Extension
- Mbstring PHP Extension
- OpenSSL PHP Extension
- PDO PHP Extension
- Tokenizer PHP Extension
- XML PHP Extension

## 🚀 Installation

### **1. Clone the Repository**
```bash
git clone <repository-url>
cd Anser
```

### **2. Backend Setup**
```bash
cd backend

# Install dependencies
composer install

# Copy environment file
cp env-sample.txt .env

# Configure database in .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=property_booking
DB_USERNAME=root
DB_PASSWORD=

# Generate application key
php artisan key:generate

# Run migrations
php artisan migrate:fresh

# Seed database with sample data
php artisan db:seed

# Start the server
php artisan serve
```

### **3. Frontend Setup**
```bash
cd frontend

# Install dependencies
npm install

# Start development server
npm start
```

### **4. Queue Worker Setup**
```bash
# In a new terminal, start the queue worker
cd backend
php artisan queue:work
```

## 🗄️ Database Structure

### **Tables**
- **users** - User accounts with roles (admin/guest)
- **properties** - Property listings with details
- **bookings** - Property reservations
- **availabilities** - Custom availability periods
- **personal_access_tokens** - API authentication tokens
- **jobs** - Queue job storage
- **failed_jobs** - Failed job tracking

### **Key Relationships**
- Users have many Bookings
- Properties have many Bookings and Availabilities
- Bookings belong to Users and Properties

## 🔌 API Endpoints

### **Authentication**
- `POST /api/register` - User registration
- `POST /api/login` - User login
- `POST /api/logout` - User logout
- `GET /api/user` - Get user info

### **Properties**
- `GET /api/properties` - List properties with filters
- `GET /api/properties/{id}` - Get property details
- `POST /api/properties` - Create property (admin)
- `PUT /api/properties/{id}` - Update property (admin)
- `DELETE /api/properties/{id}` - Delete property (admin)
- `POST /api/properties/{id}/availability` - Add availability (admin)

### **Bookings**
- `GET /api/bookings` - List all bookings (admin)
- `GET /api/bookings/user` - Get user bookings
- `POST /api/bookings` - Create booking
- `PUT /api/bookings/{id}/status` - Update booking status (admin)

## 🧪 Testing

### **Running Tests**
```bash
# All tests
php artisan test

# Specific test categories
php artisan test --filter=PropertyAvailabilityTest
php artisan test --filter=BookingServiceTest
php artisan test --filter=EmailJobTest
php artisan test --filter=BookingApiTest
```

### **Test Coverage**
- **44 comprehensive tests** covering all major functionality
- **Property availability logic** - Edge cases and conflict detection
- **Service layer testing** - Business logic validation
- **Email system testing** - Queue jobs and template rendering
- **API endpoint testing** - Authentication, validation, and CRUD operations

### **Test Factories**
- **PropertyFactory** - Realistic property data
- **UserFactory** - Users with different roles
- **BookingFactory** - Bookings with various statuses

## 📧 Email System

### **Queue Configuration**
```bash
# Queue driver (default: database)
QUEUE_CONNECTION=database

# Mail configuration
MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025
```

### **Email Templates**
- **Location**: `resources/views/emails/booking-confirmation.blade.php`
- **Features**: Responsive design, booking details, property information
- **Styling**: Professional CSS with Tailwind-inspired design

### **Job Configuration**
- **Timeout**: 60 seconds
- **Retries**: 3 attempts
- **Error Handling**: Automatic logging of failed jobs

## 🔐 Security Features

### **Authentication**
- Laravel Sanctum for secure API tokens
- Role-based access control (admin/guest)
- Protected routes and middleware

### **Validation**
- Comprehensive input validation
- SQL injection protection via Eloquent ORM
- XSS protection in email templates

### **CORS Configuration**
- Configured for frontend integration
- Secure cross-origin requests

## 📚 API Documentation

### **Swagger/OpenAPI**
- **URL**: `http://localhost:8000/api/documentation`
- **Features**: Interactive API testing, parameter documentation, examples
- **Coverage**: All endpoints with request/response schemas

### **Documentation Features**
- Parameter validation rules
- Request body examples
- Response schemas
- Authentication requirements
- Interactive testing interface

## 🚀 Deployment

### **Production Considerations**
- Set `APP_ENV=production`
- Configure production database
- Set up production mail service
- Configure queue workers
- Set up proper CORS origins

### **Queue Workers**
```bash
# Production queue worker
php artisan queue:work --daemon

# Monitor failed jobs
php artisan queue:failed
```

## 🛠️ Development

### **Code Quality**
- PSR-12 coding standards
- Comprehensive test coverage
- Service layer architecture
- Repository pattern implementation

### **File Structure**
```
backend/
├── app/
│   ├── Http/Controllers/Api/    # API controllers
│   ├── Models/                  # Eloquent models
│   ├── Services/                # Business logic
│   ├── Jobs/                    # Queue jobs
│   └── Mail/                    # Email classes
├── database/
│   ├── factories/               # Test factories
│   ├── migrations/              # Database schema
│   └── seeders/                 # Sample data
├── resources/
│   └── views/emails/            # Email templates
└── tests/                       # Test suite
```

## 🤝 Contributing

### **Development Workflow**
1. Create feature branch
2. Implement changes with tests
3. Ensure all tests pass
4. Submit pull request

### **Testing Requirements**
- All new features must include tests
- Maintain test coverage above 90%
- Follow existing test patterns

## 📝 License

This project is proprietary software. All rights reserved.

## 🆘 Support

For technical support or questions:
- Check the API documentation
- Review test cases for examples
- Check the Laravel and React documentation

---

**Built with ❤️ using Laravel 11 and React 18**
