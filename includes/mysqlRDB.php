<?php
/**
 * MySQL Database Wrapper Class - Replaces Firebase
 * Provides similar methods to firebaseRDB but uses MySQL
 */
class mysqlRDB {
    private $conn;
    
    function __construct() {
        $this->conn = getMySQLConnection();
        if (!$this->conn) {
            throw new Exception("Failed to connect to MySQL database");
        }
    }

    /**
     * Insert data into a table
     * @param string $table Table name
     * @param array $data Data to insert
     * @return array|false Returns inserted data with ID or false on failure
     */
    public function insert($table, $data) {
        if (!is_array($data)) {
            return false;
        }

        $columns = array_keys($data);
        $values = array_values($data);
        
        $columnString = implode(", ", array_map(function($col) {
            return "`" . $this->conn->real_escape_string($col) . "`";
        }, $columns));
        
        $placeholders = implode(", ", array_fill(0, count($values), "?"));
        $table = preg_replace('/[^a-zA-Z0-9_]/', '', $table);
        
        $sql = "INSERT INTO `$table` ($columnString) VALUES ($placeholders)";
        
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            error_log("Prepare failed: " . $this->conn->error);
            return false;
        }

        $types = str_repeat('s', count($values));
        $stmt->bind_param($types, ...$values);
        
        if (!$stmt->execute()) {
            error_log("Execute failed: " . $stmt->error);
            $stmt->close();
            return false;
        }

        $insertedId = $this->conn->insert_id;
        $stmt->close();
        
        $data['id'] = $insertedId;
        return json_encode($data);
    }

    /**
     * Update data in a table
     * @param string $table Table name
     * @param string|int $uniqueID ID to identify the record
     * @param array $data Data to update
     * @return string JSON response
     */
    public function update($table, $uniqueID, $data) {
        if (!is_array($data)) {
            return json_encode(['error' => 'Invalid data']);
        }

        $table = preg_replace('/[^a-zA-Z0-9_]/', '', $table);
        $uniqueID = $this->conn->real_escape_string($uniqueID);
        
        $setParts = [];
        $values = [];
        
        foreach ($data as $key => $value) {
            if ($key !== 'id') {
                $setParts[] = "`" . $this->conn->real_escape_string($key) . "` = ?";
                $values[] = $value;
            }
        }
        
        if (empty($setParts)) {
            return json_encode(['error' => 'No data to update']);
        }

        $values[] = $uniqueID;
        $setString = implode(", ", $setParts);
        
        $sql = "UPDATE `$table` SET $setString WHERE id = ?";
        
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            error_log("Prepare failed: " . $this->conn->error);
            return json_encode(['error' => 'Update failed']);
        }

        $types = str_repeat('s', count($values));
        $stmt->bind_param($types, ...$values);
        
        if (!$stmt->execute()) {
            error_log("Execute failed: " . $stmt->error);
            $stmt->close();
            return json_encode(['error' => 'Update failed']);
        }

        $stmt->close();
        return json_encode($data);
    }

    /**
     * Delete data from a table
     * @param string $table Table name
     * @param string|int $uniqueID ID to identify the record
     * @return string JSON response
     */
    public function delete($table, $uniqueID) {
        $table = preg_replace('/[^a-zA-Z0-9_]/', '', $table);
        $uniqueID = $this->conn->real_escape_string($uniqueID);
        
        $sql = "DELETE FROM `$table` WHERE id = ?";
        
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            error_log("Prepare failed: " . $this->conn->error);
            return json_encode(['error' => 'Delete failed']);
        }

        $stmt->bind_param('s', $uniqueID);
        
        if (!$stmt->execute()) {
            error_log("Execute failed: " . $stmt->error);
            $stmt->close();
            return json_encode(['error' => 'Delete failed']);
        }

        $stmt->close();
        return json_encode(['success' => true]);
    }

    /**
     * Retrieve data from a table
     * @param string $dbPath Table or table/id path
     * @param string $queryKey Column name for WHERE clause
     * @param string $queryType EQUAL or LIKE
     * @param string $queryVal Value to search for
     * @return string JSON response
     */
    public function retrieve($dbPath, $queryKey = null, $queryType = null, $queryVal = null) {
        $pathParts = explode('/', trim($dbPath, '/'));
        $table = preg_replace('/[^a-zA-Z0-9_]/', '', $pathParts[0]);
        
        $sql = "SELECT * FROM `$table`";
        
        // If a specific ID is requested
        if (isset($pathParts[1]) && !isset($queryKey)) {
            $id = $this->conn->real_escape_string($pathParts[1]);
            $sql .= " WHERE id = ?";
            
            $stmt = $this->conn->prepare($sql);
            if (!$stmt) {
                error_log("Prepare failed: " . $this->conn->error);
                return json_encode([]);
            }
            
            $stmt->bind_param('s', $id);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows === 1) {
                $row = $result->fetch_assoc();
                $stmt->close();
                return json_encode($row);
            }
            $stmt->close();
            return json_encode([]);
        }
        
        // If query parameters are provided
        if (isset($queryKey) && isset($queryVal)) {
            $queryKey = $this->conn->real_escape_string($queryKey);
            
            if ($queryType === "EQUAL") {
                $sql .= " WHERE `$queryKey` = ?";
            } elseif ($queryType === "LIKE") {
                $sql .= " WHERE `$queryKey` LIKE ?";
                $queryVal = $queryVal . "%";
            }
            
            $stmt = $this->conn->prepare($sql);
            if (!$stmt) {
                error_log("Prepare failed: " . $this->conn->error);
                return json_encode([]);
            }
            
            $stmt->bind_param('s', $queryVal);
            $stmt->execute();
            $result = $stmt->get_result();
            
            $rows = [];
            while ($row = $result->fetch_assoc()) {
                $id = $row['id'] ?? uniqid();
                $rows[$id] = $row;
            }
            $stmt->close();
            return json_encode($rows);
        }
        
        // Return all records
        $result = $this->conn->query($sql);
        if (!$result) {
            error_log("Query failed: " . $this->conn->error);
            return json_encode([]);
        }
        
        $rows = [];
        while ($row = $result->fetch_assoc()) {
            $id = $row['id'] ?? uniqid();
            $rows[$id] = $row;
        }
        return json_encode($rows);
    }

    /**
     * Close database connection
     */
    public function close() {
        if ($this->conn) {
            $this->conn->close();
        }
    }
}
?>
