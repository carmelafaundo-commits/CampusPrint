
<?php

require_once "../includes/auth.php";
requireRole("admin");

require_once "../config/database.php";

// Store messages
$message = "";
$errors = [];

// Create CSRF token
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

// Handle status update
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

        $new_status = $_POST["status"] ?? "";

        $allowed_statuses = [
            "Pending",
            "Processing",
            "Ready for Pickup",
            "Completed"
        ];

        if ($request_id === false || $request_id < 1) {
            $errors[] = "Invalid request ID.";
        }

        if (!in_array($new_status, $allowed_statuses, true)) {
            $errors[] = "Invalid request status.";
        }

        if (empty($errors)) {

            $stmt = $conn->prepare(
                "UPDATE printing_requests
                 SET status = ?
                 WHERE id = ?"
            );

            $stmt->bind_param("si", $new_status, $request_id);

            if ($stmt->execute()) {
                $message = "Request status updated successfully.";
            } else {
                $errors[] = "Unable to update request status.";
            }

            $stmt->close();
        }
    }
}

// Get search and filter values
$search = trim($_GET["search"] ?? $_POST["search"] ?? "");

$status_filter = $_GET["status"] ?? $_POST["filter_status"] ?? "";

$service_filter = $_GET["service"] ?? $_POST["filter_service"] ?? "";

// Validate status filter
$allowed_statuses = [
    "",
    "Pending",
    "Processing",
    "Ready for Pickup",
    "Completed"
];

if (!in_array($status_filter, $allowed_statuses, true)) {
    $status_filter = "";
}

// Validate service filter
$allowed_services = [
    "",
    "Printing",
    "Photocopying"
];

if (!in_array($service_filter, $allowed_services, true)) {
    $service_filter = "";
}

// Prepare search query
$search_term = "%" . $search . "%";

$sql = "
    SELECT
        printing_requests.id,
        printing_requests.user_id,
        printing_requests.service_type,
        printing_requests.document_name,
        printing_requests.file_path,
        printing_requests.copies,
        printing_requests.pages,
        printing_requests.paper_size,
        printing_requests.print_type,
        printing_requests.instructions,
        printing_requests.status,
        printing_requests.unit_price,
        printing_requests.total_amount,
        printing_requests.created_at,
        users.full_name,
        users.student_id,
        users.email
    FROM printing_requests
    INNER JOIN users
        ON printing_requests.user_id = users.id

    WHERE
        (
            ? = ''
            OR users.full_name LIKE ?
            OR users.student_id LIKE ?
            OR printing_requests.document_name LIKE ?
        )

        AND (? = '' OR printing_requests.status = ?)

        AND (? = '' OR printing_requests.service_type = ?)

    ORDER BY printing_requests.created_at DESC
";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "ssssssss",
    $search,
    $search_term,
    $search_term,
    $search_term,
    $status_filter,
    $status_filter,
    $service_filter,
    $service_filter
);

$stmt->execute();

$result = $stmt->get_result();

$page_title = "Manage Printing Requests";

require_once "../includes/header.php";

?>

