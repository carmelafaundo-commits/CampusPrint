<?php

require_once "../includes/auth.php";
requireRole("admin");

require_once "../config/database.php";

$message = "";
$errors = [];

// Create CSRF token
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

// Handle cash payment confirmation
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (
        !isset($_POST["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
    ) {
        $errors[] = "Invalid form submission. Please refresh the page.";

    } else {

        $request_id = filter_var(
            $_POST["request_id"] ?? null,
            FILTER_VALIDATE_INT
        );

        if (!$request_id || $request_id < 1) {

            $errors[] = "Invalid request ID.";

        } else {

            // Only mark an existing unpaid cash payment as paid
            $stmt = $conn->prepare("
                UPDATE payments
                SET payment_status = 'Paid',
                    paid_at = NOW()
                WHERE request_id = ?
                  AND payment_method = 'Cash'
                  AND payment_status = 'Unpaid'
            ");

            $stmt->bind_param("i", $request_id);

            if ($stmt->execute()) {

                if ($stmt->affected_rows > 0) {
                    $message = "Cash payment successfully recorded.";
                } else {
                    $errors[] = "Payment was not updated. It may already be paid or the record does not exist.";
                }

            } else {

                $errors[] = "Unable to update payment.";

            }

            $stmt->close();
        }
    }
}

// Retrieve all payment records
$sql = "
    SELECT
        payments.id AS payment_id,
        payments.request_id,
        payments.amount,
        payments.payment_method,
        payments.payment_status,
        payments.paid_at,
        payments.created_at,
        users.full_name,
        users.student_id,
        users.email,
        printing_requests.document_name,
        printing_requests.status AS request_status
    FROM payments
    INNER JOIN printing_requests
        ON payments.request_id = printing_requests.id
    INNER JOIN users
        ON printing_requests.user_id = users.id
    ORDER BY payments.created_at DESC
";

$result = $conn->query($sql);

$page_title = "Manage Payments";

require_once "../includes/header.php";

?>

<div class="container py-5">

    <div class="d-flex justify-content-between
                align-items-center flex-wrap gap-2 mb-4">

        <div>
            <h2 class="fw-bold mb-1">Manage Payments</h2>

            <p class="text-muted mb-0">
                Monitor cash payments and confirm received payments.
            </p>
        </div>

        <a href="dashboard.php" class="btn btn-secondary">
            Back to Dashboard
        </a>

    </div>


    <?php if ($message !== ""): ?>

        <div class="alert alert-success">
            <?php echo htmlspecialchars($message); ?>
        </div>

    <?php endif; ?>


    <?php if (!empty($errors)): ?>

        <div class="alert alert-danger">

            <?php foreach ($errors as $error): ?>

                <div>
                    <?php echo htmlspecialchars($error); ?>
                </div>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>


    <div class="card shadow-sm border-0">

        <div class="card-body p-4">

            <h5 class="fw-bold mb-3">All Payment Records</h5>

            <?php if ($result && $result->num_rows > 0): ?>

                <div class="table-responsive">

                    <table class="table table-bordered table-hover
                                  align-middle">

                        <thead class="table-light">

                            <tr>
                                <th>Payment ID</th>
                                <th>Request ID</th>
                                <th>Student</th>
                                <th>Document</th>
                                <th>Amount</th>
                                <th>Method</th>
                                <th>Payment Status</th>
                                <th>Date Paid</th>
                                <th>Action</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php while ($payment = $result->fetch_assoc()): ?>

                                <tr>

                                    <td>
                                        #<?php echo (int) $payment["payment_id"]; ?>
                                    </td>

                                    <td>
                                        #<?php echo (int) $payment["request_id"]; ?>
                                    </td>

                                    <td>

                                        <strong>
                                            <?php echo htmlspecialchars(
                                                $payment["full_name"]
                                            ); ?>
                                        </strong>

                                        <br>

                                        <small class="text-muted">
                                            <?php echo htmlspecialchars(
                                                $payment["student_id"] ?? "N/A"
                                            ); ?>
                                        </small>

                                        <br>

                                        <small class="text-muted">
                                            <?php echo htmlspecialchars(
                                                $payment["email"]
                                            ); ?>
                                        </small>

                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars(
                                            $payment["document_name"]
                                        ); ?>
                                    </td>

                                    <td>
                                        ₱<?php echo number_format(
                                            (float) $payment["amount"],
                                            2
                                        ); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars(
                                            $payment["payment_method"]
                                        ); ?>
                                    </td>

                                    <td>

                                        <?php if ($payment["payment_status"] === "Paid"): ?>

                                            <span class="badge text-bg-success">
                                                Paid
                                            </span>

                                        <?php else: ?>

                                            <span class="badge text-bg-warning">
                                                Unpaid
                                            </span>

                                        <?php endif; ?>

                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars(
                                            $payment["paid_at"] ?? "Not yet paid"
                                        ); ?>
                                    </td>

                                    <td>

                                        <?php if ($payment["payment_status"] === "Unpaid"): ?>

                                            <form method="POST"
                                                action="payments.php"
                                                onsubmit="return confirm('Confirm that you have received the cash payment?');">

                                                <input type="hidden"
                                                    name="csrf_token"
                                                    value="<?php echo htmlspecialchars(
                                                        $_SESSION["csrf_token"]
                                                    ); ?>">

                                                <input type="hidden"
                                                    name="request_id"
                                                    value="<?php echo (int) $payment["request_id"]; ?>">

                                                <button type="submit"
                                                    class="btn btn-sm btn-success">
                                                    Mark as Paid
                                                </button>

                                            </form>

                                        <?php else: ?>

                                            <span class="text-success fw-semibold">
                                                Payment Recorded
                                            </span>

                                        <?php endif; ?>

                                    </td>

                                </tr>

                            <?php endwhile; ?>

                        </tbody>

                    </table>

                </div>

            <?php else: ?>

                <div class="alert alert-info mb-0">
                    No payment records are available yet.
                </div>

            <?php endif; ?>

        </div>

    </div>

</div>

<?php require_once "../includes/footer.php"; ?>
