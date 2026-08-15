<?php
require_once 'includes/mysqlRDB.php';

require_once 'includes/config.php'; // Include your config file

$firebase = new mysqlRDB();

$data = $firebase->retrieve("survey_set");
$data = json_decode($data, true);

if (is_array($data)) {
    foreach ($data as $id => $survey) {
        // Calculate survey status
        $startDate = strtotime($survey['survey_start']);
        $endDate = strtotime($survey['survey_end']);
        $today = strtotime(date('Y-m-d'));
        
        if ($today < $startDate) {
            $status = 'Draft';
            $statusBadge = '<span class="badge-status badge-draft"><i class="fa fa-clock-o"></i> Draft</span>';
        } elseif ($today >= $startDate && $today <= $endDate) {
            $status = 'Active';
            $statusBadge = '<span class="badge-status badge-active"><i class="fa fa-check-circle"></i> Active</span>';
        } else {
            $status = 'Inactive';
            $statusBadge = '<span class="badge-status badge-inactive"><i class="fa fa-times-circle"></i> Closed</span>';
        }
        
        // Truncate description to 80 characters
        $description = substr($survey['survey_desc'], 0, 80);
        if (strlen($survey['survey_desc']) > 80) {
            $description .= '...';
        }
        
        echo "<tr>
                <td><strong><i class=\"fa fa-clipboard\"></i> " . htmlspecialchars($survey['survey_title']) . "</strong></td>
                <td><small style=\"color: #666;\">" . htmlspecialchars($description) . "</small></td>
                <td><span style=\"color: #666;\"><i class=\"fa fa-calendar\"></i> " . htmlspecialchars($survey['survey_start']) . "</span></td>
                <td><span style=\"color: #666;\"><i class=\"fa fa-calendar\"></i> " . htmlspecialchars($survey['survey_end']) . "</span></td>
                <td>" . $statusBadge . "</td>
                <td>
                    <div class=\"btn-tools\">
                        <a class=\"btn btn-sm btn-edit open-modal\" data-id=\"" . htmlspecialchars($id) . "\" title=\"Edit Survey\">
                            <i class=\"fa fa-pencil\"></i> Edit
                        </a>
                        <a class=\"btn btn-sm btn-delete open-delete\" data-id=\"" . htmlspecialchars($id) . "\" title=\"Delete Survey\">
                            <i class=\"fa fa-trash\"></i> Delete
                        </a>
                    </div>
                </td>
              </tr>";
    }
} else {
    echo "<tr><td colspan=\"6\" style=\"text-align: center; padding: 40px;\">
            <i class=\"fa fa-inbox\" style=\"font-size: 48px; color: #ddd; margin-bottom: 20px; display: block;\"></i>
            <p style=\"color: #999; font-size: 16px;\">No surveys created yet. <a href=\"#addnew\" data-toggle=\"modal\" style=\"color: #9b2c2c; font-weight: 600;\">Create one now</a></p>
          </td></tr>";
}
?>
