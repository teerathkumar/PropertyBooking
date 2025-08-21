# 🚀 Property Booking Platform - Setup Guide

## Backend Setup (Laravel 11)

### 1. Install Dependencies
```bash
cd backend
composer install
```

### 2. Environment Configuration
```bash
# Copy environment file
cp env-sample.txt .env

# Generate app key
php artisan key:generate
```

### 3. Database Setup
- Create MySQL database: `property_booking`
- Update `.env` with your database credentials
- Run migrations: `php artisan migrate`
- Seed database: `php artisan db:seed`

### 4. Start Server
```bash
php artisan serve
```

## Frontend Setup (React)

### 1. Install Dependencies
```bash
cd frontend
npm install
npm install react-router-dom axios react-hook-form react-icons date-fns clsx
npm install -D tailwindcss autoprefixer postcss
```

### 2. Configure Tailwind
```bash
npx tailwindcss init -p
```

### 3. Update tailwind.config.js
```js
module.exports = {
  content: ["./src/**/*.{js,jsx,ts,tsx}"],
  theme: { extend: {} },
  plugins: [],
}
```

### 4. Add Tailwind to index.css
```css
@tailwind base;
@tailwind components;
@tailwind utilities;
```

### 5. Start Development Server
```bash
npm start
```

## Demo Accounts

- **Admin**: admin@example.com / password
- **Guest**: guest@example.com / password

## API Endpoints

- Backend: http://localhost:8000/api
- Frontend: http://localhost:3000

## Features

✅ User Authentication (Guest/Admin)  
✅ Property Browsing & Filtering  
✅ Booking System  
✅ Admin Dashboard  
✅ Property Management  
✅ Availability Management  
✅ Responsive Design  
✅ Role-based Access Control

