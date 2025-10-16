# Berflow - Healthcare Management System

[![Laravel](https://img.shields.io/badge/Laravel-12.x-red.svg)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2+-blue.svg)](https://php.net)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

Berflow is a comprehensive healthcare management system built with Laravel 12, designed to streamline healthcare operations for hospitals, doctors, patients, pharmacies, and laboratories. The system provides a unified platform for managing appointments, patient records, billing, communications, and more.

## 🏥 Features

### Core Functionality
- **Multi-role User Management**: Support for Admins, Hospital Owners, Doctors, Patients, Pharmacies, Nurses, and Labs
- **Appointment Management**: Complete appointment scheduling and management system
- **Patient Records**: Comprehensive patient medical history, allergies, vaccines, and treatments
- **Billing & Invoicing**: Advanced billing system with insurance claims and payment processing
- **Communication System**: Real-time messaging and notifications between healthcare providers
- **Lab Integration**: Lab test management and report generation
- **Pharmacy Management**: Prescription management and pharmacy affiliations
- **Google Calendar Integration**: Seamless calendar synchronization
- **Payment Processing**: Integration with Stripe and PayPal for secure payments

### User Roles & Permissions
- **Admin**: System-wide administration and management
- **Hospital Owner**: Hospital management and oversight
- **Doctor**: Patient care, appointments, and medical records
- **Patient**: Personal health records and appointment booking
- **Pharmacy**: Prescription management and medication dispensing
- **Nurse**: Patient care assistance and documentation
- **Lab**: Laboratory test management and reporting

## 🚀 Technology Stack

- **Backend**: Laravel 12.x
- **Frontend**: Blade templates with Tailwind CSS
- **Database**: MySQL/PostgreSQL
- **Authentication**: Laravel Sanctum
- **Payment Processing**: Stripe, PayPal
- **Communication**: Twilio (SMS), SendGrid (Email)
- **PDF Generation**: DomPDF
- **Queue Management**: Laravel Queues
- **Testing**: PHPUnit

## 📋 Prerequisites

- PHP 8.2 or higher
- Composer
- Node.js & NPM
- MySQL/PostgreSQL
- Web server (Apache/Nginx)

## 🛠️ Installation

### 1. Clone the Repository
```bash
git clone https://github.com/your-username/berflow-backend.git
cd berflow-backend
```

### 2. Install Dependencies
```bash
# Install PHP dependencies
composer install

# Install Node.js dependencies
npm install
```

### 3. Environment Configuration
```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 4. Database Setup
```bash
# Configure your database in .env file
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=berflow
DB_USERNAME=your_username
DB_PASSWORD=your_password

# Run migrations
php artisan migrate

# Seed the database
php artisan db:seed
```

### 5. Storage & Permissions
```bash
# Create storage link
php artisan storage:link

# Set proper permissions (Linux/Mac)
chmod -R 775 storage bootstrap/cache
```

### 6. Build Assets
```bash
# Build for production
npm run build

# Or for development
npm run dev
```

## 🔧 Configuration

### Environment Variables
Configure the following in your `.env` file:

```env
# Application
APP_NAME="Berflow Healthcare"
APP_ENV=production
APP_DEBUG=false
APP_URL=http://localhost

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=berflow
DB_USERNAME=your_username
DB_PASSWORD=your_password

# Mail Configuration
MAIL_MAILER=smtp
MAIL_HOST=your_smtp_host
MAIL_PORT=587
MAIL_USERNAME=your_email
MAIL_PASSWORD=your_password
MAIL_ENCRYPTION=tls

# Payment Gateways
STRIPE_KEY=your_stripe_key
STRIPE_SECRET=your_stripe_secret
PAYPAL_CLIENT_ID=your_paypal_client_id
PAYPAL_CLIENT_SECRET=your_paypal_secret

# Communication Services
TWILIO_SID=your_twilio_sid
TWILIO_TOKEN=your_twilio_token
SENDGRID_API_KEY=your_sendgrid_key

# Google Calendar Integration
GOOGLE_CLIENT_ID=your_google_client_id
GOOGLE_CLIENT_SECRET=your_google_client_secret
```

## 🏃‍♂️ Running the Application

### Development Mode
```bash
# Start the development server
php artisan serve

# Run queue worker (in another terminal)
php artisan queue:work

# Watch for asset changes
npm run dev
```

### Production Mode
```bash
# Optimize for production
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Start the application
php artisan serve --host=0.0.0.0 --port=8000
```

## 📊 Default Login Credentials

After seeding the database, you can use these default credentials:

- **Admin**: admin@berflow.com / 123456789


## 🧪 Testing

```bash
# Run all tests
php artisan test

# Run specific test suite
php artisan test --testsuite=Feature
php artisan test --testsuite=Unit
```

## 📁 Project Structure

```
berflow-backend/
├── app/
│   ├── Console/          # Artisan commands
│   ├── Facades/          # Custom facades
│   ├── Helpers/          # Helper functions
│   ├── Http/
│   │   ├── Controllers/  # API and web controllers
│   │   ├── Middleware/   # Custom middleware
│   │   └── Requests/     # Form request validation
│   ├── Jobs/             # Queue jobs
│   ├── Mail/             # Email templates
│   ├── Models/           # Eloquent models
│   ├── Providers/        # Service providers
│   └── Services/         # Business logic services
├── config/               # Configuration files
├── database/
│   ├── migrations/       # Database migrations
│   └── seeders/          # Database seeders
├── public/               # Web accessible files
├── resources/
│   ├── views/            # Blade templates
│   ├── css/              # Stylesheets
│   └── js/               # JavaScript files
├── routes/               # Route definitions
└── storage/              # File storage
```

## 🔐 Security Features

- **Authentication**: Laravel Sanctum for API authentication
- **Authorization**: Role-based permissions using Spatie Laravel Permission
- **Data Encryption**: Sensitive data encryption helpers
- **CSRF Protection**: Built-in CSRF protection
- **SQL Injection Prevention**: Eloquent ORM protection
- **XSS Protection**: Input sanitization and output escaping

## 📱 API Documentation

The system provides RESTful APIs for:

- **Authentication**: Login, logout, token management
- **Patient Management**: CRUD operations for patient records
- **Appointment Management**: Scheduling and management
- **Billing**: Invoice generation and payment processing
- **Communication**: Messaging and notifications

### API Endpoints

```bash
# Authentication
POST /api/auth/login

# Patient Context (Protected)
GET /api/v1/patient_context/{id}
```

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add some amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## 📝 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 🆘 Support

For support and questions:
- Create an issue in the GitHub repository
- Contact the development team
- Check the documentation

## 🔄 Version History

- **v1.0.0** - Initial release with core healthcare management features
- **v1.1.0** - Added billing and payment processing
- **v1.2.0** - Enhanced communication system
- **v1.3.0** - Google Calendar integration

## 🙏 Acknowledgments

- Laravel Framework
- Spatie Laravel Permission
- Tailwind CSS
- All contributors and testers

---

**Berflow Healthcare Management System** - Streamlining healthcare operations with modern technology.