<div class="container py-5">

    <!-- PAGE HEADER -->
    <div class="d-flex justify-content-between align-items-center
                flex-wrap gap-2 mb-4">

        <div>
            <h2 class="fw-bold mb-1">Manage Printing Requests</h2>

            <p class="text-muted mb-0">
                View and manage student printing and photocopying jobs.
            </p>
        </div>

        <a href="dashboard.php" class="btn btn-secondary">
            Back to Dashboard
        </a>

    </div>

    <!-- SUCCESS MESSAGE -->
    <?php if (!empty($message)): ?>

        <div class="alert alert-success">
            <?php echo htmlspecialchars($message); ?>
        </div>

    <?php endif; ?>

    <!-- ERROR MESSAGES -->
    <?php if (!empty($errors)): ?>

        <div class="alert alert-danger">

            <?php foreach ($errors as $error): ?>

                <div>
                    <?php echo htmlspecialchars($error); ?>
                </div>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

    <!-- SEARCH AND FILTERS -->
    <div class="card shadow-sm border-0 mb-4">

        <div class="card-body p-4">

            <h5 class="fw-bold mb-3">
                Search and Filter Requests
            </h5>

            <form method="GET" action="requests.php">

                <div class="row g-3">

                    <!-- SEARCH -->
                    <div class="col-md-4">

                        <label class="form-label">
                            Search
                        </label>

                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Student name, ID, or document"
                            value="<?php echo htmlspecialchars($search); ?>"
                        >

                    </div>

                    <!-- STATUS FILTER -->
                    <div class="col-md-4">

                        <label class="form-label">
                            Request Status
                        </label>

                        <select name="status" class="form-select">

                            <option value="">All Statuses</option>

                            <option value="Pending"
                                <?php echo $status_filter === "Pending" ? "selected" : ""; ?>>
                                Pending
                            </option>

                            <option value="Processing"
                                <?php echo $status_filter === "Processing" ? "selected" : ""; ?>>
                                Processing
                            </option>

                            <option value="Ready for Pickup"
                                <?php echo $status_filter === "Ready for Pickup" ? "selected" : ""; ?>>
                                Ready for Pickup
                            </option>

                            <option value="Completed"
                                <?php echo $status_filter === "Completed" ? "selected" : ""; ?>>
                                Completed
                            </option>

                        </select>

                    </div>

                    <!-- SERVICE FILTER -->
                    <div class="col-md-4">

                        <label class="form-label">
                            Service Type
                        </label>

                        <select name="service" class="form-select">

                            <option value="">All Services</option>

                            <option value="Printing"
                                <?php echo $service_filter === "Printing" ? "selected" : ""; ?>>
                                Printing
                            </option>

                            <option value="Photocopying"
                                <?php echo $service_filter === "Photocopying" ? "selected" : ""; ?>>
                                Photocopying
                            </option>

                        </select>

                    </div>

                    <!-- BUTTONS -->
                    <div class="col-12">

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search"></i>
                            Apply Filters
                        </button>

                        <a href="requests.php"
                           class="btn btn-outline-secondary">
                            Clear Filters
                        </a>

                    </div>

                </div>

            </form>

        </div>

    </div>

    <!-- REQUEST TABLE -->
    <div class="card shadow-sm border-0">

        <div class="card-body p-4">

            <div class="d-flex justify-content-between
                        align-items-center flex-wrap gap-2 mb-3">

                <h5 class="fw-bold mb-0">
                    Printing Requests
                </h5>

                <span class="badge text-bg-primary">
                    <?php echo $result->num_rows; ?> Result(s)
                </span>

            </div>

            <?php if ($result && $result->num_rows > 0): ?>

                <div class="table-responsive">

                    <table class="table table-bordered table-hover
                                  align-middle">

                        <thead class="table-light">

                            <tr>
                                <th>Request ID</th>
                                <th>Student</th>
                                <th>Document</th>
                                <th>Service</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Submitted</th>
                                <th>Action</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php while ($request = $result->fetch_assoc()): ?>

                                <tr>

                                    <td>
                                        #<?php echo (int) $request["id"]; ?>
                                    </td>

                                    <td>

                                        <strong>
                                            <?php echo htmlspecialchars(
                                                $request["full_name"]
                                            ); ?>
                                        </strong>

                                        <br>

                                        <small class="text-muted">
                                            ID:
                                            <?php echo htmlspecialchars(
                                                $request["student_id"] ?? "N/A"
                                            ); ?>
                                        </small>

                                        <br>

                                        <small class="text-muted">
                                            <?php echo htmlspecialchars(
                                                $request["email"]
                                            ); ?>
                                        </small>

                                    </td>

                                    <td>

                                        <?php echo htmlspecialchars(
                                            $request["document_name"]
                                        ); ?>

                                        <br>

                                        <small class="text-muted">
                                            <?php echo (int) $request["pages"]; ?>
                                            pages ×
                                            <?php echo (int) $request["copies"]; ?>
                                            copies
                                        </small>

                                    </td>

                                    <td>

                                        <?php echo htmlspecialchars(
                                            $request["service_type"]
                                        ); ?>

                                        <br>

                                        <small class="text-muted">
                                            <?php echo htmlspecialchars(
                                                $request["print_type"]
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

                                        ?>

                                        <span class="badge text-bg-<?php
                                            echo $status_class;
                                        ?>">
                                            <?php echo htmlspecialchars(
                                                $request["status"]
                                            ); ?>
                                        </span>

                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars(
                                            $request["created_at"]
                                        ); ?>
                                    </td>

                                    <td>

                                        <a
                                            href="view_request.php?id=<?php
                                                echo (int) $request["id"];
                                            ?>"
                                            class="btn btn-sm btn-info mb-2"
                                        >
                                            View
                                        </a>

                                        <form method="POST"
                                              action="requests.php">

                                            <input
                                                type="hidden"
                                                name="csrf_token"
                                                value="<?php echo htmlspecialchars(
                                                    $_SESSION["csrf_token"]
                                                ); ?>"
                                            >

                                            <input
                                                type="hidden"
                                                name="request_id"
                                                value="<?php echo (int) $request["id"]; ?>"
                                            >

                                            <!-- Preserve active filters -->
                                            <input
                                                type="hidden"
                                                name="search"
                                                value="<?php echo htmlspecialchars($search); ?>"
                                            >

                                            <input
                                                type="hidden"
                                                name="filter_status"
                                                value="<?php echo htmlspecialchars($status_filter); ?>"
                                            >

                                            <input
                                                type="hidden"
                                                name="filter_service"
                                                value="<?php echo htmlspecialchars($service_filter); ?>"
                                            >

                                            <select
                                                name="status"
                                                class="form-select form-select-sm mb-2"
                                                required
                                            >

                                                <?php
                                                $statuses = [
                                                    "Pending",
                                                    "Processing",
                                                    "Ready for Pickup",
                                                    "Completed"
                                                ];
                                                ?>

                                                <?php foreach ($statuses as $status): ?>

                                                    <option
                                                        value="<?php echo htmlspecialchars($status); ?>"
                                                        <?php echo (
                                                            $request["status"] === $status
                                                        ) ? "selected" : ""; ?>
                                                    >
                                                        <?php echo htmlspecialchars($status); ?>
                                                    </option>

                                                <?php endforeach; ?>

                                            </select>

                                            <button
                                                type="submit"
                                                class="btn btn-sm btn-primary w-100"
                                            >
                                                Update Status
                                            </button>

                                        </form>

                                    </td>

                                </tr>

                            <?php endwhile; ?>

                        </tbody>

                    </table>

                </div>

            <?php else: ?>

                <div class="alert alert-info mb-0">
                    No printing requests match your search or filters.
                </div>

            <?php endif; ?>

        </div>

    </div>

</div>

<?php

$stmt->close();

require_once "../includes/footer.php";

?>
