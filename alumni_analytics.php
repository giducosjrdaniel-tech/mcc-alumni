<?php
session_start();
require_once 'includes/mysqlRDB.php';
require_once 'includes/config.php';

$firebase = new mysqlRDB();

// Retrieve alumni data from Firebase
$alumniData = $firebase->retrieve("alumni");
$alumniData = json_decode($alumniData, true) ?? [];

// Initialize counters and arrays
$totalAlumni = count($alumniData);
$maleCount = 0;
$femaleCount = 0;
$otherGenderCount = 0;
$employedCount = 0;
$unemployedCount = 0;
$notSpecifiedCount = 0;
$byDepartment = [];
$byGraduationYear = [];
$byEmploymentStatus = [];

// Gender and Employment Status Combinations
$maleEmployed = 0;
$maleUnemployed = 0;
$maleNotSpecified = 0;
$femaleEmployed = 0;
$femaleUnemployed = 0;
$femaleNotSpecified = 0;
$otherEmployed = 0;
$otherUnemployed = 0;
$otherNotSpecified = 0;

// Process alumni data
foreach ($alumniData as $id => $alumni) {
    // Gender Statistics
    $gender = $alumni['gender'] ?? 'Not Specified';
    $normalizedGender = strtolower($gender);
    
    if ($normalizedGender === 'male') {
        $maleCount++;
    } elseif ($normalizedGender === 'female') {
        $femaleCount++;
    } else {
        $otherGenderCount++;
    }

    // Employment Status Statistics
    $employmentStatus = $alumni['employment_status'] ?? 'Not Specified';
    $normalizedEmployment = strtolower($employmentStatus);
    
    if ($normalizedEmployment === 'employed') {
        $employedCount++;
    } elseif ($normalizedEmployment === 'unemployed') {
        $unemployedCount++;
    } else {
        $notSpecifiedCount++;
    }

    // Gender and Employment Cross-tabulation
    if ($normalizedGender === 'male') {
        if ($normalizedEmployment === 'employed') {
            $maleEmployed++;
        } elseif ($normalizedEmployment === 'unemployed') {
            $maleUnemployed++;
        } else {
            $maleNotSpecified++;
        }
    } elseif ($normalizedGender === 'female') {
        if ($normalizedEmployment === 'employed') {
            $femaleEmployed++;
        } elseif ($normalizedEmployment === 'unemployed') {
            $femaleUnemployed++;
        } else {
            $femaleNotSpecified++;
        }
    } else {
        if ($normalizedEmployment === 'employed') {
            $otherEmployed++;
        } elseif ($normalizedEmployment === 'unemployed') {
            $otherUnemployed++;
        } else {
            $otherNotSpecified++;
        }
    }

    // Department Statistics
    $department = $alumni['department'] ?? 'Not Specified';
    if (!isset($byDepartment[$department])) {
        $byDepartment[$department] = 0;
    }
    $byDepartment[$department]++;

    // Graduation Year Statistics
    $gradYear = $alumni['graduation_year'] ?? 'Not Specified';
    if (!isset($byGraduationYear[$gradYear])) {
        $byGraduationYear[$gradYear] = 0;
    }
    $byGraduationYear[$gradYear]++;

    // Employment Status Breakdown
    if (!isset($byEmploymentStatus[$employmentStatus])) {
        $byEmploymentStatus[$employmentStatus] = [];
    }
    $byEmploymentStatus[$employmentStatus][] = $alumni;
}

// Calculate percentages
$malePercentage = $totalAlumni > 0 ? round(($maleCount / $totalAlumni) * 100, 2) : 0;
$femalePercentage = $totalAlumni > 0 ? round(($femaleCount / $totalAlumni) * 100, 2) : 0;
$employedPercentage = $totalAlumni > 0 ? round(($employedCount / $totalAlumni) * 100, 2) : 0;
$unemployedPercentage = $totalAlumni > 0 ? round(($unemployedCount / $totalAlumni) * 100, 2) : 0;
$notSpecifiedPercentage = $totalAlumni > 0 ? round(($notSpecifiedCount / $totalAlumni) * 100, 2) : 0;

