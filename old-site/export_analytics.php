<?php
session_start();
require_once 'includes/mysqlRDB.php';
require_once 'includes/config.php';

$firebase = new mysqlRDB();

// Get export type from request
$exportType = $_GET['type'] ?? 'summary';

// Retrieve alumni data from Firebase
$alumniData = $firebase->retrieve("alumni");
$alumniData = json_decode($alumniData, true) ?? [];

// Set headers for CSV download
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="alumni_' . $exportType . '_' . date('Y-m-d_H-i-s') . '.csv"');

$output = fopen('php://output', 'w');

if ($exportType === 'detailed') {
    // Detailed alumni list export
    fputcsv($output, ['First Name', 'Last Name', 'Email', 'Department', 'Graduation Year', 'Gender', 'Employment Status', 'Phone', 'Current Company']);
    
    foreach ($alumniData as $alumni) {
        fputcsv($output, [
            $alumni['first_name'] ?? '',
            $alumni['last_name'] ?? '',
            $alumni['email'] ?? '',
            $alumni['department'] ?? '',
            $alumni['graduation_year'] ?? '',
            $alumni['gender'] ?? '',
            $alumni['employment_status'] ?? '',
            $alumni['phone'] ?? '',
            $alumni['current_company'] ?? ''
        ]);
    }
} else {
    // Summary statistics export
    $totalAlumni = count($alumniData);
    $maleCount = 0;
    $femaleCount = 0;
    $otherGenderCount = 0;
    $employedCount = 0;
    $unemployedCount = 0;
    $notSpecifiedCount = 0;
    $byDepartment = [];
    $byGraduationYear = [];

    foreach ($alumniData as $alumni) {
        $gender = $alumni['gender'] ?? 'Not Specified';
        if (strtolower($gender) === 'male') {
            $maleCount++;
        } elseif (strtolower($gender) === 'female') {
            $femaleCount++;
        } else {
            $otherGenderCount++;
        }

        $employmentStatus = $alumni['employment_status'] ?? 'Not Specified';
        if (strtolower($employmentStatus) === 'employed') {
            $employedCount++;
        } elseif (strtolower($employmentStatus) === 'unemployed') {
            $unemployedCount++;
        } else {
            $notSpecifiedCount++;
        }

        $department = $alumni['department'] ?? 'Not Specified';
        if (!isset($byDepartment[$department])) {
            $byDepartment[$department] = 0;
        }
        $byDepartment[$department]++;

        $gradYear = $alumni['graduation_year'] ?? 'Not Specified';
        if (!isset($byGraduationYear[$gradYear])) {
            $byGraduationYear[$gradYear] = 0;
        }
        $byGraduationYear[$gradYear]++;
    }

    // Write summary data
    fputcsv($output, ['Alumni Analytics Summary']);
    fputcsv($output, ['Generated Date', date('Y-m-d H:i:s')]);
    fputcsv($output, []);

    fputcsv($output, ['Overall Statistics']);
    fputcsv($output, ['Total Alumni', $totalAlumni]);
    fputcsv($output, ['Employed', $employedCount, 'Percentage', round(($employedCount / $totalAlumni) * 100, 2) . '%']);
    fputcsv($output, ['Unemployed', $unemployedCount, 'Percentage', round(($unemployedCount / $totalAlumni) * 100, 2) . '%']);
    fputcsv($output, ['Not Specified', $notSpecifiedCount, 'Percentage', round(($notSpecifiedCount / $totalAlumni) * 100, 2) . '%']);
    fputcsv($output, []);

    fputcsv($output, ['Gender Distribution']);
    fputcsv($output, ['Male', $maleCount, 'Percentage', round(($maleCount / $totalAlumni) * 100, 2) . '%']);
    fputcsv($output, ['Female', $femaleCount, 'Percentage', round(($femaleCount / $totalAlumni) * 100, 2) . '%']);
    fputcsv($output, ['Other', $otherGenderCount, 'Percentage', round(($otherGenderCount / $totalAlumni) * 100, 2) . '%']);
    fputcsv($output, []);

    fputcsv($output, ['By Department']);
    fputcsv($output, ['Department', 'Count']);
    foreach ($byDepartment as $dept => $count) {
        fputcsv($output, [$dept, $count]);
    }
    fputcsv($output, []);

    fputcsv($output, ['By Graduation Year']);
    fputcsv($output, ['Year', 'Count']);
    ksort($byGraduationYear);
    foreach ($byGraduationYear as $year => $count) {
        fputcsv($output, [$year, $count]);
    }
}

fclose($output);
exit();
?>
