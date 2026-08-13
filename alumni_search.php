<?php
session_start();
require_once 'includes/mysqlRDB.php';
require_once 'includes/config.php';

$firebase = new mysqlRDB();

// Retrieve alumni data from Firebase
$alumniData = $firebase->retrieve("alumni");
$alumniData = json_decode($alumniData, true) ?? [];

// Get search parameters
$searchTerm = $_GET['search'] ?? '';
$searchField = $_GET['field'] ?? 'all';

// Filter alumni data based on search
$filteredAlumni = [];

if (!empty($searchTerm)) {
    $searchLower = strtolower($searchTerm);
    
    foreach ($alumniData as $id => $alumni) {
        $match = false;
        
        if ($searchField === 'all' || $searchField === 'name') {
            $fullName = strtolower(($alumni['first_name'] ?? '') . ' ' . ($alumni['last_name'] ?? ''));
            if (strpos($fullName, $searchLower) !== false) {
                $match = true;
            }
        }
        
        if (!$match && ($searchField === 'all' || $searchField === 'email')) {
            if (strpos(strtolower($alumni['email'] ?? ''), $searchLower) !== false) {
                $match = true;
            }
        }
        
        if (!$match && ($searchField === 'all' || $searchField === 'department')) {
            if (strpos(strtolower($alumni['department'] ?? ''), $searchLower) !== false) {
                $match = true;
            }
        }

        if (!$match && ($searchField === 'all' || $searchField === 'company')) {
            if (strpos(strtolower($alumni['current_company'] ?? ''), $searchLower) !== false) {
                $match = true;
            }
        }

        if (!$match && ($searchField === 'all' || $searchField === 'job_title')) {
            if (strpos(strtolower($alumni['job_title'] ?? ''), $searchLower) !== false) {
                $match = true;
            }
        }

        if (!$match && ($searchField === 'all' || $searchField === 'city')) {
            if (strpos(strtolower($alumni['city'] ?? ''), $searchLower) !== false) {
                $match = true;
            }
        }
        
        if (!$match && ($searchField === 'all' || $searchField === 'graduation_year')) {
            if (strpos($alumni['graduation_year'] ?? '', $searchTerm) !== false) {
                $match = true;
            }
        }
        
        if ($match) {
            $filteredAlumni[$id] = $alumni;
        }
    }
} else {
    $filteredAlumni = $alumniData;
}

