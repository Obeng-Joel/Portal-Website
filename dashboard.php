<?php
session_start();

include 'includes/header.php';

// Include database connection
include 'includes/config.php';

/** @var mysqli $conn */

// Get filter parameters from URL
$search = isset($_GET['search']) ? $_GET['search'] : '';
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';
$gender_filter = isset($_GET['gender']) ? $_GET['gender'] : '';
$jamb_filter = isset($_GET['jamb_score']) ? $_GET['jamb_score'] : '';

// Build the WHERE clause dynamically
$where_conditions = array();
$params = array();
$types = "";

// Search by name
if (!empty($search)) {
    $where_conditions[] = "(first_name LIKE ? OR last_name LIKE ?)";
    $search_term = "%" . $search . "%";
    $params[] = $search_term;
    $params[] = $search_term;
    $types .= "ss";
}

// Filter by admission status
if (!empty($status_filter)) {
    $where_conditions[] = "admission_status = ?";
    $params[] = $status_filter;
    $types .= "s";
}

// Filter by gender
if (!empty($gender_filter)) {
    $where_conditions[] = "gender = ?";
    $params[] = $gender_filter;
    $types .= "s";
}

// Filter by JAMB score
if (!empty($jamb_filter) && is_numeric($jamb_filter)) {
    $where_conditions[] = "jamb_score >= ?";
    $params[] = $jamb_filter;
    $types .= "i";
}

$where_clause = "";
if (!empty($where_conditions)) {
    $where_clause = "WHERE " . implode(" AND ", $where_conditions);
}

// Fetch students
$sql = "SELECT id, profile_image, first_name, middle_name, last_name, 
        email, dob, gender, phone, address, state_origin, local_gov,
        next_of_kin, jamb_score, admission_status, created_at
        FROM students 
        {$where_clause}
        ORDER BY id DESC";

if (!empty($params)) {
    $stmt = mysqli_prepare($conn, $sql);
    if (!empty($types) && !empty($params)) {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    $result = mysqli_query($conn, $sql);
}

if (!$result) {
    $students = array();
} else {
    $students = mysqli_fetch_all($result, MYSQLI_ASSOC);
}
?>

<main class="page-container">

    <section class="info-bar">
        <p><strong>Info!</strong> All students records table</p>
    </section>

    <section class="search-bar">
        <form method="GET" action="dashboard.php">
            <input type="text" class="search-input" placeholder="Search Record By Name Only" name="search" value="<?php echo htmlspecialchars($search); ?>">

            <select class="search-select" name="status">
                <option value="" <?php echo empty($status_filter) ? 'selected' : ''; ?> disabled>Select-Admission-Status</option>
                <option value="Admitted" <?php echo $status_filter === 'Admitted' ? 'selected' : ''; ?>>Admitted</option>
                <option value="Undecided" <?php echo $status_filter === 'Undecided' ? 'selected' : ''; ?>>Undecided</option>
                <option value="Rejected" <?php echo $status_filter === 'Rejected' ? 'selected' : ''; ?>>Rejected</option>
            </select>

            <select class="search-select" name="gender">
                <option value="" <?php echo empty($gender_filter) ? 'selected' : ''; ?> disabled>Select-Gender</option>
                <option value="Male" <?php echo $gender_filter === 'Male' ? 'selected' : ''; ?>>Male</option>
                <option value="Female" <?php echo $gender_filter === 'Female' ? 'selected' : ''; ?>>Female</option>
            </select>

            <input type="number" class="search-input jamb-input" placeholder="Enter Jamb Score" name="jamb_score" value="<?php echo htmlspecialchars($jamb_filter); ?>">

            <button type="submit" class="btn-search">Search</button>
            
        </form>
    </section>

    <hr class="divider">

    <table class="students-table">
        <thead>
            <tr>
                <th class="col-sn">S/N</th>
                <th class="col-name">Name</th>
                <th class="col-gender">Gender</th>
                <th class="col-jamb">Jamb Score</th>
                <th class="col-status">Admission Status</th>
                <th class="col-action">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (isset($students) && count($students) > 0): ?>
                <?php $counter = 1; foreach ($students as $student): ?>
                <tr>
                    <td class="col-sn"><?php echo $counter++; ?></td>
                    <td class="col-name">
                        <?php echo htmlspecialchars($student['first_name']); ?>
                        <?php echo htmlspecialchars($student['last_name']); ?>
                    </td>
                    <td class="col-gender"><?php echo htmlspecialchars($student['gender']); ?></td>
                    <td class="col-jamb"><?php echo $student['jamb_score'] ?: 'N/A'; ?></td>
                    <td class="col-status"><?php echo htmlspecialchars($student['admission_status'] ?? 'Undecided'); ?></td>
                    <td class="col-action">
                        <a href="view.php?id=<?php echo $student['id']; ?>" class="btn-action">👁</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" style="text-align: center; padding: 40px; color: #999;">
                        <?php if (!empty($search) || !empty($status_filter) || !empty($gender_filter) || !empty($jamb_filter)): ?>
                            No students match your search criteria.
                        <?php else: ?>
                            No students registered yet. <a href="form.php" style="color: #2f80ed;">Register a student</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <hr class="divider">

</main>

<?php
mysqli_close($conn);
include 'includes/footer.php';
?>