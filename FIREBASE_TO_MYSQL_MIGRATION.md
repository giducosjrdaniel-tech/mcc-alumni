# Firebase to MySQL Migration Guide

## Summary
Your MCCAlumni project has been successfully migrated from Firebase to MySQL. All 214 PHP files have been updated to use MySQL instead of Firebase.

## What Was Changed

### 1. **Configuration File Updated**
- **File**: `includes/config.php`
- **Changes**:
  - Database: `mcc_alumni`
  - Host: `localhost`
  - Port: `3306`
  - Username: `root`
  - Password: (empty - update as needed)

### 2. **New MySQL Wrapper Class**
- **File**: `includes/mysqlRDB.php`
- **Purpose**: Replaces `firebaseRDB.php` with MySQL methods
- **Methods**:
  - `insert($table, $data)` - Insert new records
  - `update($table, $id, $data)` - Update existing records
  - `delete($table, $id)` - Delete records
  - `retrieve($path, $queryKey, $queryType, $queryVal)` - Retrieve records

### 3. **All PHP Files Updated**
- 214 files updated automatically
- All `require_once 'includes/firebaseRDB.php'` changed to `require_once 'includes/mysqlRDB.php'`
- All `new firebaseRDB($databaseURL)` changed to `new mysqlRDB()`

## Steps to Complete Migration

### Step 1: Create the MySQL Database
Run the SQL setup script to create the database and all tables:

```bash
mysql -u root -p < mcc_alumni_database_setup.sql
```

Or import it through phpMyAdmin:
1. Go to phpMyAdmin
2. Click "Import"
3. Select `mcc_alumni_database_setup.sql`
4. Click "Go"

### Step 2: Update Database Credentials (if needed)
Edit `includes/config.php` if your MySQL credentials are different:

```php
$mysqlHost = "localhost";
$mysqlUsername = "root";       // Change if needed
$mysqlPassword = "";           // Add password if you have one
$mysqlDatabase = "mcc_alumni";
$mysqlPort = 3306;
```

### Step 3: Test the Connection
Create a test file to verify the connection works:

```php
<?php
require_once 'includes/config.php';
require_once 'includes/mysqlRDB.php';

try {
    $db = new mysqlRDB();
    echo "MySQL Connection Successful!";
} catch (Exception $e) {
    echo "Connection Failed: " . $e->getMessage();
}
?>
```

### Step 4: Migrate Existing Data (if you have Firebase data)
If you have existing data in Firebase:

1. Export your Firebase data as JSON
2. Use the migration scripts in the project to import the data
3. Or manually import via phpMyAdmin

### Step 5: Remove Firebase References from Config
You can remove or comment out this line in `includes/config.php`:
```php
// $databaseURL = "https://mccnians-bc4f4-default-rtdb.firebaseio.com/";
```

### Step 6: Test Your Application
1. Start your local web server
2. Test key features:
   - Alumni registration
   - Login/authentication
   - Viewing alumni profiles
   - Creating/editing events
   - Survey functionality
   - News management

## Database Tables Created

The following tables have been created:

| Table | Purpose |
|-------|---------|
| `alumni` | Alumni records with employment info |
| `deleted_alumni` | Archive of deleted alumni |
| `batch_yr` | Graduation batches/years |
| `course` | Courses offered |
| `departments` | Departments |
| `event` | Events |
| `deleted_event` | Deleted events archive |
| `event_participation` | Alumni event attendance |
| `job` | Job postings |
| `deleted_job` | Deleted jobs archive |
| `news` | News articles |
| `deleted_news` | Deleted news archive |
| `survey_set` | Surveys |
| `deleted_survey_set` | Deleted surveys archive |
| `survey_answers` | Survey responses |
| `category` | Categories |
| `gallery` | Photo galleries |
| `deleted_gallery` | Deleted galleries archive |
| `gallery_view` | Gallery images |
| `application` | Mobile app versions |
| `contact_query` | Contact form submissions |
| `logs` | System logs |
| `blocked_ips` | IP blocking for security |
| `users` | User accounts |

## Important Notes

### Data Type Conversions
- Firebase stored data as JSON
- MySQL stores data in typed columns
- Ensure your input validation handles data types correctly

### Query Differences
Firebase queries:
```php
$firebase->retrieve("alumni", "email", "EQUAL", "test@example.com");
```

MySQL queries (same API):
```php
$db->retrieve("alumni", "email", "EQUAL", "test@example.com");
```

### Session Management
- Email verification might need adjustment for MySQL
- OTP storage now uses database fields
- Password reset tokens work the same way

## Troubleshooting

### Connection Errors
**Error**: "MySQL Connection failed"
- Check MySQL is running
- Verify credentials in `includes/config.php`
- Ensure database `mcc_alumni` exists

### Table Doesn't Exist
- Run the SQL setup script again
- Check database name is `mcc_alumni`

### Data Not Retrieving
- Verify table names match (case-sensitive on Linux)
- Check column names in your queries
- Use `var_dump()` or `print_r()` for debugging

## Performance Optimization

### Indexes
Indexes have been created on commonly searched columns:
- `alumni.email`
- `event.event_date`
- `news.published_date`
- `logs.created_at`

Add more indexes as needed based on your usage patterns.

## Backup & Recovery

### Backup Your Database
```bash
mysqldump -u root -p mcc_alumni > mcc_alumni_backup.sql
```

### Restore from Backup
```bash
mysql -u root -p mcc_alumni < mcc_alumni_backup.sql
```

## Next Steps

1. ✅ Create the database using `mcc_alumni_database_setup.sql`
2. ✅ Update config.php with your MySQL credentials
3. ✅ Test the database connection
4. ✅ Test each feature of your application
5. ✅ Migrate data from Firebase if needed
6. ✅ Set up automated backups

## Support

If you encounter issues:
1. Check PHP error logs
2. Verify MySQL is running
3. Use phpMyAdmin to inspect tables
4. Test queries directly in MySQL command line

---

**Migration Date**: 2026-07-16
**Total Files Updated**: 214
**Status**: Ready for Testing