// Additional Analytics: Top Companies
$topCompanies = [];
foreach ($alumniData as $alumni) {
    $company = $alumni['current_company'] ?? 'Not Specified';
    if (!empty($company) && $company !== 'Not Specified') {
        if (!isset($topCompanies[$company])) {
            $topCompanies[$company] = 0;
        }
        $topCompanies[$company]++;
    }
}
arsort($topCompanies);
$topCompanies = array_slice($topCompanies, 0, 10);

// Additional Analytics: Job Titles Distribution
$jobTitles = [];
foreach ($alumniData as $alumni) {
    $jobTitle = $alumni['job_title'] ?? 'Not Specified';
    if (!empty($jobTitle) && $jobTitle !== 'Not Specified') {
        if (!isset($jobTitles[$jobTitle])) {
            $jobTitles[$jobTitle] = 0;
        }
        $jobTitles[$jobTitle]++;
    }
}
arsort($jobTitles);
$jobTitles = array_slice($jobTitles, 0, 8);

// Calculate employment rate trend by year
$employmentByYear = [];
foreach ($alumniData as $alumni) {
    $gradYear = $alumni['graduation_year'] ?? 'Not Specified';
    $empStatus = strtolower($alumni['employment_status'] ?? 'not specified');
    
    if (!isset($employmentByYear[$gradYear])) {
        $employmentByYear[$gradYear] = ['employed' => 0, 'total' => 0];
    }
    $employmentByYear[$gradYear]['total']++;
    if ($empStatus === 'employed') {
        $employmentByYear[$gradYear]['employed']++;
    }
}
ksort($employmentByYear);

