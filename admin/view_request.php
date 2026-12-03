<?php

require_once "../includes/auth.php";
requireRole("admin");

require_once "../config/database.php";

$request_id = filter_var(
    $_GET["id"] ?? null,
    FILTER_VALIDATE_INT
);

if (!$request_id || $request_id < 1) {
    die("Invalid request ID.");
}

$stmt = $conn->prepare("
    SELECT
        printing_requests.*,
        users.full_name,
        users.student_id,
        users.email,
        payments.payment_method,
        payments.payment_status,
        payments.paid_at
    FROM printing_requests
    INNER JOIN users
        ON printing_requests.user_id = users.id
    LEFT JOIN payments
        ON printing_requests.id = payments.request_id
    WHERE printing_requests.id = ?
");

$stmt->bind_param("i", $request_id);
$stmt->execute();

$result = $stmt->get_result();
$request = $result->fetch_assoc();

$stmt->close();

if (!$request) {
    die("Printing request not found.");
}

$page_title = "Request Details";

require_once "../includes/header.php";

$status_class = "secondary";

if ($request["status"] === "Pending") {
    $status_class = "warning";
} elseif ($request["status"] === "Processing") {
    $status_class = "primary";
} elseif ($request["status"] === "Ready for Pickup") {
    $status_class = "success";
} elseif ($request["status"] === "Completed") {
    $status_class = "dark";
}

$payment_class = (
    $request["payment_status"] === "Paid"
) ? "success" : "warning";

?>

<div class="container py-5">

    <div class="card shadow-sm border-0">

        <div class="card-body p-4 p-md-5">

            <div class="d-flex justify-content-between
                        align-items-center flex-wrap gap-2 mb-4">

                <div>
                    <h2 class="fw-bold mb-1">
                        Request Details
                    </h2>

                    <p class="text-muted mb-0">
                        Request #<?php echo (int) $request["id"]; ?>
                    </p>
                </div>

                <a href="requests.php" class="btn btn-secondary">
                    Back to Requests
                </a>

            </div>


            <h5 class="fw-bold mb-3">Student Information</h5>

            <div class="table-responsive mb-4">

                <table class="table table-bordered">

                    <tr>
                        <th width="35%">Full Name</th>
                        <td>
                            <?php echo htmlspecialchars($request["full_name"]); ?>
                        </td>
                    </tr>

                    <tr>
                        <th>Student ID</th>
                        <td>
                            <?php echo htmlspecialchars($request["student_id"] ?? "N/A"); ?>
                        </td>
                    </tr>

                    <tr>
                        <th>Email</th>
                        <td>
                            <?php echo htmlspecialchars($request["email"]); ?>
                        </td>
                    </tr>

                </table>

            </div>


            <h5 class="fw-bold mb-3">Printing Request Information</h5>

            <div class="table-responsive mb-4">

                <table class="table table-bordered">

                    <tr>
                        <th width="35%">Document Name</th>
                        <td>
                            <?php echo htmlspecialchars($request["document_name"]); ?>
                        </td>
                    </tr>

                    <tr>
                        <th>Service Type</th>
                        <td>
                            <?php echo htmlspecialchars($request["service_type"]); ?>
                        </td>
                    </tr>

                    <tr>
                        <th>Number of Copies</th>
                        <td>
                            <?php echo (int) $request["copies"]; ?>
                        </td>
                    </tr>

                    <tr>
                        <th>Number of Pages</th>
                        <td>
                            <?php echo (int) $request["pages"]; ?>
                        </td>
                    </tr>

                    <tr>
                        <th>Paper Size</th>
                        <td>
                            <?php echo htmlspecialchars($request["paper_size"]); ?>
                        </td>
                    </tr>

                    <tr>
                        <th>Printing Type</th>
                        <td>
                            <?php echo htmlspecialchars($request["print_type"]); ?>
                        </td>
                    </tr>

                    <tr>
                        <th>Unit Price</th>
                        <td>
                            ₱<?php echo number_format((float) $request["unit_price"], 2); ?>
                        </td>
                    </tr>

                    <tr>
                        <th>Total Amount</th>
                        <td class="fw-bold">
                            ₱<?php echo number_format((float) $request["total_amount"], 2); ?>
                        </td>
                    </tr>

                    <tr>
                        <th>Instructions</th>
                        <td>
                            <?php
                            echo $request["instructions"] !== ""
                                ? nl2br(htmlspecialchars($request["instructions"]))
                                : "No additional instructions.";
                            ?>
                        </td>
                    </tr>

                    <tr>
                        <th>Uploaded Document</th>
                        <td>

                            <?php if (!empty($request["file_path"])): ?>

                                <a
                                    href="../uploads/<?php
                                        echo rawurlencode(
                                            basename($request["file_path"])
                                        );
                                    ?>"
                                    class="btn btn-sm btn-outline-primary"
                                    target="_blank"
                                    rel="noopener"
                                >
                                    View / Download Document
                                </a>

                            <?php else: ?>

                                No document uploaded.

                            <?php endif; ?>

                        </td>
                    </tr>

                    <tr>
                        <th>Date Submitted</th>
                        <td>
                            <?php echo htmlspecialchars($request["created_at"]); ?>
                        </td>
                    </tr>

                </table>

            </div>


            <h5 class="fw-bold mb-3">Job Status and Payment</h5>

            <div class="table-responsive">

                <table class="table table-bordered">

                    <tr>
                        <th width="35%">Request Status</th>
                        <td>
                            <span class="badge text-bg-<?php echo $status_class; ?>">
                                <?php echo htmlspecialchars($request["status"]); ?>
                            </span>
                        </td>
                    </tr>

                    <tr>
                        <th>Payment Method</th>
                        <td>
                            <?php echo htmlspecialchars(
                                $request["payment_method"] ?? "Not recorded"
                            ); ?>
                        </td>
                    </tr>

                    <tr>
                        <th>Payment Status</th>
                        <td>
                            <span class="badge text-bg-<?php echo $payment_class; ?>">
                                <?php echo htmlspecialchars(
                                    $request["payment_status"] ?? "Not recorded"
                                ); ?>
                            </span>
                        </td>
                    </tr>

                    <tr>
                        <th>Date Paid</th>
                        <td>
                            <?php echo htmlspecialchars(
                                $request["paid_at"] ?? "Not yet paid"
                            ); ?>
                        </td>
                    </tr>

                </table>

            </div>

            <a href="requests.php" class="btn btn-secondary mt-3">
                Back to Requests
            </a>

        </div>

    </div>

</div>

<?php require_once "../includes/footer.php"; ?>
