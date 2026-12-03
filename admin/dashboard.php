<?php

require_once "../includes/auth.php";

requireRole("admin");

require_once "../config/database.php";

$page_title = "Admin Dashboard";

// Count total printing requests
$total_requests = 0;
$pending_requests = 0;
$processing_requests = 0;
$ready_requests = 0;
$completed_requests = 0;

// Count requests by status
$sql = "SELECT
            COUNT(*) AS total,
            SUM(status = 'Pending') AS pending,
            SUM(status = 'Processing') AS processing,
            SUM(status = 'Ready for Pickup') AS ready,
            SUM(status = 'Completed') AS completed
        FROM printing_requests";

$result = $conn->query($sql);

if ($result) {
    $stats = $result->fetch_assoc();

    $total_requests = $stats["total"] ?? 0;
    $pending_requests = $stats["pending"] ?? 0;
    $processing_requests = $stats["processing"] ?? 0;
    $ready_requests = $stats["ready"] ?? 0;
    $completed_requests = $stats["completed"] ?? 0;
}

// Payment statistics
$total_paid = 0;
$total_unpaid = 0;
$paid_amount = 0;

$payment_sql = "SELECT
                    SUM(payment_status = 'Paid') AS paid,
                    SUM(payment_status = 'Unpaid') AS unpaid,
                    SUM(CASE
                        WHEN payment_status = 'Paid' THEN amount
                        ELSE 0
                    END) AS paid_amount
                FROM payments";

$payment_result = $conn->query($payment_sql);

if ($payment_result) {
    $payment_stats = $payment_result->fetch_assoc();

    $total_paid = $payment_stats["paid"] ?? 0;
    $total_unpaid = $payment_stats["unpaid"] ?? 0;
    $paid_amount = $payment_stats["paid_amount"] ?? 0;
}

require_once "../includes/header.php";

?>

<div class="container py-5">

    <div class="mb-4">
        <h2 class="fw-bold">
            Welcome, Administrator!
        </h2>

        <p class="text-muted">
            Manage the School Printing and Photocopy Center.
        </p>
    </div>

    <!-- REQUEST STATISTICS -->
    <h4 class="fw-bold mb-3">Request Overview</h4>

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

    <!-- PAYMENT STATISTICS -->
    <h4 class="fw-bold mb-3">Payment Overview</h4>

    <div class="row g-3 mb-5">

        <div class="col-md-4">
            <div class="card shadow-sm border-0 p-3 h-100">
                <p class="text-muted mb-1">Paid Payments</p>
                <h3 class="fw-bold text-success">
                    <?php echo $total_paid; ?>
                </h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0 p-3 h-100">
                <p class="text-muted mb-1">Unpaid Payments</p>
                <h3 class="fw-bold text-danger">
                    <?php echo $total_unpaid; ?>
                </h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0 p-3 h-100">
                <p class="text-muted mb-1">Total Collected</p>
                <h3 class="fw-bold text-primary">
                    ₱<?php echo number_format((float)$paid_amount, 2); ?>
                </h3>
            </div>
        </div>

    </div>

    <!-- ADMIN MENU -->
    <h4 class="fw-bold mb-3">Management</h4>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="card shadow-sm border-0 p-4 h-100">
                <i class="bi bi-clipboard-check display-5 text-primary"></i>

                <h5 class="fw-bold mt-3">Printing Requests</h5>

                <p class="text-muted">
                    View and manage student printing requests.
                </p>

                <a href="requests.php" class="btn btn-primary mt-auto">
                    Manage Requests
                </a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0 p-4 h-100">
                <i class="bi bi-people display-5 text-success"></i>

                <h5 class="fw-bold mt-3">Student Accounts</h5>

                <p class="text-muted">
                    View registered student accounts.
                </p>

                <a href="students.php" class="btn btn-primary mt-auto">
                    View Students
                </a>
                
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0 p-4 h-100">
                <i class="bi bi-cash-stack display-5 text-warning"></i>

                <h5 class="fw-bold mt-3">Payments</h5>

                <p class="text-muted">
                    Monitor printing payments.
                </p>

                <a href="payments.php" class="btn btn-primary mt-auto">
                    Manage Payments
                </a>
            </div>
        </div>

    </div>

</div>

<?php require_once "../includes/footer.php"; ?>
