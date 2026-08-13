# MCCAlumni Laravel Migration Guide

## Overview

This guide explains how to migrate your existing PHP application features to the new Laravel 11 application.

## Architecture Comparison

### Old Structure (PHP)
```
Root folder:
- alumni_management.php (handles everything)
- includes/mysqlRDB.php (custom database class)
- Mixed logic in templates
```

### New Structure (Laravel)
```
laravel-app/
- app/Models/ (database models)
- app/Http/Controllers/ (business logic)
- routes/web.php (URL routing)
- resources/views/ (templates)
```

## Migration Strategy

### Phase 1: Gradual Migration (Current)
- ✅ Create Laravel project
- ✅ Set up models for existing database
- ✅ Create controllers for key features
- ✅ Build views incrementally
- Keep old PHP code working

### Phase 2: Feature-by-Feature
- Migrate alumni management
- Migrate events system
- Migrate news system
- Migrate job postings
- Migrate surveys

### Phase 3: Complete Cutover
- Set Laravel as primary application
- Retire old PHP code (or keep as archive)
- Full testing and deployment

## How to Convert a PHP Feature to Laravel

### Example: Alumni Management

#### Old PHP Way (alumni_management.php)
```php
<?php
require_once 'includes/mysqlRDB.php';
require_once 'includes/config.php';

$firebase = new mysqlRDB();

if (isset($_GET['id'])) {
    $alumni = json_decode($firebase->retrieve("alumni/" . $_GET['id']), true);
    echo "Name: " . $alumni['name'];
}
?>
```

#### New Laravel Way

**1. Model already exists** - `app/Models/Alumni.php`
```php
class Alumni extends Model {
    protected $table = 'alumni';
    // Relationships and scopes defined
}
```

**2. Controller handles business logic** - `app/Http/Controllers/AlumniController.php`
```php
public function show(Alumni $alumni) {
    return view('alumni.show', compact('alumni'));
}
```

**3. Route triggers controller** - `routes/web.php`
```php
Route::get('/alumni/{alumni}', [AlumniController::class, 'show']);
```

**4. View displays data** - `resources/views/alumni/show.blade.php`
```blade
<h1>{{ $alumni->name }}</h1>
```

That's it! Same result, better structure.

## Database Queries Migration

### Old PHP
```php
$data = $firebase->retrieve("alumni");
$alumni = json_decode($data, true);

foreach ($alumni as $id => $person) {
    if ($person['employment_status'] === 'Employed') {
        echo $person['name'];
    }
}
```

### New Laravel
```php
$alumni = Alumni::where('employment_status', 'Employed')->get();

foreach ($alumni as $person) {
    echo $person->name;
}
```

Much cleaner! Laravel handles JSON conversion automatically.

## Converting a Custom Feature

### Step 1: Create the Model (if needed)
```bash
php artisan make:model Department
```

Modify `app/Models/Department.php`:
```php
class Department extends Model {
    protected $table = 'departments';
    protected $fillable = ['department_name', 'description'];
}
```

### Step 2: Create the Controller
```bash
php artisan make:controller DepartmentController
```

Add methods to `app/Http/Controllers/DepartmentController.php`:
```php
public function index() {
    $departments = Department::all();
    return view('departments.index', compact('departments'));
}

public function show(Department $department) {
    return view('departments.show', compact('department'));
}
```

### Step 3: Add Routes
Edit `routes/web.php`:
```php
Route::prefix('departments')->group(function () {
    Route::get('/', [DepartmentController::class, 'index'])->name('departments.index');
    Route::get('/{department}', [DepartmentController::class, 'show'])->name('departments.show');
});
```

### Step 4: Create Views
Create `resources/views/departments/index.blade.php`:
```blade
@extends('layouts.app')

@section('content')
    <h1>Departments</h1>
    @foreach($departments as $dept)
        <div>
            <h3>{{ $dept->department_name }}</h3>
            <p>{{ $dept->description }}</p>
        </div>
    @endforeach
@endsection
```

Done! New feature is live at `/departments`

## Common Conversions

### Search Functionality

**Old PHP:**
```php
if ($_GET['search']) {
    $sql = "SELECT * FROM alumni WHERE name LIKE '%" . $_GET['search'] . "%'";
}
```

**New Laravel:**
```php
public function search(Request $request) {
    $alumni = Alumni::where('name', 'like', '%' . $request->search . '%')
                     ->paginate(15);
    return view('alumni.index', compact('alumni'));
}
```

