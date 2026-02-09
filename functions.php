<?php
// CRUD Operations

// Create
function createEmployee($name, $email, $position) {
    try {
        $db = getDbConnection();
        $stmt = $db->prepare("INSERT INTO employees (name, email, position) VALUES (?, ?, ?)");
        return $stmt->execute([$name, $email, $position]);
    } catch (PDOException $e) {
        error_log("Create error: " . $e->getMessage());
        return false;
    }
}

// Read All
function getAllEmployees() {
    try {
        $db = getDbConnection();
        $stmt = $db->query("SELECT * FROM employees ORDER BY id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Read error: " . $e->getMessage());
        return [];
    }
}

// Read One
function getEmployeeById($id) {
    try {
        $db = getDbConnection();
        $stmt = $db->prepare("SELECT * FROM employees WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Read error: " . $e->getMessage());
        return null;
    }
}

// Update
function updateEmployee($id, $name, $email, $position) {
    try {
        $db = getDbConnection();
        $stmt = $db->prepare("UPDATE employees SET name = ?, email = ?, position = ? WHERE id = ?");
        return $stmt->execute([$name, $email, $position, $id]);
    } catch (PDOException $e) {
        error_log("Update error: " . $e->getMessage());
        return false;
    }
}

// Delete
function deleteEmployee($id) {
    try {
        $db = getDbConnection();
        $stmt = $db->prepare("DELETE FROM employees WHERE id = ?");
        return $stmt->execute([$id]);
    } catch (PDOException $e) {
        error_log("Delete error: " . $e->getMessage());
        return false;
    }
}
?>
