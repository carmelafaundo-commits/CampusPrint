<?php

require_once "../includes/auth.php";
requireRole("student");

require_once "../config/database.php";

$errors = [];
$success = "";

// Create CSRF token
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Verify CSRF token
    if (
        !isset($_POST["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
    ) {
        $errors[] = "Invalid form submission. Please refresh the page.";
    }

    // Get form information
    $service_type = $_POST["service_type"] ?? "";
    $document_name = trim($_POST["document_name"] ?? "");
    $copies = filter_var($_POST["copies"] ?? null, FILTER_VALIDATE_INT);
    $pages = filter_var($_POST["pages"] ?? null, FILTER_VALIDATE_INT);
    $paper_size = $_POST["paper_size"] ?? "";
    $print_type = $_POST["print_type"] ?? "";
    $instructions = trim($_POST["instructions"] ?? "");

    // Validate information
    if (!in_array($service_type, ["Printing", "Photocopying"], true)) {
        $errors[] = "Invalid service type.";
    }

    if ($document_name === "" || strlen($document_name) > 255) {
        $errors[] = "Please enter a valid document name.";
    }

    if ($copies === false || $copies < 1 || $copies > 100) {
        $errors[] = "Copies must be between 1 and 100.";
    }

    if ($pages === false || $pages < 1 || $pages > 500) {
        $errors[] = "Pages must be between 1 and 500.";
    }

    if (!in_array($paper_size, ["A4", "Short", "Long"], true)) {
        $errors[] = "Please select a valid paper size.";
    }

    if (!in_array($print_type, ["Black & White", "Colored"], true)) {
        $errors[] = "Please select a valid printing type.";
    }

    if (strlen($instructions) > 2000) {
        $errors[] = "Instructions are too long.";
    }

    // Validate uploaded document
    $file_path = "";
    $uploaded_absolute_path = "";

    if (
        !isset($_FILES["document_file"]) ||
        $_FILES["document_file"]["error"] !== UPLOAD_ERR_OK
    ) {

        $errors[] = "Please upload your document.";

    } else {

        $file = $_FILES["document_file"];

        if ($file["size"] > 5 * 1024 * 1024) {
            $errors[] = "File size must not exceed 5 MB.";
        }

        $allowed_types = [
            "pdf" => ["application/pdf"],
            "doc" => ["application/msword"],
            "docx" => [
                "application/vnd.openxmlformats-officedocument.wordprocessingml.document"
            ],
            "jpg" => ["image/jpeg"],
            "jpeg" => ["image/jpeg"],
            "png" => ["image/png"]
        ];

        $extension = strtolower(
            pathinfo($file["name"], PATHINFO_EXTENSION)
        );

        $mime_type = "";

        if (is_uploaded_file($file["tmp_name"])) {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime_type = $finfo->file($file["tmp_name"]);
        }

        if (
            !isset($allowed_types[$extension]) ||
            !in_array($mime_type, $allowed_types[$extension], true)
        ) {
            $errors[] = "Only PDF, DOC, DOCX, JPG, JPEG, and PNG files are allowed.";
        }
    }

    // Calculate price on the server
    if (empty($errors)) {

        if ($print_type === "Black & White") {
            $unit_price = 2.00;
        } else {
            $unit_price = 5.00;
        }

        $total_amount = $pages * $copies * $unit_price;

        // Create a unique filename
        $new_filename = bin2hex(random_bytes(16)) . "." . $extension;

        $upload_directory = __DIR__ . "/../uploads/";

        if (!is_dir($upload_directory)) {
            mkdir($upload_directory, 0755, true);
        }

        $uploaded_absolute_path = $upload_directory . $new_filename;

        $file_path = "uploads/" . $new_filename;

        if (!move_uploaded_file(
            $file["tmp_name"],
            $uploaded_absolute_path
        )) {

            $errors[] = "Unable to upload the document. Please try again.";

        }
    }

    // Save request and payment together
    if (empty($errors)) {

        $conn->begin_transaction();

        try {

            $stmt = $conn->prepare(
                "INSERT INTO printing_requests
                (user_id, service_type, document_name, file_path,
                 copies, pages, paper_size, print_type,
                 instructions, unit_price, total_amount)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
            );

            $user_id = (int) $_SESSION["user_id"];

            $stmt->bind_param(
                "isssiisssdd",
                $user_id,
                $service_type,
                $document_name,
                $file_path,
                $copies,
                $pages,
                $paper_size,
                $print_type,
                $instructions,
                $unit_price,
                $total_amount
            );

            if (!$stmt->execute()) {
                throw new Exception("Unable to save printing request.");
            }

            $request_id = $conn->insert_id;

            $stmt->close();

            // Create unpaid payment record
            $payment_stmt = $conn->prepare(
                "INSERT INTO payments
                (request_id, amount, payment_method, payment_status)
                VALUES (?, ?, 'Cash', 'Unpaid')"
            );

            $payment_stmt->bind_param(
                "id",
                $request_id,
                $total_amount
            );

            if (!$payment_stmt->execute()) {
                throw new Exception("Unable to create payment record.");
            }

            $payment_stmt->close();

            $conn->commit();

            $success = "Your printing request has been submitted successfully!";

            // Clear the form token after successful submission
            $_SESSION["csrf_token"] = bin2hex(random_bytes(32));

        } catch (Throwable $e) {

            $conn->rollback();

            // Remove uploaded file if database saving fails
            if (
                $uploaded_absolute_path !== "" &&
                file_exists($uploaded_absolute_path)
            ) {
                unlink($uploaded_absolute_path);
            }

            error_log($e->getMessage());

            $errors[] = "Unable to submit your request. Please try again.";
        }
    }
}

$page_title = "New Printing Request";

require_once "../includes/header.php";

?>

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-9">

            <div class="card shadow-sm border-0">

                <div class="card-body p-4 p-md-5">

                    <h2 class="fw-bold mb-2">
                        <i class="bi bi-printer text-primary"></i>
                        New Printing Request
                    </h2>

                    <p class="text-muted mb-4">
                        Complete the form below to submit your printing
                        or photocopying request.
                    </p>

                    <?php if (!empty($errors)): ?>

                        <div class="alert alert-danger">

                            <?php foreach ($errors as $error): ?>
                                <div>
                                    <?php echo htmlspecialchars($error); ?>
                                </div>
                            <?php endforeach; ?>

                        </div>

                    <?php endif; ?>

                    <?php if ($success): ?>

                        <div class="alert alert-success">
                            <?php echo htmlspecialchars($success); ?>

                            <br>

                            <strong>
                                Your payment status is currently Unpaid.
                            </strong>
                        </div>

                    <?php endif; ?>


                    <form method="POST"
                        action="new_request.php"
                        enctype="multipart/form-data">

                        <input type="hidden" name="csrf_token"
                            value="<?php echo htmlspecialchars($_SESSION["csrf_token"]); ?>">

                        <div class="mb-3">

                            <label class="form-label fw-semibold">
                                Service Type
                            </label>

                            <select name="service_type"
                                class="form-select" required>

                                <option value="">Select Service</option>
                                <option value="Printing">Document Printing</option>
                                <option value="Photocopying">Photocopying</option>

                            </select>

                        </div>


                        <div class="mb-3">

                            <label class="form-label fw-semibold">
                                Document Name
                            </label>

                            <input type="text"
                                name="document_name"
                                class="form-control"
                                placeholder="Example: Research Paper"
                                maxlength="255"
                                required>

                        </div>


                        <div class="mb-3">

                            <label class="form-label fw-semibold">
                                Upload Document
                            </label>

                            <input type="file"
                                name="document_file"
                                class="form-control"
                                accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                                required>

                            <small class="text-muted">
                                Allowed formats: PDF, DOC, DOCX, JPG, PNG.
                                Maximum size: 5 MB.
                            </small>

                        </div>


                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label class="form-label fw-semibold">
                                    Number of Copies
                                </label>

                                <input type="number"
                                    name="copies"
                                    class="form-control"
                                    min="1"
                                    max="100"
                                    value="1"
                                    required>

                            </div>


                            <div class="col-md-6 mb-3">

                                <label class="form-label fw-semibold">
                                    Number of Pages
                                </label>

                                <input type="number"
                                    name="pages"
                                    class="form-control"
                                    min="1"
                                    max="500"
                                    value="1"
                                    required>

                            </div>

                        </div>


                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label class="form-label fw-semibold">
                                    Paper Size
                                </label>

                                <select name="paper_size"
                                    class="form-select" required>

                                    <option value="">Select Paper Size</option>
                                    <option value="A4">A4</option>
                                    <option value="Short">Short</option>
                                    <option value="Long">Long</option>

                                </select>

                            </div>


                            <div class="col-md-6 mb-3">

                                <label class="form-label fw-semibold">
                                    Printing Type
                                </label>

                                <select name="print_type"
                                    class="form-select" required>

                                    <option value="">Select Printing Type</option>
                                    <option value="Black & White">
                                        Black & White - ₱2.00/page
                                    </option>
                                    <option value="Colored">
                                        Colored - ₱5.00/page
                                    </option>

                                </select>

                            </div>

                        </div>


                        <div class="mb-3">

                            <label class="form-label fw-semibold">
                                Additional Instructions
                            </label>

                            <textarea name="instructions"
                                class="form-control"
                                rows="3"
                                maxlength="2000"
                                placeholder="Enter any special instructions (optional)"></textarea>

                        </div>


                        <div class="alert alert-info">

                            <strong>Pricing Information</strong>

                            <p class="mb-1">
                                Black & White: ₱2.00 per page
                            </p>

                            <p class="mb-0">
                                Colored: ₱5.00 per page
                            </p>

                            <small>
                                Final price = Pages × Copies × Price per page.
                                The system calculates the final amount upon submission.
                            </small>

                        </div>


                        <button type="submit"
                            class="btn btn-primary btn-lg w-100">

                            <i class="bi bi-send"></i>
                            Submit Printing Request

                        </button>

                    </form>


                    <div class="text-center mt-4">

                        <a href="dashboard.php"
                            class="text-decoration-none">

                            <i class="bi bi-arrow-left"></i>
                            Back to Dashboard

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<?php require_once "../includes/footer.php"; ?>
