# MCCAlumni Laravel 11 Setup Guide

## Project Overview

This is a **Laravel 11** conversion of the MCCAlumni application. It provides a modern, scalable, and maintainable platform for managing alumni profiles, events, news, and job postings.

## ✅ What's Been Set Up

### 1. Project Structure
```
laravel-app/
├── app/
│   ├── Models/              # Eloquent Models
│   │   ├── Alumni.php
│   │   ├── Event.php
│   │   ├── News.php
│   │   ├── Job.php
│   │   ├── Survey.php
│   │   └── ...
│   └── Http/
│       ├── Controllers/     # Business Logic Controllers
│       │   ├── AlumniController.php
│       │   ├── EventController.php
│       │   ├── NewsController.php
│       │   ├── JobController.php
│       │   └── ...
│       └── Requests/        # Form Requests
├── routes/
│   └── web.php             # All application routes
├── resources/
│   └── views/              # Blade templates
│       ├── layouts/
│       ├── alumni/
│       ├── events/
│       ├── news/
│       └── jobs/
├── database/
│   └── migrations/         # Database migrations
├── config/
│   ├── app.php
│   ├── database.php
│   └── ...
├── .env                    # Environment configuration
└── composer.json          # PHP dependencies
```

### 2. Eloquent Models Created

| Model | Table | Features |
|-------|-------|----------|
| Alumni | alumni | Relationships with Events & Surveys |
| Event | event | Scopes for upcoming/past events |
| News | news | View tracking, publish status |
| Job | job | Search by company/type |
| Survey | survey_set | Active/closed surveys |
| EventParticipation | event_participation | Alumni event attendance |
| SurveyAnswer | survey_answers | Survey responses |
| Gallery | gallery | Event photo galleries |
| GalleryView | gallery_view | Gallery images |

### 3. Controllers with Full CRUD

- **AlumniController** - Create, read, update, delete alumni + analytics
- **EventController** - Manage events + registrations
- **NewsController** - Publish and manage news articles
- **JobController** - Post and manage job listings
- More controllers ready to be created

### 4. Database Configuration

The application is configured to use your existing **mcc_alumni** database with all existing tables.

**Configuration**: `.env` file
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=mcc_alumni
DB_USERNAME=root
DB_PASSWORD=
```

## 🚀 Installation Steps

### Step 1: Prerequisites

Make sure you have installed:
- PHP 8.2 or higher
- Composer (https://getcomposer.org/)
- MySQL 5.7+ running
- Git (optional)

### Step 2: Install Dependencies

Navigate to the laravel-app directory and install composer dependencies:

```bash
cd laravel-app
composer install
```

### Step 3: Configure Environment

1. The `.env` file is already created with your database configuration
2. Update if needed:
   ```
   APP_NAME=MCCAlumni
   APP_ENV=local
   APP_DEBUG=true
   
   DB_DATABASE=mcc_alumni
   DB_USERNAME=root
   DB_PASSWORD=your_password
   ```

3. Generate application key:
   ```bash
   php artisan key:generate
   ```

### Step 4: Verify Database Connection

Test that Laravel can connect to your database:

```bash
php artisan tinker
# In the tinker console, run:
DB::connection()->getPdo();
# Should return a connection without errors
exit
```

### Step 5: Create Directories

```bash
mkdir -p storage/logs
mkdir -p storage/app/public
mkdir -p bootstrap/cache
```

### Step 6: Set File Permissions

On Windows (PowerShell as Admin):
```powershell
# Usually not needed on Windows
```

On Linux/Mac:
```bash
chmod -R 775 storage bootstrap/cache
```

### Step 7: Start Development Server

```bash
php artisan serve
```

The application will be available at: **http://localhost:8000**

## 📚 Usage

### Browse the Application

Once the server is running:

- **Home**: http://localhost:8000
- **Alumni**: http://localhost:8000/alumni
- **Events**: http://localhost:8000/events
- **News**: http://localhost:8000/news
- **Jobs**: http://localhost:8000/jobs

### Create New Alumni

1. Go to http://localhost:8000/alumni
2. Click "Add Alumni" button
3. Fill in the form and submit
4. Alumni will be created in your existing database

### Artisan Commands

Useful Laravel commands:

```bash
# View all routes
php artisan route:list

# Run migrations
php artisan migrate

# Create a new model
php artisan make:model ModelName

# Create a new controller
php artisan make:controller ControllerName

# Run tinker (interactive shell)
php artisan tinker

# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

## 🗄️ Database Integration

Your existing **mcc_alumni** database is fully integrated:

### Current Tables Supported
- ✅ alumni
- ✅ event
- ✅ news
- ✅ job
- ✅ survey_set
- ✅ event_participation
- ✅ survey_answers
- ✅ gallery
- ✅ gallery_view
- ✅ contact_query
- ✅ logs
- ✅ batch_yr
- ✅ course
- ✅ departments