### File Upload

**Old PHP:**
```php
move_uploaded_file($_FILES['image']['tmp_name'], $destination);
```

**New Laravel:**
```php
$path = $request->file('image')->store('alumni', 'public');
$alumni->update(['profile_picture' => $path]);
```

### Email Sending

**Old PHP:**
```php
mail($email, $subject, $message);
```

**New Laravel:**
```php
Mail::send('emails.welcome', [], function($mail) use ($email) {
    $mail->to($email)->subject('Welcome');
});
```

### Validation

**Old PHP:**
```php
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = "Invalid email";
}
```

**New Laravel:**
```php
$validated = $request->validate([
    'email' => 'required|email',
    'name' => 'required|string|max:255',
]);
```

## Database Table to Model Conversion Checklist

For each table, create:

- [ ] **Model** - `php artisan make:model TableName`
- [ ] **Controller** - `php artisan make:controller TableNameController`
- [ ] **Views** - Create blade templates
- [ ] **Routes** - Add to routes/web.php
- [ ] **Relationships** - Define in model
- [ ] **Validation** - Add to controller
- [ ] **Tests** - Create test file

## Performance Tips

### Use Eager Loading
```php
// Bad - N+1 queries
Event::all();
foreach ($events as $event) {
    $alumni = $event->alumni; // Query each time
}

// Good - Single query
Event::with('alumni')->get();
```

### Use Pagination
```php
// Load all (slow)
$alumni = Alumni::all();

// Paginate (fast)
$alumni = Alumni::paginate(15);
```

### Use Scopes
```php
// Cleaner queries
Alumni::employed()->byDepartment('IT')->get();
```

## Testing Conversions

### Before Converting
1. Export/screenshot current functionality
2. List all features
3. Document edge cases

### During Conversion
1. Use artisan tinker to test models:
   ```bash
   php artisan tinker
   Alumni::count()
   Alumni::first()
   ```

2. Test routes manually
3. Compare output with original PHP

### After Conversion
1. Perform user acceptance testing
2. Check all forms submit correctly
3. Verify data integrity
4. Performance testing

## Switching Between Old and New Code

### During Migration
Both systems can run simultaneously:

**Access Old PHP:**
```
http://localhost/mccalumni/alumni_management.php
```

**Access New Laravel:**
```
http://localhost:8000/alumni
```

### Routing Traffic
In your HTML/PHP links, use new Laravel URLs once a feature is converted:

```html
<!-- Old -->
<a href="alumni_management.php?id=1">View Alumni</a>

<!-- Converted to Laravel -->
<a href="http://localhost:8000/alumni/1">View Alumni</a>
```

## Troubleshooting Conversions

**Error: Model not found**
- Ensure model is in `app/Models/`
- Run `composer dump-autoload`

**Error: Table doesn't exist**
- Verify table exists in database
- Check table name in model's `$table` property

**Error: Relationship not working**
- Verify foreign key columns exist
- Check relationship definition syntax
- Use `with()` for eager loading

**Error: Route not found**
- Run `php artisan route:list`
- Check route definition in web.php
- Browser cache - clear with Ctrl+Shift+Delete

## Next Steps

1. **Start with a simple feature** - Convert one small feature first
2. **Test thoroughly** - Ensure data and functionality match
3. **Gradually migrate** - Do one feature at a time
4. **Document differences** - Note Laravel patterns learned
5. **Celebrate wins** - Each feature is more maintainable!

## Resources

- Laravel Models: https://laravel.com/docs/eloquent
- Controllers: https://laravel.com/docs/controllers
- Views/Blade: https://laravel.com/docs/blade
- Validation: https://laravel.com/docs/validation
- Routing: https://laravel.com/docs/routing

## Summary

| Aspect | Old PHP | New Laravel |
|--------|---------|-------------|
| Code Organization | Mixed | MVC |
| Database | Custom class | Eloquent ORM |
| Routing | Filename-based | URL-based |
| Templating | PHP mixed with HTML | Blade |
| Validation | Manual | Built-in |
| Scalability | Limited | Excellent |
| Testability | Difficult | Easy |
| Performance | Basic | Optimized |

---

**Conversion Status**: 🚀 Ready to Start
**Estimated Effort**: Medium (gradual approach)
**Benefit**: Much better codebase quality and maintainability
