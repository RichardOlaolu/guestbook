<?php

/**
 * Database Functions for Guestbook
 */

require_once __DIR__ . '/db_config.php';

/**
 * Add a new guest to the database
 * @param string $name Guest's name
 * @param string $email Guest's email (optional)
 * @param string $message Guest's message (optional)
 * @return array Status and message
 */
function addGuest($name, $email = '', $message = '')
{
    global $conn;
    
    $name = trim($name);
    $email = trim($email);
    $message = trim($message);
    
    if (empty($name)) {
        return ['status' => 'error', 'message' => 'Name is required.'];
    }
    
    // Sanitize inputs
    $name = htmlspecialchars($name);
    
    // Use prepared statement to prevent SQL injection
    $stmt = $conn->prepare("INSERT INTO guests (name) VALUES (?)");
    
    if (!$stmt) {
        return ['status' => 'error', 'message' => 'Database error: ' . $conn->error];
    }
    
    $stmt->bind_param("s", $name);
    
    if ($stmt->execute()) {
        $stmt->close();
        return ['status' => 'success', 'message' => 'Guest added successfully!'];
    } else {
        $error = $stmt->error;
        $stmt->close();
        return ['status' => 'error', 'message' => 'Error adding guest: ' . $error];
    }
}

/**
 * Check if a guest name exists in the database
 * @param string $inputName Name to check
 * @return array Status and message
 */
function checkGuestExists($inputName)
{
    global $conn;
    
    $inputName = trim($inputName);
    
    if (empty($inputName)) {
        return ['status' => 'empty', 'message' => 'Please enter a name to check.'];
    }
    
    // Use prepared statement
    $stmt = $conn->prepare("SELECT id, name FROM guests WHERE LOWER(name) = LOWER(?)");
    
    if (!$stmt) {
        return ['status' => 'error', 'message' => 'Database error: ' . $conn->error];
    }
    
    $stmt->bind_param("s", $inputName);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $stmt->close();
        return [
            'status' => 'found',
            'message' => 'Welcome, ' . htmlspecialchars($row['name']) . ' you\'re on the list!'
        ];
    } else {
        $stmt->close();
        return [
            'status' => 'not_found',
            'message' => 'Sorry, ' . htmlspecialchars($inputName) . ' not on the list.'
        ];
    }
}

/**
 * Get all guests from the database
 * @return array List of guests
 */
function getAllGuests()
{
    global $conn;
    
    $result = $conn->query("SELECT id, name, created_at FROM guests ORDER BY created_at DESC");
    
    if (!$result) {
        return [];
    }
    
    $guests = [];
    while ($row = $result->fetch_assoc()) {
        $guests[] = $row;
    }
    
    return $guests;
}

/**
 * Delete a guest from the database
 * @param int $id Guest ID
 * @return array Status and message
 */
function deleteGuest($id)
{
    global $conn;
    
    $id = intval($id);
    
    $stmt = $conn->prepare("DELETE FROM guests WHERE id = ?");
    
    if (!$stmt) {
        return ['status' => 'error', 'message' => 'Database error: ' . $conn->error];
    }
    
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $stmt->close();
        return ['status' => 'success', 'message' => 'Guest deleted successfully!'];
    } else {
        $error = $stmt->error;
        $stmt->close();
        return ['status' => 'error', 'message' => 'Error deleting guest: ' . $error];
    }
}

?>
