<?php
/**
 * @var mysqli $conn
 */

// Start session
session_start();

// Include header
include 'includes/header.php';

// Include database connection
include 'includes/config.php';

// ========================================
// DISPLAY SUCCESS/ERROR MESSAGES
// ========================================

if (isset($_SESSION['success_message'])) {
    echo '<div class="alert alert-success">✅ ' . $_SESSION['success_message'] . '</div>';
    unset($_SESSION['success_message']);
}

if (isset($_SESSION['errors'])) {
    echo '<div class="alert alert-danger">';
    echo '<ul>';
    foreach ($_SESSION['errors'] as $error) {
        echo '<li>' . htmlspecialchars($error) . '</li>';
    }
    echo '</ul>';
    echo '</div>';
    unset($_SESSION['errors']);
}

// ========================================
// GET STUDENT ID FROM URL
// ========================================

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$student_id = (int)$_GET['id'];

// ========================================
// FETCH STUDENT DATA
// ========================================

$sql = "SELECT id, profile_image, first_name, middle_name, last_name, 
        email, dob, gender, phone, address, state_origin, local_gov,
        next_of_kin, jamb_score, admission_status, created_at
        FROM students 
        WHERE id = ?";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    echo "Database error: " . mysqli_error($conn);
    include 'includes/footer.php';
    exit();
}

mysqli_stmt_bind_param($stmt, "i", $student_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$student = mysqli_fetch_assoc($result);

if (!$student) {
    header("Location: dashboard.php");
    exit();
}

mysqli_stmt_close($stmt);

// Format dates
$dob_formatted = date('F j, Y', strtotime($student['dob']));
$created_formatted = date('F j, Y g:i A', strtotime($student['created_at']));

// Build full name
$full_name = trim(
    $student['first_name'] . ' ' . 
    $student['middle_name'] . ' ' . 
    $student['last_name']
);
$full_name = preg_replace('/\s+/', ' ', $full_name);
?>

<!-- ========================================
     MAIN CONTAINER
     ======================================== -->
<main class="profile-container">

    <!-- Back Button -->
    <div class="back-button-wrapper">
        <a href="dashboard.php" class="btn-back">
            ← Back to Dashboard
        </a>
    </div>

    <!-- ========================================
         TOP ROW: PROFILE CARD + PERSONAL INFORMATION
         ======================================== -->
    <div class="top-row">

        <!-- LEFT: PROFILE CARD -->
        <aside class="profile-card">
            <?php if (!empty($student['profile_image'])): ?>
                <div class="profile-image-wrapper">
                    <img
                        src="uploads/<?php echo $student['profile_image']; ?>"
                        alt="<?php echo htmlspecialchars($full_name); ?>"
                        class="profile-image"
                    >
                </div>
            <?php else: ?>
                <div class="profile-image-placeholder">
                    👤
                </div>
            <?php endif; ?>
            
            <h2 class="profile-name"><?php echo htmlspecialchars($full_name); ?></h2>
            <span class="status-badge status-<?php echo strtolower($student['admission_status'] ?? 'undecided'); ?>">
                <?php echo $student['admission_status'] ?? 'Undecided'; ?>
            </span>
        </aside>

        <!-- RIGHT: PERSONAL INFORMATION -->
        <section class="info-section personal-info">
            <h3 class="section-heading">Personal Information</h3>

            <div class="section-body">
                <div class="info-row">
                    <span class="info-label">Email:</span>
                    <span class="info-value"><?php echo htmlspecialchars($student['email']); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Gender:</span>
                    <span class="info-value"><?php echo htmlspecialchars($student['gender']); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Phone Number:</span>
                    <span class="info-value"><?php echo htmlspecialchars($student['phone'] ?? 'N/A'); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Date Of Birth:</span>
                    <span class="info-value"><?php echo $dob_formatted; ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Address:</span>
                    <span class="info-value"><?php echo htmlspecialchars($student['address'] ?? 'N/A'); ?></span>
                </div>
            </div>
        </section>

    </div>

    <!-- ========================================
         FULL-WIDTH SECTION: OTHER INFORMATION
         ======================================== -->
    <section class="info-section">
        <h3 class="section-heading">Other Information</h3>

        <div class="section-body other-info-grid">
            <div class="grid-item">
                <p class="grid-label">State Of Origin:</p>
                <p class="grid-value"><?php echo htmlspecialchars($student['state_origin']); ?></p>
            </div>
            <div class="grid-item">
                <p class="grid-label">Local Govt:</p>
                <p class="grid-value"><?php echo htmlspecialchars($student['local_gov']); ?></p>
            </div>
            <div class="grid-item">
                <p class="grid-label">Registration Date:</p>
                <p class="grid-value"><?php echo $created_formatted; ?></p>
            </div>
        </div>
    </section>

    <!-- ========================================
         FULL-WIDTH SECTION: ACADEMICS RELATED INFORMATION
         ======================================== -->
    <section class="info-section">
        <h3 class="section-heading">Academics Related Information</h3>

        <div class="section-body academics-grid">
            <div class="grid-item">
                <p class="grid-label">Next Of Kin:</p>
                <p class="grid-value"><?php echo htmlspecialchars($student['next_of_kin'] ?? 'N/A'); ?></p>
            </div>
            <div class="grid-item">
                <p class="grid-label">JAMB Score:</p>
                <p class="grid-value"><?php echo $student['jamb_score'] ?: 'N/A'; ?></p>
            </div>
            <div class="grid-item">
                <p class="grid-label">Status</p>
                <p class="grid-value">
                    <span class="status-badge status-<?php echo strtolower($student['admission_status'] ?? 'undecided'); ?>">
                        <?php echo $student['admission_status'] ?? 'Undecided'; ?>
                    </span>
                </p>
            </div>
            <div class="grid-item">
                <p class="grid-label">Change Status</p>
                <form action="update.php" method="POST">
                    <input type="hidden" name="student_id" value="<?php echo $student['id']; ?>">
                    <select name="admission_status" class="status-select" required>
                        <option value="">Change Status</option>
                        <option value="Admitted" <?php echo ($student['admission_status'] ?? '') === 'Admitted' ? 'selected' : ''; ?>>Admitted</option>
                        <option value="Undecided" <?php echo ($student['admission_status'] ?? '') === 'Undecided' ? 'selected' : ''; ?>>Undecided</option>
                        <option value="Rejected" <?php echo ($student['admission_status'] ?? '') === 'Rejected' ? 'selected' : ''; ?>>Rejected</option>
                    </select>
                    <button type="submit" class="btn-update">
                        Update Status
                    </button>
                </form>
            </div>
        </div>
    </section>

</main>

<?php
// Close database connection
mysqli_close($conn);
include 'includes/footer.php';
?>