// Sort by name
uasort($filteredAlumni, function($a, $b) {
    $nameA = ($a['first_name'] ?? '') . ($a['last_name'] ?? '');
    $nameB = ($b['first_name'] ?? '') . ($b['last_name'] ?? '');
    return strcmp($nameA, $nameB);
});
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alumni Directory & Search</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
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

        .page-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px 0;
            margin-bottom: 40px;
        }

        .page-header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .page-header p {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        .search-section {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            margin-bottom: 30px;
        }

        .search-section h3 {
            color: #333;
            margin-bottom: 20px;
            font-weight: 600;
        }

        .search-form {
            display: grid;
            grid-template-columns: 1fr 200px auto;
            gap: 15px;
            margin-bottom: 0;
        }

        .search-form input {
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s;
        }

        .search-form input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .search-form select {
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s;
        }

        .search-form select:focus {
            outline: none;
            border-color: #667eea;
        }

        .btn-search {
            padding: 12px 30px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .btn-search:hover {
            background: #764ba2;
        }

        .btn-clear {
            padding: 12px 30px;
            background: #e0e0e0;
            color: #333;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-clear:hover {
            background: #d0d0d0;
            color: #333;
        }

        .stats-section {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            text-align: center;
            border-top: 4px solid #667eea;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: #667eea;
            margin: 10px 0;
        }

        .stat-label {
            color: #666;
            font-weight: 500;
        }

        .table-section {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            margin-bottom: 40px;
        }

        .table-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
        }

        table {
            width: 100%;
            margin-bottom: 0;
        }

        table thead {
            background: #f8f9fa;
        }

        table th {
            color: #667eea;
            font-weight: 600;
            padding: 15px;
            border-color: #dee2e6;
        }

        table td {
            padding: 15px;
            border-color: #dee2e6;
        }

        table tbody tr:hover {
            background-color: #f8f9fa;
        }

        .badge-status {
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

        .badge-not-specified {
            background-color: #e2e3e5;
            color: #383d41;
        }

        .no-results {
            text-align: center;
            padding: 60px 30px;
            color: #999;
        }

        .no-results i {
            font-size: 4rem;
            margin-bottom: 15px;
            color: #ddd;
        }

        .no-results h4 {
            color: #666;
            margin-top: 15px;
        }

        @media (max-width: 768px) {
            .search-form {
                grid-template-columns: 1fr;
            }

            .page-header h1 {
                font-size: 1.8rem;
            }

            .table-section {
                padding: 15px;
                overflow-x: auto;
            }

            table {
                font-size: 0.9rem;
            }

            table th, table td {
                padding: 10px;
            }
        }

        .dataTables_wrapper .dataTables_filter {
            margin-bottom: 15px;
        }

        .dataTables_wrapper .dataTables_filter input {
            border: 2px solid #e0e0e0;
            border-radius: 6px;
            padding: 8px 12px;
        }

        .dataTables_wrapper .dataTables_paginate {
            margin-top: 20px;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            padding: 6px 12px;
            border-radius: 6px;
            border: 1px solid #e0e0e0;
            cursor: pointer;
            transition: all 0.3s;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: #667eea;
            color: white;
            border-color: #667eea;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background: #667eea;
            color: white;
            border-color: #667eea;
        }

        .action-buttons {
            display: flex;
            gap: 10px;
        }

        .btn-view {
            padding: 6px 12px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: background 0.3s;
        }

        .btn-view:hover {
            background: #764ba2;
        }

        .export-section {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #e0e0e0;
        }

        .export-btn {
            padding: 10px 20px;
            background: #28a745;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 500;
            transition: background 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-right: 10px;
        }

        .export-btn:hover {
            background: #218838;
        }

        .nav-links {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #e0e0e0;
        }

        .nav-links a {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            margin-right: 10px;
            background: #f0f0f0;
            color: #667eea;
            text-decoration: none;
            border-radius: 6px;
            transition: all 0.3s;
        }

        .nav-links a:hover {
            background: #667eea;
            color: white;
        }

        .table-responsive {
            overflow-x: auto;
        }

        .table small {
            color: #666;
            font-size: 0.9rem;
        }

        .table .badge-status {
            white-space: nowrap;
        }

        /* Enhanced responsive table */
        @media (max-width: 1024px) {
            table th, table td {
                font-size: 0.85rem;
                padding: 10px;
            }

            .table small {
                font-size: 0.8rem;
            }
        }

        @media (max-width: 768px) {
            table {
                font-size: 0.8rem;
            }

            table th, table td {
                padding: 8px;
            }

            .badge-status {
                padding: 4px 8px !important;
                font-size: 0.75rem !important;
            }
        }

        .dataTables_wrapper .dataTables_filter,
        .dataTables_wrapper .dataTables_info {
            color: #666;
            font-size: 0.9rem;
        }

        .dataTables_wrapper .dataTables_info {
            margin-top: 15px;
        }
    </style>
</head>
<body>
    <!-- Page Header -->
    <div class="page-header">
        <div class="container">
            <h1><i class="fas fa-search"></i> Alumni Directory</h1>
            <p>Search and view registered alumni members</p>
        </div>
    </div>

    <div class="container py-4">
        <!-- Search Section -->
        <div class="search-section">
            <h3><i class="fas fa-filter"></i> Search Alumni</h3>
            <form method="GET" action="" class="search-form">
                <input 
                    type="text" 
                    name="search" 
                    placeholder="Search by name, email, department, company, job title, city, or year..." 
                    value="<?php echo htmlspecialchars($searchTerm); ?>"
                    autocomplete="off"
                >
                <select name="field">
                    <option value="all" <?php echo $searchField === 'all' ? 'selected' : ''; ?>>All Fields</option>
                    <option value="name" <?php echo $searchField === 'name' ? 'selected' : ''; ?>>Name</option>
                    <option value="email" <?php echo $searchField === 'email' ? 'selected' : ''; ?>>Email</option>
                    <option value="department" <?php echo $searchField === 'department' ? 'selected' : ''; ?>>Department</option>
                    <option value="graduation_year" <?php echo $searchField === 'graduation_year' ? 'selected' : ''; ?>>Graduation Year</option>
                    <option value="company" <?php echo $searchField === 'company' ? 'selected' : ''; ?>>Company</option>
                    <option value="job_title" <?php echo $searchField === 'job_title' ? 'selected' : ''; ?>>Job Title</option>
                    <option value="city" <?php echo $searchField === 'city' ? 'selected' : ''; ?>>City</option>
                </select>
                <button type="submit" class="btn-search">
                    <i class="fas fa-search"></i> Search
                </button>
            </form>
            <div style="margin-top: 15px;">
                <a href="" class="btn-clear">
                    <i class="fas fa-redo"></i> Clear Search
                </a>
            </div>
        </div>

        <!-- Statistics -->
        <div class="stats-section">
            <div class="stat-card">
                <div class="stat-label"><i class="fas fa-users"></i> Total Alumni</div>
                <div class="stat-number"><?php echo count($alumniData); ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label"><i class="fas fa-check-circle"></i> Results Found</div>
                <div class="stat-number"><?php echo count($filteredAlumni); ?></div>
            </div>
            <?php 
            $employedInResults = 0;
            $unemployedInResults = 0;
            foreach ($filteredAlumni as $alumni) {
                if (strtolower($alumni['employment_status'] ?? '') === 'employed') {
                    $employedInResults++;
                } elseif (strtolower($alumni['employment_status'] ?? '') === 'unemployed') {
                    $unemployedInResults++;
                }
            }
            ?>
            <div class="stat-card">
                <div class="stat-label"><i class="fas fa-briefcase"></i> Employed</div>
                <div class="stat-number"><?php echo $employedInResults; ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label"><i class="fas fa-search"></i> Unemployed</div>
                <div class="stat-number"><?php echo $unemployedInResults; ?></div>
            </div>
        </div>

        <!-- Results Table -->
        <div class="table-section">
            <h2 class="table-title">
                <i class="fas fa-table"></i> 
                Alumni Records 
                <span style="font-size: 1rem; color: #999; font-weight: 400;">
                    (<?php echo count($filteredAlumni); ?> result<?php echo count($filteredAlumni) !== 1 ? 's' : ''; ?>)
                </span>
            </h2>

            <?php if (count($filteredAlumni) > 0): ?>
                <div style="overflow-x: auto;">
                    <table id="alumniTable" class="table table-hover">
                        <thead>
                            <tr>
                                <th><i class="fas fa-user"></i> Name</th>
                                <th><i class="fas fa-envelope"></i> Email</th>
                                <th><i class="fas fa-building"></i> Department</th>
                                <th><i class="fas fa-graduation-cap"></i> Grad Year</th>
                                <th><i class="fas fa-briefcase"></i> Company</th>
                                <th><i class="fas fa-id-card"></i> Job Title</th>
                                <th><i class="fas fa-map-pin"></i> City</th>
                                <th><i class="fas fa-gender"></i> Gender</th>
                                <th><i class="fas fa-work"></i> Employment</th>
                                <th><i class="fas fa-phone"></i> Phone</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($filteredAlumni as $id => $alumni): ?>
                                <tr>
                                    <td>
                                        <strong><?php echo htmlspecialchars(($alumni['first_name'] ?? '') . ' ' . ($alumni['last_name'] ?? 'N/A')); ?></strong>
                                    </td>
                                    <td><?php echo htmlspecialchars($alumni['email'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($alumni['department'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($alumni['graduation_year'] ?? 'N/A'); ?></td>
                                    <td>
                                        <small><?php echo htmlspecialchars($alumni['current_company'] ?? 'â€”'); ?></small>
                                    </td>
                                    <td>
                                        <small><?php echo htmlspecialchars($alumni['job_title'] ?? 'â€”'); ?></small>
                                    </td>
                                    <td>
                                        <small><?php echo htmlspecialchars($alumni['city'] ?? 'â€”'); ?></small>
                                    </td>
                                    <td>
                                        <?php
                                        $gender = $alumni['gender'] ?? 'Not Specified';
                                        if (strtolower($gender) === 'male') {
                                            echo '<span class="badge-status"><i class="fas fa-mars"></i> Male</span>';
                                        } elseif (strtolower($gender) === 'female') {
                                            echo '<span class="badge-status"><i class="fas fa-venus"></i> Female</span>';
                                        } else {
                                            echo '<span class="badge-status">â€”</span>';
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <?php
                                        $empStatus = $alumni['employment_status'] ?? 'Not Specified';
                                        if (strtolower($empStatus) === 'employed') {
                                            echo '<span class="badge-status badge-employed"><i class="fas fa-check-circle"></i> Employed</span>';
                                        } elseif (strtolower($empStatus) === 'unemployed') {
                                            echo '<span class="badge-status badge-unemployed"><i class="fas fa-times-circle"></i> Unemployed</span>';
                                        } else {
                                            echo '<span class="badge-status badge-not-specified">Not Specified</span>';
                                        }
                                        ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($alumni['phone'] ?? 'â€”'); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Export Section -->
                <div class="export-section">
                    <h5 style="margin-bottom: 15px;">Export Options</h5>
                    <a href="export_alumni.php<?php echo !empty($searchTerm) ? '?search=' . urlencode($searchTerm) . '&field=' . urlencode($searchField) : ''; ?>" class="export-btn">
                        <i class="fas fa-file-csv"></i> Export to CSV
                    </a>
                    <a href="export_alumni.php?format=pdf<?php echo !empty($searchTerm) ? '&search=' . urlencode($searchTerm) . '&field=' . urlencode($searchField) : ''; ?>" class="export-btn" style="background: #007bff;">
                        <i class="fas fa-file-pdf"></i> Export to PDF
                    </a>
                    <button onclick="window.print()" class="export-btn" style="background: #6c757d;">
                        <i class="fas fa-print"></i> Print
                    </button>
                </div>

                <!-- Navigation Links -->
                <div class="nav-links">
                    <a href="index.php"><i class="fas fa-home"></i> Home</a>
                    <a href="alumni_analytics.php"><i class="fas fa-chart-line"></i> Analytics</a>
                    <a href="alumni_management.php"><i class="fas fa-sliders-h"></i> Management</a>
                </div>

            <?php else: ?>
                <div class="no-results">
                    <i class="fas fa-inbox"></i>
                    <h4>No Alumni Found</h4>
                    <p>
                        <?php 
                        if (!empty($searchTerm)) {
                            echo "Your search for \"" . htmlspecialchars($searchTerm) . "\" didn't return any results.";
                        } else {
                            echo "No alumni records found in the database.";
                        }
                        ?>
                    </p>
                    <a href="" class="btn-clear" style="margin-top: 20px;">
                        <i class="fas fa-redo"></i> Try Again
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    
    <script>
        $(document).ready(function() {
            <?php if (count($filteredAlumni) > 0): ?>
            $('#alumniTable').DataTable({
                pageLength: 25,
                ordering: true,
                searching: true,
                paging: true,
                info: true,
                responsive: true,
                dom: '<"top"lf>rt<"bottom"ip>',
                language: {
                    search: '<i class="fas fa-search"></i> Filter records:',
                    paginate: {
                        previous: '<i class="fas fa-chevron-left"></i>',
                        next: '<i class="fas fa-chevron-right"></i>'
                    },
                    info: 'Showing _START_ to _END_ of _TOTAL_ alumni'
                },
                columnDefs: [
                    {
                        targets: [4, 5, 6],
                        orderable: true
                    }
                ],
                order: [[0, 'asc']]
            });
            <?php endif; ?>
        });
    </script>
</body>
</html>
