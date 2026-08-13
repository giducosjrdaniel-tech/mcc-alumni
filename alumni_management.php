<?php
session_start();
require_once 'includes/mysqlRDB.php';
require_once 'includes/config.php';

$firebase = new mysqlRDB();

// Retrieve alumni data from Firebase
$alumniData = $firebase->retrieve("alumni");
$alumniData = json_decode($alumniData, true) ?? [];

// Get filter parameters
$filterGender = $_GET['gender'] ?? '';
$filterDepartment = $_GET['department'] ?? '';
$filterEmployment = $_GET['employment'] ?? '';
$filterYear = $_GET['year'] ?? '';

// Collect unique values for filters
$departments = [];
$years = [];
$genders = [];
$employmentStatuses = [];

foreach ($alumniData as $alumni) {
    if (isset($alumni['department'])) {
        $departments[$alumni['department']] = 1;
    }
    if (isset($alumni['graduation_year'])) {
        $years[$alumni['graduation_year']] = 1;
    }
    if (isset($alumni['gender'])) {
        $genders[$alumni['gender']] = 1;
    }
    if (isset($alumni['employment_status'])) {
        $employmentStatuses[$alumni['employment_status']] = 1;
    }
}

ksort($years);
ksort($departments);
ksort($genders);
ksort($employmentStatuses);

// Apply filters
$filteredData = $alumniData;

if ($filterGender) {
    $filteredData = array_filter($filteredData, function ($alumni) use ($filterGender) {
        return ($alumni['gender'] ?? '') === $filterGender;
    });
}

if ($filterDepartment) {
    $filteredData = array_filter($filteredData, function ($alumni) use ($filterDepartment) {
        return ($alumni['department'] ?? '') === $filterDepartment;
    });
}

if ($filterEmployment) {
    $filteredData = array_filter($filteredData, function ($alumni) use ($filterEmployment) {
        return ($alumni['employment_status'] ?? '') === $filterEmployment;
    });
}

if ($filterYear) {
    $filteredData = array_filter($filteredData, function ($alumni) use ($filterYear) {
        return ($alumni['graduation_year'] ?? '') === $filterYear;
    });
}

// Calculate statistics for filtered data
$totalFiltered = count($filteredData);
$maleCount = 0;
$femaleCount = 0;
$employedCount = 0;
$unemployedCount = 0;

