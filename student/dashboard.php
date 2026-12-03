<?php

require_once "../includes/auth.php";

requireRole("student");

require_once "../config/database.php";

$page_title = "Student Dashboard";

$user_id = $_SESSION["user_id"];

// Get student's request statistics
$total_requests = 0;
$pending_requests = 0;
$processing_requests = 0;
$ready_requests = 0;
$completed_requests = 0;

$sql = "SELECT
            COUNT(*) AS total,
            SUM(status = 'Pending') AS pending,
            SUM(status = 'Processing') AS processing,
            SUM(status = 'Ready for Pickup') AS ready,
            SUM(status = 'Completed') AS completed
        FROM printing_requests
        WHERE user_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();
$stats = $result->fetch_assoc();

$total_requests = $stats["total"] ?? 0;
$pending_requests = $stats["pending"] ?? 0;
$processing_requests = $stats["processing"] ?? 0;
$ready_requests = $stats["ready"] ?? 0;
$completed_requests = $stats["completed"] ?? 0;

$stmt->close();

// Get student's unpaid payment statistics
$unpaid_count = 0;
$unpaid_balance = 0;

$payment_sql = "SELECT
                    COUNT(*) AS unpaid_count,
                    COALESCE(SUM(p.amount), 0) AS unpaid_balance
                FROM payments p
                INNER JOIN printing_requests r
                    ON p.request_id = r.id
                WHERE r.user_id = ?
                AND p.payment_status = 'Unpaid'";

$payment_stmt = $conn->prepare($payment_sql);
$payment_stmt->bind_param("i", $user_id);
$payment_stmt->execute();

$payment_result = $payment_stmt->get_result();
$payment_stats = $payment_result->fetch_assoc();

$unpaid_count = $payment_stats["unpaid_count"] ?? 0;
$unpaid_balance = $payment_stats["unpaid_balance"] ?? 0;

$payment_stmt->close();

require_once "../includes/header.php";

?>

<div class="container py-5">

    <!-- WELCOME -->
    <div class="mb-4">

        <h2 class="fw-bold">
            Welcome, <?php echo htmlspecialchars($_SESSION["full_name"]); ?>!
        </h2>

        <p class="text-muted">
            Welcome to your CampusPrint student dashboard.
        </p>

    </div>

    <!-- REQUEST OVERVIEW -->
    <h4 class="fw-bold mb-3">My Request Overview</h4>

    <div class="row g-3 mb-5">

        <div class="col-md-4 col-lg">
            <div class="card shadow-sm border-0 p-3 h-100">
                <p class="text-muted mb-1">Total Requests</p>
                <h3 class="fw-bold text-primary">
                    <?php echo $total_requests; ?>
                </h3>
            </div>
        </div>

        <div class="col-md-4 col-lg">
            <div class="card shadow-sm border-0 p-3 h-100">
                <p class="text-muted mb-1">Pending</p>
                <h3 class="fw-bold text-warning">
                    <?php echo $pending_requests; ?>
                </h3>
            </div>
        </div>

        <div class="col-md-4 col-lg">
            <div class="card shadow-sm border-0 p-3 h-100">
                <p class="text-muted mb-1">Processing</p>
                <h3 class="fw-bold text-info">
                    <?php echo $processing_requests; ?>
                </h3>
            </div>
        </div>

        <div class="col-md-4 col-lg">
            <div class="card shadow-sm border-0 p-3 h-100">
                <p class="text-muted mb-1">Ready for Pickup</p>
                <h3 class="fw-bold text-success">
                    <?php echo $ready_requests; ?>
                </h3>
            </div>
        </div>

        <div class="col-md-4 col-lg">
            <div class="card shadow-sm border-0 p-3 h-100">
                <p class="text-muted mb-1">Completed</p>
                <h3 class="fw-bold text-secondary">
                    <?php echo $completed_requests; ?>
                </h3>
            </div>
        </div>

    </div>

    <!-- PAYMENT OVERVIEW -->
    <h4 class="fw-bold mb-3">My Payment Overview</h4>

    <div class="row g-3 mb-5">

        <div class="col-md-6">
            <div class="card shadow-sm border-0 p-3 h-100">
                <p class="text-muted mb-1">Unpaid Payments</p>
                <h3 class="fw-bold text-danger">
                    <?php echo $unpaid_count; ?>
                </h3>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm border-0 p-3 h-100">
                <p class="text-muted mb-1">Outstanding Balance</p>
                <h3 class="fw-bold text-warning">
                    ₱<?php echo number_format((float)$unpaid_balance, 2); ?>
                </h3>
            </div>
        </div>

    </div>

    <!-- STUDENT MENU -->
    <h4 class="fw-bold mb-3">Student Services</h4>

    <div class="row g-4">

        <div class="col-md-4">

            <div class="card shadow-sm border-0 p-4 h-100">

                <i class="bi bi-printer display-5 text-primary"></i>

                <h5 class="fw-bold mt-3">New Printing Request</h5>

                <p class="text-muted">
                    Submit a new printing or photocopying request.
                </p>

                <a href="new_request.php"
                   class="btn btn-primary mt-auto">
                    Submit Request
                </a>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card shadow-sm border-0 p-4 h-100">

                <i class="bi bi-clock-history display-5 text-success"></i>

                <h5 class="fw-bold mt-3">My Requests</h5>

                <p class="text-muted">
                    View and track your submitted printing jobs.
                </p>

                <a href="my_requests.php" class="btn btn-primary mt-auto">
                    View My Requests
                </a>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card shadow-sm border-0 p-4 h-100">

                <i class="bi bi-wallet2 display-5 text-warning"></i>

                <h5 class="fw-bold mt-3">My Payments</h5>

                <p class="text-muted">
                    View your printing payment records.
                </p>

                <a href="my_requests.php" class="btn btn-primary mt-auto">
                    View Payments
                </a>

            </div>

        </div>

    </div>

</div>

<?php require_once "../includes/footer.php"; ?>