### Existing Data
All your existing data in **mcc_alumni** database is immediately accessible through the Laravel application.

## 🔧 Configuration Files

### Key Configuration Files

**app.php** - Application configuration
**database.php** - Database connections
**cache.php** - Caching strategy
**session.php** - Session handling

To modify configurations:

```bash
# Edit .env file to change settings
php artisan config:cache  # Cache configuration
```

## 📝 Creating New Features

### Add a New Model

```bash
php artisan make:model Department
```

### Add a New Controller

```bash
php artisan make:controller DepartmentController
```

### Add a New Migration (if needed)

```bash
php artisan make:migration create_table_name_table
```

### Add a New Blade View

Create files in `resources/views/` directory with `.blade.php` extension.

## 🎨 Customization

### Update Application Name

Edit `.env`:
```
APP_NAME=MCCAlumni
```

### Change Database Connection

Edit `.env`:
```
DB_CONNECTION=mysql
DB_HOST=your_host
DB_PORT=3306
DB_DATABASE=your_database
DB_USERNAME=your_user
DB_PASSWORD=your_password
```

### Add New Routes

Edit `routes/web.php`:
```php
Route::prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin.index');
    // ... more routes
});
```

### Create Views

All views use **Blade templating engine**.

Example view file: `resources/views/alumni/create.blade.php`

```blade
@extends('layouts.app')

@section('title', 'Create Alumni')

@section('content')
    <div class="container">
        <form action="{{ route('alumni.store') }}" method="POST">
            @csrf
            <!-- Form fields -->
        </form>
    </div>
@endsection
```

## 🐛 Troubleshooting

### "Class not found" Error

```bash
# Clear and regenerate autoloader
composer dump-autoload
```

### Database Connection Error

```bash
# Verify .env file has correct database credentials
# Test connection
php artisan tinker
DB::connection()->getPdo()
```

### Permission Denied Error

```bash
# Fix storage permissions
chmod -R 775 storage bootstrap/cache
```

### Views not updating

```bash
# Clear view cache
php artisan view:clear
```

### Database queries slow

```php
// Enable query logging (in a controller)
DB::enableQueryLog();
// ... your code
dd(DB::getQueryLog());
```

## 📊 Database Query Examples

### Using Eloquent ORM

```php
// Get all alumni
$alumni = Alumni::all();

// Get employed alumni
$employed = Alumni::employed()->get();

// Get alumni by department
$dept = Alumni::byDepartment('IT')->get();

// Get upcoming events
$events = Event::upcoming()->get();

// Get published news
$news = News::published()->latest()->get();

// Search jobs
$jobs = Job::active()->byCompany('Google')->get();

// Create new alumni
Alumni::create([
    'name' => 'John Doe',
    'email' => 'john@example.com',
    'batch' => 2020,
]);

// Update alumni
$alumni->update(['employment_status' => 'Employed']);

// Delete alumni
$alumni->delete();
```

## 🔐 Security Features

- **CSRF Protection** - All forms have CSRF tokens
- **Prepared Statements** - Eloquent prevents SQL injection
- **Authentication Ready** - Framework supports Laravel Breeze/Sanctum
- **Validation** - Built-in request validation

## 📱 API Routes

Some routes are available as JSON API for AJAX:

```
POST /api/events/{event}/register - Register for event
```

## 🚀 Next Steps

1. ✅ Explore the application at http://localhost:8000
2. ✅ Create test data
3. ✅ Customize views with your branding
4. ✅ Add authentication system
5. ✅ Set up email notifications
6. ✅ Deploy to production

## 📖 Resources

- [Laravel Documentation](https://laravel.com/docs)
- [Eloquent ORM](https://laravel.com/docs/eloquent)
- [Blade Templates](https://laravel.com/docs/blade)
- [Artisan Console](https://laravel.com/docs/artisan)

## 📞 Support

For issues or questions:

1. Check Laravel documentation
2. Review error messages carefully
3. Use `php artisan tinker` for testing
4. Check application logs in `storage/logs/`

## 📋 Project Checklist

- ✅ Laravel 11 project structure created
- ✅ All models created with relationships
- ✅ Controllers with CRUD operations
- ✅ Routes configured
- ✅ Views scaffolded
- ✅ Database configuration ready
- ✅ Existing database integrated
- [ ] Authentication system (coming)
- [ ] Email notifications (coming)
- [ ] Admin panel (coming)
- [ ] API endpoints (coming)

## 📝 Notes

- This is a **gradual migration** - both old PHP and new Laravel code can coexist
- All data in your existing **mcc_alumni** database is immediately accessible
- Laravel provides better structure, testing, and scalability
- You can migrate features to Laravel one at a time

---

**Version**: 1.0  
**Laravel Version**: 11.0  
**PHP Version**: 8.2+  
**Database**: MySQL 5.7+  
**Status**: ✅ Ready for Development