foreach ($filteredData as $alumni) {
    $gender = strtolower($alumni['gender'] ?? '');
    if ($gender === 'male') $maleCount++;
    elseif ($gender === 'female') $femaleCount++;

    $employment = strtolower($alumni['employment_status'] ?? '');
    if ($employment === 'employed') $employedCount++;
    elseif ($employment === 'unemployed') $unemployedCount++;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alumni Management Dashboard</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .navbar-top {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px 0;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }

        .navbar-top h1 {
            margin: 0;
            font-size: 2rem;
            font-weight: 700;
        }

        .filter-section {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            margin-bottom: 30px;
        }

        .filter-section h3 {
            color: #333;
            margin-bottom: 20px;
            font-weight: 600;
        }

        .filter-group {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .filter-group label {
            font-weight: 500;
            color: #555;
            margin-bottom: 8px;
            display: block;
        }

        .filter-group select {
            width: 100%;
            padding: 10px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s;
        }

        .filter-group select:focus {
            outline: none;
            border-color: #667eea;
        }

        .filter-buttons {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn-custom {
            padding: 10px 25px;
            border-radius: 8px;
            font-weight: 500;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary-custom {
            background: #667eea;
            color: white;
        }

        .btn-primary-custom:hover {
            background: #764ba2;
            color: white;
        }

        .btn-secondary-custom {
            background: #e0e0e0;
            color: #333;
        }

        .btn-secondary-custom:hover {
            background: #d0d0d0;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-box {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            text-align: center;
            border-top: 4px solid #667eea;
        }

        .stat-box.success {
            border-top-color: #28a745;
        }

        .stat-box.danger {
            border-top-color: #dc3545;
        }

        .stat-box.warning {
            border-top-color: #ffc107;
        }

        .stat-box.info {
            border-top-color: #17a2b8;
        }

        .stat-value {
            font-size: 2.5rem;
            font-weight: 700;
            color: #667eea;
            margin: 10px 0;
        }

        .stat-box.success .stat-value {
            color: #28a745;
        }

        .stat-box.danger .stat-value {
            color: #dc3545;
        }

        .stat-box.warning .stat-value {
            color: #ffc107;
        }

        .stat-box.info .stat-value {
            color: #17a2b8;
        }

        .stat-label {
            color: #666;
            font-weight: 500;
            margin-bottom: 10px;
        }

        .table-section {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            margin-bottom: 30px;
        }

        .table-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
        }

        .table {
            margin-bottom: 0;
        }

        .table thead {
            background: #f8f9fa;
        }

        .table th {
            color: #667eea;
            font-weight: 600;
            border-color: #dee2e6;
        }

        .table tbody tr:hover {
            background-color: #f8f9fa;
        }

        .badge-custom {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .badge-employed {
            background-color: #d4edda;
            color: #155724;
        }

        .badge-unemployed {
            background-color: #f8d7da;
            color: #721c24;
        }

        .badge-male {
            background-color: #cce5ff;
            color: #004085;
        }

        .badge-female {
            background-color: #f5d5e0;
            color: #721c24;
        }

        .no-data {
            text-align: center;
            padding: 40px;
            color: #999;
        }

        .no-data i {
            font-size: 3rem;
            margin-bottom: 15px;
            color: #ddd;
        }

        @media (max-width: 768px) {
            .filter-group {
                grid-template-columns: 1fr;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .navbar-top h1 {
                font-size: 1.5rem;
            }
        }

        .active-filters {
            background: #f0f0f0;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .active-filters h5 {
            color: #333;
            margin-bottom: 10px;
            font-weight: 600;
        }

        .filter-tag {
            display: inline-block;
            background: #667eea;
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            margin-right: 10px;
            margin-bottom: 10px;
            font-size: 0.9rem;
        }

        .filter-tag button {
            background: none;
            border: none;
            color: white;
            margin-left: 8px;
            cursor: pointer;
            font-size: 1.1rem;
            padding: 0;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <div class="navbar-top">
        <div class="container-fluid">
            <h1><i class="fas fa-sliders-h"></i> Alumni Management Dashboard</h1>
            <p style="margin-top: 10px; opacity: 0.9;">Advanced filtering and detailed analysis of alumni records</p>
        </div>
    </div>

    <div class="container-fluid py-4">
        <!-- Filter Section -->
        <div class="filter-section">
            <h3><i class="fas fa-filter"></i> Filter Alumni Records</h3>

            <form method="GET" action="">
                <div class="filter-group">
                    <div>
                        <label for="gender">Gender</label>
                        <select id="gender" name="gender" onchange="this.form.submit()">
                            <option value="">All Genders</option>
                            <?php foreach ($genders as $g => $v): ?>
                                <option value="<?php echo htmlspecialchars($g); ?>" <?php echo $filterGender === $g ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($g); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label for="department">Department</label>
                        <select id="department" name="department" onchange="this.form.submit()">
                            <option value="">All Departments</option>
                            <?php foreach ($departments as $d => $v): ?>
                                <option value="<?php echo htmlspecialchars($d); ?>" <?php echo $filterDepartment === $d ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($d); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label for="employment">Employment Status</label>
                        <select id="employment" name="employment" onchange="this.form.submit()">
                            <option value="">All Status</option>
                            <?php foreach ($employmentStatuses as $e => $v): ?>
                                <option value="<?php echo htmlspecialchars($e); ?>" <?php echo $filterEmployment === $e ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($e); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label for="year">Graduation Year</label>
                        <select id="year" name="year" onchange="this.form.submit()">
                            <option value="">All Years</option>
                            <?php foreach ($years as $y => $v): ?>
                                <option value="<?php echo htmlspecialchars($y); ?>" <?php echo $filterYear === $y ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($y); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="filter-buttons">
                    <a href="" class="btn-custom btn-secondary-custom">
                        <i class="fas fa-redo"></i> Clear All Filters
                    </a>
                    <a href="alumni_analytics.php" class="btn-custom btn-primary-custom">
                        <i class="fas fa-chart-line"></i> View Full Analytics
                    </a>
                </div>
            </form>

            <?php if ($filterGender || $filterDepartment || $filterEmployment || $filterYear): ?>
                <div class="active-filters">
                    <h5><i class="fas fa-check-circle"></i> Active Filters:</h5>
                    <?php if ($filterGender): ?>
                        <span class="filter-tag">
                            Gender: <?php echo htmlspecialchars($filterGender); ?>
                            <button type="button" onclick="window.location.href='?'">Ã—</button>
                        </span>
                    <?php endif; ?>
                    <?php if ($filterDepartment): ?>
                        <span class="filter-tag">
                            Department: <?php echo htmlspecialchars($filterDepartment); ?>
                            <button type="button" onclick="window.location.href='?'">Ã—</button>
                        </span>
                    <?php endif; ?>
                    <?php if ($filterEmployment): ?>
                        <span class="filter-tag">
                            Employment: <?php echo htmlspecialchars($filterEmployment); ?>
                            <button type="button" onclick="window.location.href='?'">Ã—</button>
                        </span>
                    <?php endif; ?>
                    <?php if ($filterYear): ?>
                        <span class="filter-tag">
                            Year: <?php echo htmlspecialchars($filterYear); ?>
                            <button type="button" onclick="window.location.href='?'">Ã—</button>
                        </span>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Statistics Section -->
        <div class="stats-grid">
            <div class="stat-box">
                <div class="stat-label"><i class="fas fa-users"></i> Total Records</div>
                <div class="stat-value"><?php echo $totalFiltered; ?></div>
            </div>

            <div class="stat-box success">
                <div class="stat-label"><i class="fas fa-mars"></i> Male</div>
                <div class="stat-value"><?php echo $maleCount; ?></div>
                <small style="color: #666;"><?php echo $totalFiltered > 0 ? round(($maleCount / $totalFiltered) * 100, 1) : 0; ?>%</small>
            </div>

            <div class="stat-box danger">
                <div class="stat-label"><i class="fas fa-venus"></i> Female</div>
                <div class="stat-value"><?php echo $femaleCount; ?></div>
                <small style="color: #666;"><?php echo $totalFiltered > 0 ? round(($femaleCount / $totalFiltered) * 100, 1) : 0; ?>%</small>
            </div>

            <div class="stat-box warning">
                <div class="stat-label"><i class="fas fa-briefcase"></i> Employed</div>
                <div class="stat-value"><?php echo $employedCount; ?></div>
                <small style="color: #666;"><?php echo $totalFiltered > 0 ? round(($employedCount / $totalFiltered) * 100, 1) : 0; ?>%</small>
            </div>

            <div class="stat-box info">
                <div class="stat-label"><i class="fas fa-search"></i> Unemployed</div>
                <div class="stat-value"><?php echo $unemployedCount; ?></div>
                <small style="color: #666;"><?php echo $totalFiltered > 0 ? round(($unemployedCount / $totalFiltered) * 100, 1) : 0; ?>%</small>
            </div>
        </div>

        <!-- Data Table -->
        <div class="table-section">
            <h2 class="table-title"><i class="fas fa-table"></i> Alumni Records (<?php echo $totalFiltered; ?> Results)</h2>

            <?php if (count($filteredData) > 0): ?>
                <div style="overflow-x: auto;">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Department</th>
                                <th>Grad Year</th>
                                <th>Gender</th>
                                <th>Employment</th>
                                <th>Phone</th>
                                <th>Company</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($filteredData as $alumni): ?>
                                <tr>
                                    <td>
                                        <strong>
                                            <?php echo htmlspecialchars(($alumni['first_name'] ?? '') . ' ' . ($alumni['last_name'] ?? '')); ?>
                                        </strong>
                                    </td>
                                    <td><?php echo htmlspecialchars($alumni['email'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($alumni['department'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($alumni['graduation_year'] ?? 'N/A'); ?></td>
                                    <td>
                                        <?php 
                                        $gender = $alumni['gender'] ?? 'Not Specified';
                                        if (strtolower($gender) === 'male') {
                                            echo '<span class="badge-custom badge-male"><i class="fas fa-mars"></i> Male</span>';
                                        } elseif (strtolower($gender) === 'female') {
                                            echo '<span class="badge-custom badge-female"><i class="fas fa-venus"></i> Female</span>';
                                        } else {
                                            echo '<span style="color: #999;">â€”</span>';
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <?php 
                                        $empStatus = $alumni['employment_status'] ?? 'Not Specified';
                                        if (strtolower($empStatus) === 'employed') {
                                            echo '<span class="badge-custom badge-employed"><i class="fas fa-check-circle"></i> Employed</span>';
                                        } elseif (strtolower($empStatus) === 'unemployed') {
                                            echo '<span class="badge-custom badge-unemployed"><i class="fas fa-times-circle"></i> Unemployed</span>';
                                        } else {
                                            echo '<span style="color: #999;">â€”</span>';
                                        }
                                        ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($alumni['phone'] ?? 'â€”'); ?></td>
                                    <td><?php echo htmlspecialchars($alumni['current_company'] ?? 'â€”'); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="no-data">
                    <i class="fas fa-inbox"></i>
                    <h4>No records found</h4>
                    <p>Try adjusting your filters to find alumni records.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Export Section -->
        <div class="filter-section">
            <h3><i class="fas fa-download"></i> Export Data</h3>
            <p style="color: #666; margin-bottom: 15px;">Download the current filtered results or complete alumni database</p>
            <div class="filter-buttons">
                <a href="export_analytics.php?type=summary" class="btn-custom btn-primary-custom">
                    <i class="fas fa-file-csv"></i> Export Summary
                </a>
                <a href="export_analytics.php?type=detailed" class="btn-custom btn-primary-custom">
                    <i class="fas fa-file-csv"></i> Export Detailed List
                </a>
                <button class="btn-custom btn-secondary-custom" onclick="window.print()">
                    <i class="fas fa-print"></i> Print Page
                </button>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>
