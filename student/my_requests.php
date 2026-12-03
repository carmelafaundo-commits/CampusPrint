<?php

require_once "../includes/auth.php";
requireRole("student");

require_once "../config/database.php";

$user_id = (int) $_SESSION["user_id"];

$stmt = $conn->prepare("
    SELECT
        printing_requests.id,
        printing_requests.service_type,
        printing_requests.document_name,
        printing_requests.copies,
        printing_requests.pages,
        printing_requests.paper_size,
        printing_requests.print_type,
        printing_requests.status,
        printing_requests.total_amount,
        printing_requests.created_at,
        payments.payment_status
    FROM printing_requests
    LEFT JOIN payments
        ON printing_requests.id = payments.request_id
    WHERE printing_requests.user_id = ?
    ORDER BY printing_requests.created_at DESC
");

$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();

$page_title = "My Printing Requests";

require_once "../includes/header.php";

?>

<div class="container py-5">

    <div class="d-flex justify-content-between
                align-items-center flex-wrap gap-2 mb-4">

        <div>
            <h2 class="fw-bold mb-1">My Printing Requests</h2>

            <p class="text-muted mb-0">
                Track the status of your printing and photocopying jobs.
            </p>
        </div>

        <a href="dashboard.php" class="btn btn-secondary">
            Back to Dashboard
        </a>

    </div>


    <div class="card shadow-sm border-0">

        <div class="card-body p-4">

            <?php if ($result->num_rows > 0): ?>

                <div class="table-responsive">

                    <table class="table table-bordered table-hover
                                  align-middle">

                        <thead class="table-light">

                            <tr>
                                <th>Request ID</th>
                                <th>Document</th>
                                <th>Service</th>
                                <th>Copies / Pages</th>
                                <th>Total Amount</th>
                                <th>Request Status</th>
                                <th>Payment</th>
                                <th>Date Submitted</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php while ($request = $result->fetch_assoc()): ?>

                                <?php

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

                                <tr>

                                    <td>
                                        #<?php echo (int) $request["id"]; ?>
                                    </td>

                                    <td>
                                        <strong>
                                            <?php echo htmlspecialchars(
                                                $request["document_name"]
                                            ); ?>
                                        </strong>

                                        <br>

                                        <small class="text-muted">
                                            <?php echo htmlspecialchars(
                                                $request["print_type"]
                                            ); ?>
                                        </small>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars(
                                            $request["service_type"]
                                        ); ?>
                                    </td>

                                    <td>
                                        <?php echo (int) $request["copies"]; ?>
                                        copies /
                                        <?php echo (int) $request["pages"]; ?>
                                        pages

                                        <br>

                                        <small class="text-muted">
                                            <?php echo htmlspecialchars(
                                                $request["paper_size"]
                                            ); ?>
                                        </small>
                                    </td>

                                    <td>
                                        ₱<?php echo number_format(
                                            (float) $request["total_amount"],
                                            2
                                        ); ?>
                                    </td>

                                    <td>
                                        <span class="badge text-bg-<?php
                                            echo $status_class;
                                        ?>">
                                            <?php echo htmlspecialchars(
                                                $request["status"]
                                            ); ?>
                                        </span>
                                    </td>

                                    <td>

                                        <span class="badge text-bg-<?php
                                            echo $payment_class;
                                        ?>">
                                            <?php echo htmlspecialchars(
                                                $request["payment_status"] ?? "Not recorded"
                                            ); ?>
                                        </span>

                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars(
                                            $request["created_at"]
                                        ); ?>
                                    </td>

                                </tr>

                            <?php endwhile; ?>

                        </tbody>

                    </table>

                </div>

            <?php else: ?>

                <div class="alert alert-info mb-0">
                    You have not submitted any printing requests yet.
                </div>

            <?php endif; ?>

        </div>

    </div>

    <div class="mt-4">

        <a href="new_request.php" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i>
            Submit Another Request
        </a>

    </div>

</div>

<?php require_once "../includes/footer.php"; ?>
