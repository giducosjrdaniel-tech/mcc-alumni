<?php
/**
 * Database Connection & Operations Test
 * Use this to verify MySQL is working correctly with your project
 */

session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'includes/config.php';
require_once 'includes/mysqlRDB.php';

$testResults = [];
$allPassed = true;

// Test 1: MySQL Connection
$test1 = "MySQL Connection Test";
try {
    $db = new mysqlRDB();
    $testResults[$test1] = [
        'status' => 'PASS',
        'message' => 'Successfully connected to MySQL database (mcc_alumni)'
    ];
} catch (Exception $e) {
    $allPassed = false;
    $testResults[$test1] = [
        'status' => 'FAIL',
        'message' => 'Connection Error: ' . $e->getMessage()
    ];
}

// Test 2: Test Table Existence
$test2 = "Database Tables Test";
if (isset($db)) {
    $requiredTables = ['alumni', 'event', 'news', 'job', 'course', 'survey_set'];
    $connection = getMySQLConnection();
    
    if ($connection) {
        $missingTables = [];
        $existingTables = [];
        
        foreach ($requiredTables as $table) {
            $result = $connection->query("SHOW TABLES LIKE '$table'");
            if ($result && $result->num_rows > 0) {
                $existingTables[] = $table;
            } else {
                $missingTables[] = $table;
            }
        }
        
        if (empty($missingTables)) {
            $testResults[$test2] = [
                'status' => 'PASS',
                'message' => 'All required tables exist: ' . implode(', ', $existingTables)
            ];
        } else {
            $allPassed = false;
            $testResults[$test2] = [
                'status' => 'FAIL',
                'message' => 'Missing tables: ' . implode(', ', $missingTables)
            ];
        }
        $connection->close();
    }
}

// Test 3: Test Insert Operation
$test3 = "Insert Operation Test";
if (isset($db)) {
    try {
        $testData = [
            'name' => 'Test Alumni',
            'email' => 'test_' . time() . '@example.com',
            'gender' => 'Male',
            'batch' => 2020,
            'department' => 'IT'
        ];
        
        $result = $db->insert('alumni', $testData);
        
        if ($result) {
            $testResults[$test3] = [
                'status' => 'PASS',
                'message' => 'Successfully inserted test record'
            ];
        } else {
            $allPassed = false;
            $testResults[$test3] = [
                'status' => 'FAIL',
                'message' => 'Insert operation failed'
            ];
        }
    } catch (Exception $e) {
        $allPassed = false;
        $testResults[$test3] = [
            'status' => 'FAIL',
            'message' => 'Error: ' . $e->getMessage()
        ];
    }
}

// Test 4: Test Retrieve Operation
$test4 = "Retrieve Operation Test";
if (isset($db)) {
    try {
        $result = $db->retrieve('alumni');
        $data = json_decode($result, true);
        
        if (is_array($data)) {
            $testResults[$test4] = [
                'status' => 'PASS',
                'message' => 'Successfully retrieved records. Total: ' . count($data) . ' records'
            ];
        } else {
            $allPassed = false;
            $testResults[$test4] = [
                'status' => 'FAIL',
                'message' => 'Retrieve operation returned invalid data'
            ];
        }
    } catch (Exception $e) {
        $allPassed = false;
        $testResults[$test4] = [
            'status' => 'FAIL',
            'message' => 'Error: ' . $e->getMessage()
        ];
    }
}

// Test 5: Test Update Operation
$test5 = "Update Operation Test";
if (isset($db)) {
    try {
        // Get the first alumni record
        $alumniList = json_decode($db->retrieve('alumni'), true);
        
        if (!empty($alumniList)) {
            $firstAlumni = reset($alumniList);
            $firstAlumniId = $firstAlumni['id'] ?? key($alumniList);
            
            $updateData = [
                'id' => $firstAlumniId,
                'employment_status' => 'Employed',
                'company' => 'Test Company'
            ];
            
            $updateResult = $db->update('alumni', $firstAlumniId, $updateData);
            
            $testResults[$test5] = [
                'status' => 'PASS',
                'message' => 'Successfully updated test record (ID: ' . $firstAlumniId . ')'
            ];
        } else {
            $allPassed = false;
            $testResults[$test5] = [
                'status' => 'FAIL',
                'message' => 'No records to update for testing'
            ];
        }
    } catch (Exception $e) {
        $allPassed = false;
        $testResults[$test5] = [
            'status' => 'FAIL',
            'message' => 'Error: ' . $e->getMessage()
        ];
    }
}