// Sort graduation years
ksort($byGraduationYear);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alumni Analytics & Summary</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .container-fluid {
            max-width: 1400px;
            margin: 0 auto;
        }

        .header {
            background: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .header h1 {
            color: #667eea;
            font-weight: 700;
            margin-bottom: 10px;
            font-size: 2.5rem;
        }

        .header p {
            color: #666;
            font-size: 1.1rem;
        }

        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            border-left: 5px solid #667eea;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }

        .stat-card.primary {
            border-left-color: #667eea;
        }

        .stat-card.success {
            border-left-color: #28a745;
        }

        .stat-card.warning {
            border-left-color: #ffc107;
        }

        .stat-card.danger {
            border-left-color: #dc3545;
        }

        .stat-card.info {
            border-left-color: #17a2b8;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: #667eea;
            margin: 10px 0;
        }

        .stat-card.success .stat-number {
            color: #28a745;
        }

        .stat-card.warning .stat-number {
            color: #ffc107;
        }

        .stat-card.danger .stat-number {
            color: #dc3545;
        }

        .stat-card.info .stat-number {
            color: #17a2b8;
        }

        .stat-label {
            color: #666;
            font-size: 1rem;
            font-weight: 500;
            margin-bottom: 5px;
        }

        .stat-percentage {
            color: #999;
            font-size: 0.95rem;
        }

        .chart-container {
            background: white;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        }

        .chart-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
        }

        .table-container {
            background: white;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            overflow-x: auto;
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

        .badge-employed {
            background-color: #28a745;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
        }

        .badge-unemployed {
            background-color: #dc3545;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
        }

        .summary-section {
            background: white;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        }

        .summary-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 20px;
        }

        .stat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .progress-section {
            margin-top: 20px;
        }

        .progress-label {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-weight: 500;
        }

        .progress {
            height: 25px;
            border-radius: 10px;
        }

        .progress-bar {
            border-radius: 10px;
            font-weight: 600;
        }

        @media (max-width: 768px) {
            .stat-grid {
                grid-template-columns: 1fr;
            }

            .header h1 {
                font-size: 1.8rem;
            }

            .chart-container, .table-container {
                padding: 15px;
            }
        }

        .export-btn {
            margin-top: 20px;
            padding: 10px 20px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1rem;
            transition: background 0.3s ease;
        }

        .export-btn:hover {
            background: #764ba2;
        }

        .nav-button {
            display: inline-block;
            margin-right: 10px;
        }

        .nav-button a {
            padding: 10px 20px;
            background: white;
            color: #667eea;
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .nav-button a:hover {
            background: #667eea;
            color: white;
        }
    </style>
</head>
<body>
    <div class="container-fluid py-4">
        <!-- Header -->
        <div class="header">
            <h1><i class="fas fa-chart-line"></i> Alumni Analytics & Summary</h1>
            <p>Comprehensive statistics and insights about our alumni community</p>
            <div style="margin-top: 20px;">
                <div class="nav-button">
                    <a href="index.php"><i class="fas fa-home"></i> Home</a>
                </div>
                <div class="nav-button">
                    <a href="javascript:window.print()"><i class="fas fa-print"></i> Print</a>
                </div>
            </div>
        </div>

        <!-- Key Performance Indicators (KPIs) -->
        <div style="margin-bottom: 30px;">
            <h3 style="color: white; margin-bottom: 20px; font-weight: 700;"><i class="fas fa-chart-pie"></i> Key Performance Indicators</h3>
        </div>

        <!-- Summary Stats -->
        <div class="stat-grid">
            <div class="stat-card primary">
                <div class="stat-label"><i class="fas fa-users"></i> Total Alumni</div>
                <div class="stat-number"><?php echo $totalAlumni; ?></div>
                <div class="stat-percentage">Complete Database</div>
            </div>

            <div class="stat-card success">
                <div class="stat-label"><i class="fas fa-briefcase"></i> Employed</div>
                <div class="stat-number"><?php echo $employedCount; ?></div>
                <div class="stat-percentage"><?php echo $employedPercentage; ?>% Employment Rate</div>
            </div>

            <div class="stat-card danger">
                <div class="stat-label"><i class="fas fa-search"></i> Unemployed</div>
                <div class="stat-number"><?php echo $unemployedCount; ?></div>
                <div class="stat-percentage"><?php echo $unemployedPercentage; ?>% of total</div>
            </div>

            <div class="stat-card info">
                <div class="stat-label"><i class="fas fa-question-circle"></i> Not Specified</div>
                <div class="stat-number"><?php echo $notSpecifiedCount; ?></div>
                <div class="stat-percentage"><?php echo $notSpecifiedPercentage; ?>% Status Unknown</div>
            </div>
        </div>

        <!-- Gender Statistics Summary -->
        <div style="margin-top: 30px; margin-bottom: 30px;">
            <h3 style="color: white; margin-bottom: 20px; font-weight: 700;"><i class="fas fa-user-friends"></i> Alumni Demographics</h3>
        </div>

        <div class="stat-grid">
            <div class="stat-card primary">
                <div class="stat-label"><i class="fas fa-mars"></i> Male Alumni</div>
                <div class="stat-number"><?php echo $maleCount; ?></div>
                <div class="stat-percentage"><?php echo $malePercentage; ?>% of total</div>
            </div>

            <div class="stat-card warning">
                <div class="stat-label"><i class="fas fa-venus"></i> Female Alumni</div>
                <div class="stat-number"><?php echo $femaleCount; ?></div>
                <div class="stat-percentage"><?php echo $femalePercentage; ?>% of total</div>
            </div>

            <div class="stat-card info">
                <div class="stat-label"><i class="fas fa-genderless"></i> Other Gender</div>
                <div class="stat-number"><?php echo $otherGenderCount; ?></div>
                <div class="stat-percentage"><?php echo round(($otherGenderCount / $totalAlumni) * 100, 2); ?>% of total</div>
            </div>

            <div class="stat-card success">
                <div class="stat-label"><i class="fas fa-graduation-cap"></i> Departments</div>
                <div class="stat-number"><?php echo count($byDepartment); ?></div>
                <div class="stat-percentage">Total Programs</div>
            </div>
        </div>

        <!-- Alumni Summary Analytics -->
        <div style="margin-top: 30px; margin-bottom: 30px;">
            <h3 style="color: white; margin-bottom: 20px; font-weight: 700;"><i class="fas fa-chart-line"></i> Alumni Summary Analytics</h3>
        </div>

        <!-- Gender-Employment Cross Analysis -->
        <div style="margin-bottom: 30px;">
            <h4 style="color: white; margin-bottom: 15px; font-weight: 600;"><i class="fas fa-venus-mars"></i> Gender & Employment Status Summary</h4>
        </div>

        <div class="stat-grid">
            <!-- Male Employed -->
            <div class="stat-card success">
                <div class="stat-label"><i class="fas fa-mars" style="color: #667eea;"></i> Male Employed</div>
                <div class="stat-number"><?php echo $maleEmployed; ?></div>
                <div class="stat-percentage"><?php echo $maleCount > 0 ? round(($maleEmployed / $maleCount) * 100, 2) : 0; ?>% of Male Alumni</div>
            </div>

            <!-- Male Unemployed -->
            <div class="stat-card danger">
                <div class="stat-label"><i class="fas fa-mars" style="color: #667eea;"></i> Male Unemployed</div>
                <div class="stat-number"><?php echo $maleUnemployed; ?></div>
                <div class="stat-percentage"><?php echo $maleCount > 0 ? round(($maleUnemployed / $maleCount) * 100, 2) : 0; ?>% of Male Alumni</div>
            </div>

            <!-- Female Employed -->
            <div class="stat-card success">
                <div class="stat-label"><i class="fas fa-venus" style="color: #e74c3c;"></i> Female Employed</div>
                <div class="stat-number"><?php echo $femaleEmployed; ?></div>
                <div class="stat-percentage"><?php echo $femaleCount > 0 ? round(($femaleEmployed / $femaleCount) * 100, 2) : 0; ?>% of Female Alumni</div>
            </div>

            <!-- Female Unemployed -->
            <div class="stat-card danger">
                <div class="stat-label"><i class="fas fa-venus" style="color: #e74c3c;"></i> Female Unemployed</div>
                <div class="stat-number"><?php echo $femaleUnemployed; ?></div>
                <div class="stat-percentage"><?php echo $femaleCount > 0 ? round(($femaleUnemployed / $femaleCount) * 100, 2) : 0; ?>% of Female Alumni</div>
            </div>
        </div>

        <!-- Detailed Summary Table -->
        <div class="summary-section" style="margin-top: 30px;">
            <h4 style="margin-bottom: 20px;"><i class="fas fa-table"></i> Comprehensive Gender & Employment Summary</h4>
            <div class="table-responsive">
                <table class="table table-hover table-bordered">
                    <thead style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                        <tr>
                            <th style="color: white;"><strong>Category</strong></th>
                            <th style="color: white; text-align: center;"><strong>Employed</strong></th>
                            <th style="color: white; text-align: center;"><strong>Unemployed</strong></th>
                            <th style="color: white; text-align: center;"><strong>Not Specified</strong></th>
                            <th style="color: white; text-align: center;"><strong>Total</strong></th>
                            <th style="color: white; text-align: center;"><strong>Employment Rate</strong></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr style="background: #f8f9fa;">
                            <td><strong><i class="fas fa-mars" style="color: #667eea;"></i> Male</strong></td>
                            <td style="text-align: center;"><span class="badge bg-success" style="font-size: 0.95rem;"><?php echo $maleEmployed; ?></span></td>
                            <td style="text-align: center;"><span class="badge bg-danger" style="font-size: 0.95rem;"><?php echo $maleUnemployed; ?></span></td>
                            <td style="text-align: center;"><span class="badge bg-secondary" style="font-size: 0.95rem;"><?php echo $maleNotSpecified; ?></span></td>
                            <td style="text-align: center;"><strong><?php echo $maleCount; ?></strong></td>
                            <td style="text-align: center;"><strong style="color: #28a745;"><?php echo $maleCount > 0 ? round(($maleEmployed / $maleCount) * 100, 2) : 0; ?>%</strong></td>
                        </tr>
                        <tr>
                            <td><strong><i class="fas fa-venus" style="color: #e74c3c;"></i> Female</strong></td>
                            <td style="text-align: center;"><span class="badge bg-success" style="font-size: 0.95rem;"><?php echo $femaleEmployed; ?></span></td>
                            <td style="text-align: center;"><span class="badge bg-danger" style="font-size: 0.95rem;"><?php echo $femaleUnemployed; ?></span></td>
                            <td style="text-align: center;"><span class="badge bg-secondary" style="font-size: 0.95rem;"><?php echo $femaleNotSpecified; ?></span></td>
                            <td style="text-align: center;"><strong><?php echo $femaleCount; ?></strong></td>
                            <td style="text-align: center;"><strong style="color: #28a745;"><?php echo $femaleCount > 0 ? round(($femaleEmployed / $femaleCount) * 100, 2) : 0; ?>%</strong></td>
                        </tr>
                        <tr style="background: #f8f9fa;">
                            <td><strong><i class="fas fa-genderless" style="color: #95a5a6;"></i> Other</strong></td>
                            <td style="text-align: center;"><span class="badge bg-success" style="font-size: 0.95rem;"><?php echo $otherEmployed; ?></span></td>
                            <td style="text-align: center;"><span class="badge bg-danger" style="font-size: 0.95rem;"><?php echo $otherUnemployed; ?></span></td>
                            <td style="text-align: center;"><span class="badge bg-secondary" style="font-size: 0.95rem;"><?php echo $otherNotSpecified; ?></span></td>
                            <td style="text-align: center;"><strong><?php echo $otherGenderCount; ?></strong></td>
                            <td style="text-align: center;"><strong style="color: #28a745;"><?php echo $otherGenderCount > 0 ? round(($otherEmployed / $otherGenderCount) * 100, 2) : 0; ?>%</strong></td>
                        </tr>
                        <tr style="background: #e8eef7;">
                            <td><strong><i class="fas fa-chart-pie"></i> Overall Total</strong></td>
                            <td style="text-align: center;"><span class="badge bg-success" style="font-size: 0.95rem; padding: 8px 12px;"><?php echo $employedCount; ?></span></td>
                            <td style="text-align: center;"><span class="badge bg-danger" style="font-size: 0.95rem; padding: 8px 12px;"><?php echo $unemployedCount; ?></span></td>
                            <td style="text-align: center;"><span class="badge bg-secondary" style="font-size: 0.95rem; padding: 8px 12px;"><?php echo $notSpecifiedCount; ?></span></td>
                            <td style="text-align: center;"><strong><?php echo $totalAlumni; ?></strong></td>
                            <td style="text-align: center;"><strong style="color: #28a745; font-size: 1.1rem;"><?php echo $employedPercentage; ?>%</strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Gender Statistics -->
        <div class="chart-container">
            <h3 class="chart-title"><i class="fas fa-genderless"></i> Gender Distribution</h3>
            <div class="row">
                <div class="col-md-6">
                    <canvas id="genderChart"></canvas>
                </div>
                <div class="col-md-6">
                    <div class="summary-section" style="margin-bottom: 0;">
                        <h5>Gender Breakdown</h5>
                        <table class="table table-borderless">
                            <tbody>
                                <tr>
                                    <td><strong><i class="fas fa-mars"></i> Male:</strong></td>
                                    <td><?php echo $maleCount; ?> (<?php echo $malePercentage; ?>%)</td>
                                </tr>
                                <tr>
                                    <td><strong><i class="fas fa-venus"></i> Female:</strong></td>
                                    <td><?php echo $femaleCount; ?> (<?php echo $femalePercentage; ?>%)</td>
                                </tr>
                                <tr>
                                    <td><strong><i class="fas fa-genderless"></i> Other:</strong></td>
                                    <td><?php echo $otherGenderCount; ?> (<?php echo round(($otherGenderCount / $totalAlumni) * 100, 2); ?>%)</td>
                                </tr>
                            </tbody>
                        </table>

                        <div class="progress-section">
                            <div class="progress-label">
                                <span>Male Distribution</span>
                                <span><?php echo $malePercentage; ?>%</span>
                            </div>
                            <div class="progress">
                                <div class="progress-bar" style="width: <?php echo $malePercentage; ?>%; background: #667eea;"></div>
                            </div>

                            <div class="progress-label" style="margin-top: 15px;">
                                <span>Female Distribution</span>
                                <span><?php echo $femalePercentage; ?>%</span>
                            </div>
                            <div class="progress">
                                <div class="progress-bar" style="width: <?php echo $femalePercentage; ?>%; background: #e74c3c;"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Employment Status -->
        <div class="chart-container">
            <h3 class="chart-title"><i class="fas fa-briefcase"></i> Employment Status</h3>
            <div class="row">
                <div class="col-md-6">
                    <canvas id="employmentChart"></canvas>
                </div>
                <div class="col-md-6">
                    <div class="summary-section" style="margin-bottom: 0;">
                        <h5>Employment Summary</h5>
                        <table class="table table-borderless">
                            <tbody>
                                <tr>
                                    <td><strong><i class="fas fa-check-circle" style="color: #28a745;"></i> Employed:</strong></td>
                                    <td><?php echo $employedCount; ?> (<?php echo $employedPercentage; ?>%)</td>
                                </tr>
                                <tr>
                                    <td><strong><i class="fas fa-times-circle" style="color: #dc3545;"></i> Unemployed:</strong></td>
                                    <td><?php echo $unemployedCount; ?> (<?php echo $unemployedPercentage; ?>%)</td>
                                </tr>
                                <tr>
                                    <td><strong><i class="fas fa-question-circle"></i> Not Specified:</strong></td>
                                    <td><?php echo $notSpecifiedCount; ?> (<?php echo round(($notSpecifiedCount / $totalAlumni) * 100, 2); ?>%)</td>
                                </tr>
                            </tbody>
                        </table>

                        <div class="progress-section">
                            <div class="progress-label">
                                <span>Employed</span>
                                <span><?php echo $employedPercentage; ?>%</span>
                            </div>
                            <div class="progress">
                                <div class="progress-bar" style="width: <?php echo $employedPercentage; ?>%; background: #28a745;"></div>
                            </div>

                            <div class="progress-label" style="margin-top: 15px;">
                                <span>Unemployed</span>
                                <span><?php echo $unemployedPercentage; ?>%</span>
                            </div>
                            <div class="progress">
                                <div class="progress-bar" style="width: <?php echo $unemployedPercentage; ?>%; background: #dc3545;"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Gender & Employment Status Cross-Tabulation -->
        <div class="chart-container">
            <h3 class="chart-title"><i class="fas fa-chart-bar"></i> Gender & Employment Status Analysis</h3>
            <div class="row">
                <div class="col-md-6">
                    <canvas id="genderEmploymentChart"></canvas>
                </div>
                <div class="col-md-6">
                    <div class="summary-section" style="margin-bottom: 0;">
                        <h5>Cross-Tabulation Summary</h5>
                        <table class="table table-borderless table-sm">
                            <thead>
                                <tr>
                                    <th>Category</th>
                                    <th>Employed</th>
                                    <th>Unemployed</th>
                                    <th>Not Specified</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><strong><i class="fas fa-mars" style="color: #667eea;"></i> Male</strong></td>
                                    <td><span class="badge bg-success"><?php echo $maleEmployed; ?></span></td>
                                    <td><span class="badge bg-danger"><?php echo $maleUnemployed; ?></span></td>
                                    <td><span class="badge bg-secondary"><?php echo $maleNotSpecified; ?></span></td>
                                </tr>
                                <tr>
                                    <td><strong><i class="fas fa-venus" style="color: #e74c3c;"></i> Female</strong></td>
                                    <td><span class="badge bg-success"><?php echo $femaleEmployed; ?></span></td>
                                    <td><span class="badge bg-danger"><?php echo $femaleUnemployed; ?></span></td>
                                    <td><span class="badge bg-secondary"><?php echo $femaleNotSpecified; ?></span></td>
                                </tr>
                                <tr>
                                    <td><strong><i class="fas fa-genderless" style="color: #95a5a6;"></i> Other</strong></td>
                                    <td><span class="badge bg-success"><?php echo $otherEmployed; ?></span></td>
                                    <td><span class="badge bg-danger"><?php echo $otherUnemployed; ?></span></td>
                                    <td><span class="badge bg-secondary"><?php echo $otherNotSpecified; ?></span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Department Statistics -->
        <div class="chart-container">
            <h3 class="chart-title"><i class="fas fa-building"></i> Alumni by Department</h3>
            <canvas id="departmentChart" style="max-height: 400px;"></canvas>
        </div>

        <!-- Graduation Year Statistics -->
        <div class="chart-container">
            <h3 class="chart-title"><i class="fas fa-graduation-cap"></i> Alumni by Graduation Year & Employment Trend</h3>
            <canvas id="graduationChart"></canvas>
        </div>

        <!-- Top Companies Section -->
        <div class="chart-container">
            <h3 class="chart-title"><i class="fas fa-building"></i> Top Companies Employing Our Alumni</h3>
            <div class="row">
                <div class="col-md-8">
                    <canvas id="companiesChart"></canvas>
                </div>
                <div class="col-md-4">
                    <div class="summary-section" style="margin-bottom: 0;">
                        <h5><i class="fas fa-star"></i> Top 10 Employers</h5>
                        <div style="max-height: 400px; overflow-y: auto;">
                            <table class="table table-borderless table-sm">
                                <tbody>
                                    <?php foreach ($topCompanies as $company => $count): ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($company); ?></strong></td>
                                        <td><span class="badge bg-primary"><?php echo $count; ?> Alumni</span></td>
                                    </tr>
                                    <?php endforeach; ?>
                                    <?php if (empty($topCompanies)): ?>
                                    <tr>
                                        <td colspan="2" class="text-center text-muted">No company data available</td>
                                    </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Job Titles Distribution -->
        <div class="chart-container">
            <h3 class="chart-title"><i class="fas fa-briefcase"></i> Popular Job Titles Among Alumni</h3>
            <canvas id="jobTitlesChart"></canvas>
        </div>

        <!-- Detailed Tables -->
        <div class="table-container">
            <h3 class="chart-title"><i class="fas fa-table"></i> Employment Status Details</h3>
            <?php foreach ($byEmploymentStatus as $status => $alumni): ?>
                <div style="margin-bottom: 30px;">
                    <h5><?php echo ucfirst($status); ?> (<?php echo count($alumni); ?>)</h5>
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Department</th>
                                <th>Graduation Year</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($alumni as $person): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($person['first_name'] ?? '' . ' ' . $person['last_name'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($person['email'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($person['department'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($person['graduation_year'] ?? 'N/A'); ?></td>
                                    <td>
                                        <?php 
                                        $empStatus = $person['employment_status'] ?? 'Not Specified';
                                        if (strtolower($empStatus) === 'employed') {
                                            echo '<span class="badge-employed">Employed</span>';
                                        } elseif (strtolower($empStatus) === 'unemployed') {
                                            echo '<span class="badge-unemployed">Unemployed</span>';
                                        } else {
                                            echo '<span class="badge bg-secondary">Not Specified</span>';
                                        }
                                        ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <script>
        // Gender Chart
        const genderCtx = document.getElementById('genderChart')?.getContext('2d');
        if (genderCtx) {
            new Chart(genderCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Male', 'Female', 'Other'],
                    datasets: [{
                        data: [<?php echo $maleCount; ?>, <?php echo $femaleCount; ?>, <?php echo $otherGenderCount; ?>],
                        backgroundColor: ['#667eea', '#e74c3c', '#95a5a6'],
                        borderColor: ['#fff', '#fff', '#fff'],
                        borderWidth: 3
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 15,
                                font: { size: 13, weight: '500' }
                            }
                        }
                    }
                }
            });
        }

        // Employment Chart
        const employmentCtx = document.getElementById('employmentChart')?.getContext('2d');
        if (employmentCtx) {
            new Chart(employmentCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Employed', 'Unemployed', 'Not Specified'],
                    datasets: [{
                        data: [<?php echo $employedCount; ?>, <?php echo $unemployedCount; ?>, <?php echo $notSpecifiedCount; ?>],
                        backgroundColor: ['#28a745', '#dc3545', '#95a5a6'],
                        borderColor: ['#fff', '#fff', '#fff'],
                        borderWidth: 3
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 15,
                                font: { size: 13, weight: '500' }
                            }
                        }
                    }
                }
            });
        }

        // Gender & Employment Cross-Tabulation Chart
        const genderEmploymentCtx = document.getElementById('genderEmploymentChart')?.getContext('2d');
        if (genderEmploymentCtx) {
            new Chart(genderEmploymentCtx, {
                type: 'bar',
                data: {
                    labels: ['Male', 'Female', 'Other'],
                    datasets: [
                        {
                            label: 'Employed',
                            data: [<?php echo $maleEmployed; ?>, <?php echo $femaleEmployed; ?>, <?php echo $otherEmployed; ?>],
                            backgroundColor: '#28a745',
                            borderColor: '#28a745',
                            borderWidth: 1
                        },
                        {
                            label: 'Unemployed',
                            data: [<?php echo $maleUnemployed; ?>, <?php echo $femaleUnemployed; ?>, <?php echo $otherUnemployed; ?>],
                            backgroundColor: '#dc3545',
                            borderColor: '#dc3545',
                            borderWidth: 1
                        },
                        {
                            label: 'Not Specified',
                            data: [<?php echo $maleNotSpecified; ?>, <?php echo $femaleNotSpecified; ?>, <?php echo $otherNotSpecified; ?>],
                            backgroundColor: '#95a5a6',
                            borderColor: '#95a5a6',
                            borderWidth: 1
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 15,
                                font: { size: 13, weight: '500' }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1
                            }
                        }
                    }
                }
            });
        }

        // Department Chart
        const departmentCtx = document.getElementById('departmentChart')?.getContext('2d');
        if (departmentCtx) {
            new Chart(departmentCtx, {
                type: 'bar',
                data: {
                    labels: <?php echo json_encode(array_keys($byDepartment)); ?>,
                    datasets: [{
                        label: 'Number of Alumni',
                        data: <?php echo json_encode(array_values($byDepartment)); ?>,
                        backgroundColor: '#667eea',
                        borderColor: '#667eea',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    indexAxis: 'y',
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        x: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1
                            }
                        }
                    }
                }
            });
        }

        // Graduation Year Chart with Employment Trend
        const graduationCtx = document.getElementById('graduationChart')?.getContext('2d');
        if (graduationCtx) {
            new Chart(graduationCtx, {
                type: 'line',
                data: {
                    labels: <?php echo json_encode(array_keys($byGraduationYear)); ?>,
                    datasets: [{
                        label: 'Total Alumni',
                        data: <?php echo json_encode(array_values($byGraduationYear)); ?>,
                        borderColor: '#667eea',
                        backgroundColor: 'rgba(102, 126, 234, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#667eea',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 5,
                        pointHoverRadius: 7
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: true,
                            labels: {
                                padding: 15,
                                font: { size: 13, weight: '500' }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1
                            }
                        }
                    }
                }
            });
        }

        // Top Companies Chart
        const companiesCtx = document.getElementById('companiesChart')?.getContext('2d');
        if (companiesCtx) {
            new Chart(companiesCtx, {
                type: 'bar',
                data: {
                    labels: <?php echo json_encode(array_keys($topCompanies)); ?>,
                    datasets: [{
                        label: 'Number of Alumni',
                        data: <?php echo json_encode(array_values($topCompanies)); ?>,
                        backgroundColor: ['#667eea', '#764ba2', '#28a745', '#17a2b8', '#ffc107', '#dc3545', '#6f42c1', '#20c997', '#fd7e14', '#e83e8c'],
                        borderColor: ['#667eea', '#764ba2', '#28a745', '#17a2b8', '#ffc107', '#dc3545', '#6f42c1', '#20c997', '#fd7e14', '#e83e8c'],
                        borderWidth: 1
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        x: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1
                            }
                        }
                    }
                }
            });
        }

        // Job Titles Chart
        const jobTitlesCtx = document.getElementById('jobTitlesChart')?.getContext('2d');
        if (jobTitlesCtx) {
            new Chart(jobTitlesCtx, {
                type: 'bar',
                data: {
                    labels: <?php echo json_encode(array_keys($jobTitles)); ?>,
                    datasets: [{
                        label: 'Number of Alumni',
                        data: <?php echo json_encode(array_values($jobTitles)); ?>,
                        backgroundColor: '#667eea',
                        borderColor: '#667eea',
                        borderWidth: 1
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        x: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1
                            }
                        }
                    }
                }
            });
        }
    </script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>
