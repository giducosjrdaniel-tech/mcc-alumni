<?php
session_start(); // Start the session
header('Content-Type: application/json'); // Set the content type to JSON
if (ob_get_length()) {
    ob_clean();
}
$response = array(); // Initialize response array

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ensure ID is provided
    if (!isset($_POST['id']) || empty($_POST['id'])) {
        $response['status'] = 'error';
        $response['message'] = 'ID is required.';
        echo json_encode($response);
        exit;
    }

    // Include FirebaseRDB class and initialize
    require_once 'includes/mysqlRDB.php';
    require_once 'includes/config.php'; // Include your updated config file
    $firebase = new mysqlRDB();

    // Extract ID to delete
    $id = $_POST['id'];

    // Function to move alumni data to deleted_alumni node in Firebase
    function moveAlumniDataToDeleted($firebase, $id) {
        $table = 'alumni';
        $deletedTable = 'deleted_alumni';

        // Retrieve the alumni data
        $alumniData = $firebase->retrieve($table . '/' . $id);
        $alumniData = json_decode($alumniData, true);

        if ($alumniData) {
            // Debug: Log the data being moved
            error_log('Alumni data to move: ' . print_r($alumniData, true));

            // Insert the data into deleted_alumni node
            // Ensure the path is correct and outside the alumni node
            $result = $firebase->update($deletedTable, $id, $alumniData);
            return $result !== false;
        } else {
            // Debug: Log if data retrieval failed
            error_log('Failed to retrieve alumni data for ID: ' . $id);
        }
        return false;
    }

    // Function to delete alumni data from Firebase
    function deleteAlumniDataFromFirebase($firebase, $id) {
        $table = 'alumni'; // Assuming 'alumni' is your Firebase database node for alumni data
        $result = $firebase->delete($table, $id);
        return $result !== false;
    }

    // Function to delete alumni data from MySQL
    function deleteAlumniDataFromMySQL($id) {
        try {
            $mysqlConn = getMySQLConnection();
            if (!$mysqlConn) {
                return false;
            }

            $query = "DELETE FROM applicant WHERE unique_id = ?";
            $stmt = $mysqlConn->prepare($query);
            if (!$stmt) {
                error_log('MySQL prepare failed: ' . $mysqlConn->error);
                $mysqlConn->close();
                return false;
            }

            $stmt->bind_param("s", $id);
            $result = $stmt->execute();
            if ($stmt->error) {
                error_log('MySQL execute failed: ' . $stmt->error);
            }
            $stmt->close();
            $mysqlConn->close();
            return $result;
        } catch (mysqli_sql_exception $exception) {
            error_log('MySQL exception: ' . $exception->getMessage());
            return false;
        }
    }

    // Move alumni data to deleted_alumni node
    $moveResult = moveAlumniDataToDeleted($firebase, $id);

    // Perform delete in Firebase
    $firebaseResult = deleteAlumniDataFromFirebase($firebase, $id);

    // Perform delete in MySQL
    $mysqlResult = deleteAlumniDataFromMySQL($id);

    // Check results
    if (!$moveResult) {
        $response['status'] = 'error';
        $response['message'] = 'Failed to move alumni data to deleted_alumni.';
    } elseif (!$firebaseResult) {
        $response['status'] = 'error';
        $response['message'] = 'Failed to delete alumni data from Firebase.';
        error_log('Firebase error: Failed to delete alumni data.');
    } else {
        // Firebase delete succeeded - this is a success
        // MySQL delete is optional, so we don't fail on it
        $response['status'] = 'success';
        $response['message'] = 'Alumni data deleted successfully!';
        
        if (!$mysqlResult) {
            error_log('MySQL warning: Failed to delete alumni data, but Firebase delete succeeded.');
        }
    }
} else {
    $response['status'] = 'error';
    $response['message'] = 'Invalid request method.';
}

// Output JSON response
echo json_encode($response);
exit;