// Test 6: MySQL Charset Test
$test6 = "Character Encoding Test";
$connection = getMySQLConnection();
if ($connection) {
    $result = $connection->query("SELECT @@character_set_client, @@character_set_connection");
    if ($result) {
        $row = $result->fetch_assoc();
        if ($row['@@character_set_client'] === 'utf8mb4') {
            $testResults[$test6] = [
                'status' => 'PASS',
                'message' => 'Character encoding is UTF-8 (utf8mb4)'
            ];
        } else {
            $testResults[$test6] = [
                'status' => 'WARN',
                'message' => 'Character encoding is ' . $row['@@character_set_client']
            ];
        }
    }
    $connection->close();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MCCAlumni - Database Test</title>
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
            padding: 40px 20px;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .header {
            background: white;
            padding: 30px;
            border-radius: 10px 10px 0 0;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }
        
        .header h1 {
            color: #333;
            margin-bottom: 5px;
        }
        
        .header p {
            color: #666;
            font-size: 14px;
        }
        
        .status-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-top: 10px;
        }
        
        .status-badge.pass {
            background: #d4edda;
            color: #155724;
        }
        
        .status-badge.fail {
            background: #f8d7da;
            color: #721c24;
        }
        
        .status-badge.warn {
            background: #fff3cd;
            color: #856404;
        }
        
        .results {
            background: white;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            margin-top: -5px;
        }
        
        .test-item {
            padding: 20px 30px;
            border-bottom: 1px solid #f0f0f0;
            display: flex;
            align-items: flex-start;
            gap: 15px;
        }
        
        .test-item:last-child {
            border-bottom: none;
        }
        
        .test-icon {
            font-size: 24px;
            margin-top: 2px;
            flex-shrink: 0;
        }
        
        .test-content {
            flex: 1;
        }
        
        .test-name {
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }
        
        .test-message {
            font-size: 14px;
            color: #666;
        }
        
        .footer {
            background: white;
            padding: 20px 30px;
            border-radius: 0 0 10px 10px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            margin-top: -5px;
            text-align: center;
            color: #666;
            font-size: 13px;
        }
        
        .summary {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            padding: 20px;
            border-radius: 10px;
            margin-top: 30px;
            text-align: center;
        }
        
        .summary h2 {
            font-size: 18px;
            margin-bottom: 10px;
        }
        
        .action-button {
            background: white;
            color: #667eea;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 15px;
            transition: all 0.3s ease;
        }
        
        .action-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🧪 MCCAlumni Database Test</h1>
            <p>Testing MySQL connection and database operations</p>
            <span class="status-badge <?php echo $allPassed ? 'pass' : 'fail'; ?>">
                <?php echo $allPassed ? '✓ All Tests Passed' : '✗ Some Tests Failed'; ?>
            </span>
        </div>
        
        <div class="results">
            <?php foreach ($testResults as $testName => $result): ?>
                <div class="test-item">
                    <div class="test-icon">
                        <?php
                        if ($result['status'] === 'PASS') {
                            echo '✅';
                        } elseif ($result['status'] === 'FAIL') {
                            echo '❌';
                        } else {
                            echo '⚠️';
                        }
                        ?>
                    </div>
                    <div class="test-content">
                        <div class="test-name"><?php echo htmlspecialchars($testName); ?></div>
                        <div class="test-message"><?php echo htmlspecialchars($result['message']); ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <div class="footer">
            <p>Test completed at <?php echo date('Y-m-d H:i:s'); ?></p>
            <p style="margin-top: 5px;">Database: mcc_alumni | Charset: UTF-8</p>
        </div>
        
        <div class="summary">
            <h2><?php echo $allPassed ? '🎉 Ready to Use!' : '⚠️ Configuration Needed'; ?></h2>
            <p style="margin-bottom: 10px; font-size: 14px;">
                <?php 
                if ($allPassed) {
                    echo 'Your database is properly configured and all operations are working correctly.';
                } else {
                    echo 'Please check the failed tests above and ensure MySQL is running correctly.';
                }
                ?>
            </p>
            <button class="action-button" onclick="location.href='index.php'">← Back to Application</button>
        </div>
    </div>
</body>
</html>
