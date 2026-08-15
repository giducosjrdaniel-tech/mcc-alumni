<?php
session_start();
require_once 'includes/mysqlRDB.php';
require_once 'includes/config.php';

$firebase = new mysqlRDB();

// Retrieve alumni data
$alumniData = $firebase->retrieve("alumni");
$alumniData = json_decode($alumniData, true) ?? [];

// Get search parameters
$searchTerm = $_GET['search'] ?? '';
$searchField = $_GET['field'] ?? 'all';
$format = $_GET['format'] ?? 'csv';

// Filter alumni based on search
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

if ($format === 'pdf') {
    // Generate PDF
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="alumni_list_' . date('Y-m-d_H-i-s') . '.pdf"');
    
    // Simple HTML to PDF conversion (requires additional library, fallback to CSV)
    // For now, output as CSV with PDF header simulation
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="alumni_list_' . date('Y-m-d_H-i-s') . '.csv"');
} else {
    // CSV Export
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="alumni_search_results_' . date('Y-m-d_H-i-s') . '.csv"');
}

$output = fopen('php://output', 'w');

// Set UTF-8 BOM for Excel compatibility
fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

// Write header
fputcsv($output, [
    'First Name',
    'Last Name',
    'Email',
    'Department',
    'Graduation Year',
    'Gender',
    'Employment Status',
    'Phone',
    'Current Company',
    'Address',
    'City',
    'State',
    'Zip Code'
]);

// Write data rows
foreach ($filteredAlumni as $alumni) {
    fputcsv($output, [
        $alumni['first_name'] ?? '',
        $alumni['last_name'] ?? '',
        $alumni['email'] ?? '',
        $alumni['department'] ?? '',
        $alumni['graduation_year'] ?? '',
        $alumni['gender'] ?? '',
        $alumni['employment_status'] ?? '',
        $alumni['phone'] ?? '',
        $alumni['current_company'] ?? '',
        $alumni['address'] ?? '',
        $alumni['city'] ?? '',
        $alumni['state'] ?? '',
        $alumni['zip_code'] ?? ''
    ]);
}

fclose($output);
exit();
?>
