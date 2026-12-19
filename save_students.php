<?php
// ========================================
// SAVE STUDENT - PROCESS FORM SUBMISSION
// ========================================

// Start session for success/error messages
session_start();

// ========================================
// DATABASE CONNECTION
// ========================================

// Direct database connection (simplified)
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'student_portal';

$conn = mysqli_connect($host, $username, $password, $database);

// Check connection
if (!$conn) {
    $_SESSION['errors'] = array("Database connection failed: " . mysqli_connect_error());
    header("Location: form.php");
    exit();
}

// Set character set
mysqli_set_charset($conn, "utf8mb4");

// ========================================
// CHECK IF FORM WAS SUBMITTED
// ========================================

// Check if the form was submitted via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // ========================================
    // GET FORM DATA
    // ========================================
    
    // Get text data from $_POST
    $first_name = $_POST['first_name'] ?? '';
    $middle_name = $_POST['middle_name'] ?? '';
    $last_name = $_POST['last_name'] ?? '';
    $email = $_POST['email'] ?? '';
    $dob = $_POST['dob'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $address = $_POST['address'] ?? '';
    $state_origin = $_POST['state_origin'] ?? '';
    $local_gov = $_POST['local_gov'] ?? '';
    $next_of_kin = $_POST['next_of_kin'] ?? '';
    $jamb_score = $_POST['jamb_score'] ?? '';
    
    // Capitalize gender to match database
    $gender = ucfirst($gender);
    
    // ========================================
    // VALIDATE REQUIRED FIELDS
    // ========================================
    
    $errors = array();
    
    // Check required fields
    if (empty($first_name)) {
        $errors[] = "First Name is required";
    }
    if (empty($last_name)) {
        $errors[] = "Last Name is required";
    }
    if (empty($email)) {
        $errors[] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address";
    }
    if (empty($dob)) {
        $errors[] = "Date of Birth is required";
    }
    if (empty($gender)) {
        $errors[] = "Gender is required";
    }
    if (empty($phone)) {
        $errors[] = "Phone Number is required";
    }
    if (empty($state_origin)) {
        $errors[] = "State of Origin is required";
    }
    if (empty($local_gov)) {
        $errors[] = "Local Government is required";
    }
    if (empty($next_of_kin)) {
        $errors[] = "Next of Kin is required";
    }
    
    // ========================================
    // HANDLE IMAGE UPLOAD
    // ========================================
    
    $profile_image = null;
    
    // Check if file was uploaded
    if (isset($_FILES['upload_image']) && $_FILES['upload_image']['error'] === 0) {
        
        $file = $_FILES['upload_image'];
        $file_name = $file['name'];
        $file_tmp = $file['tmp_name'];
        $file_size = $file['size'];
        
        // Get file extension
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        
        // Allowed extensions
        $allowed_extensions = array('jpg', 'jpeg', 'png', 'gif');
        
        // Validate file type
        if (in_array($file_ext, $allowed_extensions)) {
            
            // Validate file size (max 2MB)
            if ($file_size <= 2097152) {
                
                // Generate unique filename
                $new_file_name = time() . '_' . uniqid() . '.' . $file_ext;
                // Save into the uploads/ folder next to this script. The full
                // path works on any server, and the folder name must match
                // exactly: Linux hosts treat "Uploads" and "uploads" as different.
                $upload_dir = __DIR__ . '/uploads';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }
                $upload_path = $upload_dir . '/' . $new_file_name;
                
                // Move uploaded file
                if (move_uploaded_file($file_tmp, $upload_path)) {
                    $profile_image = $new_file_name;
                } else {
                    $errors[] = "Failed to upload image. Please try again.";
                }
                
            } else {
                $errors[] = "Image file is too large. Maximum size is 2MB.";
            }
            
        } else {
            $errors[] = "Invalid file type. Only JPG, PNG, and GIF are allowed.";
        }
        
    }
    
    // ========================================
    // CHECK FOR DUPLICATE EMAIL
    // ========================================
    
    if (empty($errors)) {
        $check_email_query = "SELECT id FROM students WHERE email = ?";
        $stmt = mysqli_prepare($conn, $check_email_query);
        
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "s", $email);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_store_result($stmt);
            
            if (mysqli_stmt_num_rows($stmt) > 0) {
                $errors[] = "A student with this email already exists.";
            }
            mysqli_stmt_close($stmt);
        }
    }
    
    // ========================================
    // INSERT INTO DATABASE
    // ========================================
    
    if (empty($errors)) {
        
        // Prepare SQL query
        $sql = "INSERT INTO students (
            profile_image, 
            first_name, 
            middle_name, 
            last_name, 
            email, 
            dob, 
            gender, 
            phone, 
            address, 
            state_origin, 
            local_gov, 
            next_of_kin, 
            jamb_score,
            admission_status,
            created_at
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Undecided', NOW())";
        
        // Prepare statement
        $stmt = mysqli_prepare($conn, $sql);
        
        // Check if statement prepared successfully
        if (!$stmt) {
            $errors[] = "Database error: " . mysqli_error($conn);
        } else {
            
            // Bind parameters (13 parameters: 12 strings + 1 integer)
            mysqli_stmt_bind_param(
                $stmt, 
                "ssssssssssssi", 
                $profile_image,
                $first_name,
                $middle_name,
                $last_name,
                $email,
                $dob,
                $gender,
                $phone,
                $address,
                $state_origin,
                $local_gov,
                $next_of_kin,
                $jamb_score
            );
            
            // Execute query
            if (mysqli_stmt_execute($stmt)) {
                // Success!
                $_SESSION['success_message'] = "Student registered successfully!";
                header("Location: dashboard.php");
                exit();
            } else {
                // Database error
                $errors[] = "Database error: " . mysqli_error($conn);
            }
            
            mysqli_stmt_close($stmt);
        }
        
    }
    
    // ========================================
    // IF THERE ARE ERRORS
    // ========================================
    
    if (!empty($errors)) {
        // Store errors in session
        $_SESSION['errors'] = $errors;
        $_SESSION['form_data'] = $_POST;
        
        // Redirect back to form
        header("Location: form.php");
        exit();
    }
    
} else {
    // If someone accesses this file directly (not via POST)
    header("Location: dashboard.php");
    exit();
}

// Close database connection
mysqli_close($conn);
?>