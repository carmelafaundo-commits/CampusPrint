
<?php

require_once "../includes/auth.php";

requireRole("admin");

require_once "../config/database.php";

$page_title = "Student Accounts";

// Search students
$search = trim($_GET["search"] ?? "");

$sql = "SELECT id, student_id, full_name, email, created_at
        FROM users
        WHERE role = 'student'";

if ($search !== "") {
    $sql .= " AND (
        student_id LIKE ?
        OR full_name LIKE ?
        OR email LIKE ?
    )";
}

$sql .= " ORDER BY created_at DESC";

$stmt = $conn->prepare($sql);

if ($search !== "") {
    $keyword = "%" . $search . "%";
    $stmt->bind_param("sss", $keyword, $keyword, $keyword);
}

$stmt->execute();
$students = $stmt->get_result();

// Count registered students
$count_result = $conn->query(
    "SELECT COUNT(*) AS total FROM users WHERE role = 'student'"
);

$total_students = $count_result->fetch_assoc()["total"];

require_once "../includes/header.php";

?>

<div class="container py-5">

    <div class="mb-4">
        <h2 class="fw-bold">Student Accounts</h2>
        <p class="text-muted">
            View and search registered CampusPrint student accounts.
        </p>
    </div>

    <!-- TOTAL STUDENTS -->
    <div class="card shadow-sm border-0 p-4 mb-4">
        <p class="text-muted mb-1">Total Registered Students</p>
        <h2 class="fw-bold text-primary">
            <?php echo $total_students; ?>
        </h2>
    </div>

    <!-- SEARCH -->
    <div class="card shadow-sm border-0 p-4 mb-4">

        <form method="GET" class="row g-2">

            <div class="col-md-10">
                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Search by student ID, name, or email"
                    value="<?php echo htmlspecialchars($search); ?>"
                >
            </div>

            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search"></i> Search
                </button>
            </div>

        </form>

        <?php if ($search !== ""): ?>
            <div class="mt-3">
                <a href="students.php" class="btn btn-sm btn-outline-secondary">
                    Clear Search
                </a>
            </div>
        <?php endif; ?>

    </div>

    <!-- STUDENT TABLE -->
    <div class="card shadow-sm border-0 p-4">

        <h5 class="fw-bold mb-3">Registered Students</h5>

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>Student ID</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Date Registered</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if ($students->num_rows > 0): ?>

                        <?php while ($student = $students->fetch_assoc()): ?>

                            <tr>

                                <td>
                                    <?php echo htmlspecialchars($student["student_id"] ?? "N/A"); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($student["full_name"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($student["email"]); ?>
                                </td>

                                <td>
                                    <?php echo date(
                                        "M d, Y",
                                        strtotime($student["created_at"])
                                    ); ?>
                                </td>

                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                No student accounts found.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

    <a href="dashboard.php" class="btn btn-secondary mt-4">
        <i class="bi bi-arrow-left"></i> Back to Dashboard
    </a>

</div>

<?php
$stmt->close();
require_once "../includes/footer.php";
?>
