<?php
/**
 * MCCAlumni MySQL Database Setup Script
 * Run this script once to automatically create the database and all tables
 * 
 * Instructions:
 * 1. Open this file in your browser: http://localhost/mccalumni/setup_database.php
 * 2. Click the setup button
 * 3. The database and tables will be created automatically
 */

// Start session and error reporting
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database configuration
$mysqlHost = "localhost";
$mysqlUsername = "root";
$mysqlPassword = "";
$mysqlPort = 3306;
$mysqlDatabase = "mcc_alumni";

$setupMessage = "";
$setupSuccess = false;

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['setup_database'])) {
    
    // First, connect without specifying a database to create it
    $conn = new mysqli($mysqlHost, $mysqlUsername, $mysqlPassword, "", $mysqlPort);
    
    if ($conn->connect_error) {
        $setupMessage = "❌ Connection Error: " . $conn->connect_error;
    } else {
        // Read and execute the SQL file
        $sqlFile = dirname(__FILE__) . '/mcc_alumni_database_setup.sql';
        
        if (!file_exists($sqlFile)) {
            $setupMessage = "❌ Error: SQL setup file not found at " . $sqlFile;
        } else {
            $sql = file_get_contents($sqlFile);
            
            // Split SQL statements by semicolon
            $statements = array_filter(array_map('trim', explode(';', $sql)), function($stmt) {
                return !empty($stmt) && strpos($stmt, '--') !== 0;
            });
            
            $errorCount = 0;
            $successCount = 0;
            $errors = [];
            
            foreach ($statements as $statement) {
                if (trim($statement) !== '') {
                    if (!$conn->query($statement)) {
                        $errorCount++;
                        $errors[] = $conn->error;
                    } else {
                        $successCount++;
                    }
                }
            }
            
            if ($errorCount === 0) {
                $setupSuccess = true;
                $setupMessage = "✅ Database setup successful! Database 'mcc_alumni' created with " . $successCount . " tables and indices.";
            } else {
                $setupMessage = "⚠️ Setup completed with " . $errorCount . " error(s) and " . $successCount . " success(es). <br>";
                if (!empty($errors)) {
                    $setupMessage .= "<strong>Errors:</strong><br>";
                    foreach ($errors as $error) {
                        $setupMessage .= "• " . htmlspecialchars($error) . "<br>";
                    }
                }
            }
        }
        
        $conn->close();
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MCCAlumni - Database Setup</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            padding: 40px;
            max-width: 600px;
            width: 100%;
        }
        
        h1 {
            color: #333;
            margin-bottom: 10px;
            text-align: center;
        }
        
        .subtitle {
            color: #666;
            text-align: center;
            margin-bottom: 30px;
            font-size: 14px;
        }
        
        .info-box {
            background: #f0f4ff;
            border-left: 4px solid #667eea;
            padding: 15px;
            margin-bottom: 25px;
            border-radius: 5px;
            font-size: 14px;
            color: #333;
        }
        
        .info-box strong {
            display: block;
            margin-bottom: 5px;
            color: #667eea;
        }
        
        .config-section {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 25px;
            border: 1px solid #e0e0e0;
        }
        
        .config-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #e0e0e0;
            font-size: 14px;
        }
        
        .config-item:last-child {
            border-bottom: none;
        }
        
        .config-label {
            font-weight: 600;
            color: #333;
        }
        
        .config-value {
            color: #666;
            font-family: 'Courier New', monospace;
        }
        
        .message {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 25px;
            display: none;
        }
        
        .message.show {
            display: block;
        }
        
        .message.success {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
        }
        
        .message.error {
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
        }
        
        .button-group {
            display: flex;
            gap: 10px;
            justify-content: center;
        }
        
        button {
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }
        
        .btn-primary:active {
            transform: translateY(0);
        }
        
        .btn-secondary {
            background: #e0e0e0;
            color: #333;
        }
        
        .btn-secondary:hover {
            background: #d0d0d0;
        }
        
        .features {
            background: #f5f5f5;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 25px;
        }
        
        .features h3 {
            color: #333;
            margin-bottom: 10px;
            font-size: 14px;
        }
        
        .features ul {
            list-style-position: inside;
            font-size: 13px;
            color: #666;
            line-height: 1.8;
        }
        
        .features li {
            margin-bottom: 5px;
        }
        
        .footer {
            text-align: center;
            color: #999;
            font-size: 12px;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e0e0e0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🎓 MCCAlumni Database Setup</h1>
        <p class="subtitle">Firebase to MySQL Migration</p>
        
        <div class="info-box">
            <strong>ℹ️ Information</strong>
            This tool will create the MySQL database and all required tables for the MCCAlumni application.
        </div>
        
        <?php if ($setupMessage): ?>
            <div class="message show <?php echo $setupSuccess ? 'success' : 'error'; ?>">
                <?php echo $setupMessage; ?>
            </div>
        <?php endif; ?>
        
        <div class="config-section">
            <h3 style="margin-bottom: 15px; color: #333;">Database Configuration</h3>
            <div class="config-item">
                <span class="config-label">Host:</span>
                <span class="config-value"><?php echo $mysqlHost; ?></span>
            </div>
            <div class="config-item">
                <span class="config-label">Username:</span>
                <span class="config-value"><?php echo $mysqlUsername; ?></span>
            </div>
            <div class="config-item">
                <span class="config-label">Port:</span>
                <span class="config-value"><?php echo $mysqlPort; ?></span>
            </div>
            <div class="config-item">
                <span class="config-label">Database:</span>
                <span class="config-value"><?php echo $mysqlDatabase; ?></span>
            </div>
        </div>
        
        <div class="features">
            <h3>Will Create:</h3>
            <ul>
                <li>✓ Database: <strong>mcc_alumni</strong></li>
                <li>✓ 24 database tables</li>
                <li>✓ Foreign key relationships</li>
                <li>✓ Performance indices</li>
                <li>✓ UTF-8 encoding</li>
            </ul>
        </div>
        
        <form method="POST" onsubmit="return confirm('Are you sure? This will create/overwrite the mcc_alumni database.');">
            <div class="button-group">
                <button type="submit" name="setup_database" class="btn-primary">
                    🚀 Setup Database
                </button>
                <button type="button" class="btn-secondary" onclick="history.back()">
                    ← Back
                </button>
            </div>
        </form>
        
        <div class="footer">
            <p>Migration Date: 2026-07-16 | Status: Ready</p>
            <p style="margin-top: 5px;">Make sure MySQL is running before setup</p>
        </div>
    </div>
</body>
</html>
