<?php
/**
 * @var mysqli $conn
 */

// ========================================
// STEP 1: START SESSION
// ========================================
// Sessions allow us to store temporary messages
session_start();

// ========================================
// STEP 2: DATABASE CONNECTION
// ========================================
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'student_portal';

$conn = mysqli_connect($host, $username, $password, $database);

// Check if connection worked
if (!$conn) {
    $_SESSION['errors'] = array("Database connection failed: " . mysqli_connect_error());
    header("Location: dashboard.php");
    exit();
}

// ========================================
// STEP 3: CHECK IF FORM WAS SUBMITTED
// ========================================
// Only process if the request method is POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // ========================================
    // STEP 4: GET FORM DATA
    // ========================================
    // Get the student ID and new status from the form
    $student_id = isset($_POST['student_id']) ? (int)$_POST['student_id'] : 0;
    $admission_status = isset($_POST['admission_status']) ? $_POST['admission_status'] : '';
    
    // ========================================
    // STEP 5: VALIDATE DATA
    // ========================================
    // Check if student ID is valid
    if ($student_id <= 0) {
        $_SESSION['errors'] = array("Invalid student ID");
        header("Location: dashboard.php");
        exit();
    }
    
    // Check if status was selected
    if (empty($admission_status)) {
        $_SESSION['errors'] = array("Please select an admission status");
        header("Location: view.php?id=" . $student_id);
        exit();
    }
    
    // Check if status is valid (security)
    $valid_statuses = array('Admitted', 'Undecided', 'Rejected');
    if (!in_array($admission_status, $valid_statuses)) {
        $_SESSION['errors'] = array("Invalid admission status");
        header("Location: view.php?id=" . $student_id);
        exit();
    }
    
    // ========================================
    // STEP 6: UPDATE DATABASE
    // ========================================
    // SQL query to update the status
    $sql = "UPDATE students SET admission_status = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    
    // Check if statement was prepared correctly
    if (!$stmt) {
        $_SESSION['errors'] = array("Database error: " . mysqli_error($conn));
        header("Location: view.php?id=" . $student_id);
        exit();
    }
    
    // Bind parameters: "si" means string + integer
    mysqli_stmt_bind_param($stmt, "si", $admission_status, $student_id);
    
    // ========================================
    // STEP 7: EXECUTE THE UPDATE
    // ========================================
    if (mysqli_stmt_execute($stmt)) {
        // SUCCESS! Status updated
        $_SESSION['success_message'] = "Admission status updated successfully!";
        header("Location: view.php?id=" . $student_id);
        exit();
    } else {
        // ERROR! Something went wrong
        $_SESSION['errors'] = array("Failed to update status: " . mysqli_error($conn));
        header("Location: view.php?id=" . $student_id);
        exit();
    }
    
    // Close the statement
    mysqli_stmt_close($stmt);
    
} else {
    // ========================================
    // STEP 8: IF ACCESSED DIRECTLY (NOT VIA POST)
    // ========================================
    // If someone types update.php in the browser without submitting form
    header("Location: dashboard.php");
    exit();
}

// Close database connection
mysqli_close($conn);
?>