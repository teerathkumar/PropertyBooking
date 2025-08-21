# 🏠 Mini Property Booking Platform

A full-stack property booking platform built with Laravel 11 (API) and React.js, featuring role-based access control for guests and admins.

## ✨ Features

- **Role-based Access Control**: Separate interfaces for guests and admins
- **Property Management**: Browse, search, and filter properties
- **Booking System**: Make reservations with date validation
- **Admin Dashboard**: Manage properties, availability, and bookings
- **Responsive Design**: Modern UI built with Tailwind CSS
- **Authentication**: Secure API with Laravel Sanctum

## 🏗️ Architecture

- **Backend**: Laravel 11 API with Sanctum authentication
- **Frontend**: React.js with React Router and Axios
- **Database**: MySQL with proper relationships and constraints
- **Styling**: Tailwind CSS for responsive design

## 🚀 Quick Start

### Prerequisites

- PHP 8.2+
- Composer
- Node.js 18+
- MySQL 8.0+
- WAMP/XAMPP (Windows) or similar

### Backend Setup (Laravel)

1. **Navigate to backend directory:**
   ```bash
   cd backend
   ```

2. **Install dependencies:**
   ```bash
   composer install
   ```

3. **Environment setup:**
   ```bash
   # Copy the sample environment file
   cp env-sample.txt .env
   
   # Generate application key
   php artisan key:generate
   ```

4. **Configure database in `.env`:**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=property_booking
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Run migrations and seeders:**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

6. **Start the server:**
   ```bash
   php artisan serve
   ```

   Backend will be available at: `http://localhost:8000`

### Frontend Setup (React)

1. **Navigate to frontend directory:**
   ```bash
   cd frontend
   ```

2. **Install dependencies:**
   ```bash
   npm install
   ```

3. **Install additional required packages:**
   ```bash
   npm install react-router-dom axios react-hook-form react-icons date-fns clsx
   npm install -D tailwindcss autoprefixer postcss
   ```

4. **Initialize Tailwind CSS:**
   ```bash
   npx tailwindcss init -p
   ```

5. **Configure Tailwind CSS** - Update `tailwind.config.js`:
   ```js
   /** @type {import('tailwindcss').Config} */
   module.exports = {
     content: [
       "./src/**/*.{js,jsx,ts,tsx}",
     ],
     theme: {
       extend: {},
     },
     plugins: [],
   }
   ```

6. **Add Tailwind directives** to `src/index.css`:
   ```css
   @tailwind base;
   @tailwind components;
   @tailwind utilities;
   ```

7. **Start the development server:**
   ```bash
   npm start
   ```

   Frontend will be available at: `http://localhost:3000`

## 🔐 Demo Accounts

After running the seeders, you'll have these demo accounts:

- **Admin User:**
  - Email: `admin@example.com`
  - Password: `password`
  - Role: Admin (can manage properties and bookings)

- **Guest User:**
  - Email: `guest@example.com`
  - Password: `password`
  - Role: Guest (can browse and book properties)

## 📱 API Endpoints

### Public Routes
- `GET /api/properties` - List properties with filters
- `GET /api/properties/{id}` - Get property details
- `POST /api/register` - User registration
- `POST /api/login` - User authentication

### Protected Routes (Guest)
- `POST /api/bookings` - Create a booking
- `GET /api/bookings/user` - Get user's bookings

### Protected Routes (Admin)
- `POST /api/properties` - Create property
- `PUT /api/properties/{id}` - Update property
- `DELETE /api/properties/{id}` - Delete property
- `POST /api/properties/{id}/availability` - Add availability
- `GET /api/bookings` - Get all bookings
- `PUT /api/bookings/{id}/status` - Update booking status

## 🏠 Frontend Pages

### Guest Pages
- **Home** (`/`) - Browse properties with filters
- **Property Details** (`/properties/:id`) - View property and make bookings
- **My Bookings** (`/bookings`) - View user's booking history

### Admin Pages
- **Admin Dashboard** (`/admin`) - Overview and statistics
- **Manage Properties** (`/admin/properties`) - CRUD operations for properties
- **Manage Availability** (`/admin/availability`) - Set property availability dates
- **Manage Bookings** (`/admin/bookings`) - View and manage all bookings

## 🗄️ Database Schema

### Tables
- **users** - User accounts with roles (admin/guest)
- **properties** - Property listings with details
- **availabilities** - Available dates for properties
- **bookings** - User reservations with status

### Key Relationships
- User hasMany Bookings
- Property hasMany Availabilities and Bookings
- Booking belongsTo User and Property

## 🔧 Configuration

### CORS Setup
The backend is configured to allow requests from `localhost:3000` for development.

### Sanctum Configuration
- Stateful domains: `localhost:3000`, `127.0.0.1:3000`
- Session domain: `localhost`

## 🚀 Deployment

### Backend
1. Set `APP_ENV=production` in `.env`
2. Configure production database
3. Set up proper CORS domains
4. Use production web server (Nginx/Apache)

### Frontend
1. Build production bundle: `npm run build`
2. Deploy `build` folder to web server
3. Update API base URL for production

## 🐛 Troubleshooting

### Common Issues

1. **CORS Errors**: Ensure backend CORS is properly configured
2. **Database Connection**: Check MySQL service and credentials
3. **Migration Errors**: Ensure database exists and user has proper permissions
4. **Frontend Build Errors**: Clear `node_modules` and reinstall

### Logs
- Backend logs: `storage/logs/laravel.log`
- Frontend errors: Browser console

## 📝 Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## 📄 License

This project is open-sourced software licensed under the [MIT license](LICENSE).

## 🤝 Support

For support and questions:
- Check the troubleshooting section
- Review Laravel and React documentation
- Open an issue on GitHub
