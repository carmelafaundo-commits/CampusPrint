<?php

require_once "config/database.php";

$errors = [];
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $student_id = trim($_POST["student_id"] ?? "");
    $full_name = trim($_POST["full_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";

    // Validate required fields
    if ($student_id === "" || $full_name === "" || $email === "" || $password === "") {
        $errors[] = "Please complete all required fields.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }

    if (strlen($password) < 8) {
        $errors[] = "Password must be at least 8 characters.";
    }

    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match.";
    }

    // Check for existing student ID or email
    if (empty($errors)) {

        $check = $conn->prepare(
            "SELECT id FROM users WHERE student_id = ? OR email = ?"
        );

        $check->bind_param("ss", $student_id, $email);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            $errors[] = "Student ID or email is already registered.";
        }

        $check->close();
    }

    // Save new student account
    if (empty($errors)) {

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $role = "student";

        $stmt = $conn->prepare(
            "INSERT INTO users
            (student_id, full_name, email, password, role)
            VALUES (?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "sssss",
            $student_id,
            $full_name,
            $email,
            $hashed_password,
            $role
        );

        if ($stmt->execute()) {
            $success = "Registration successful! You can now log in.";
        } else {
            $errors[] = "Registration failed. Please try again.";
        }

        $stmt->close();
    }
}

$page_title = "Student Registration";
require_once "includes/header.php";

?>

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-md-7 col-lg-6">

            <div class="card shadow border-0">

                <div class="card-body p-4 p-md-5">

                    <div class="text-center mb-4">

                        <i class="bi bi-person-plus-fill display-4 text-primary"></i>

                        <h2 class="fw-bold mt-2">Student Registration</h2>

                        <p class="text-muted">
                            Create your CampusPrint account.
                        </p>

                    </div>

                    <?php if (!empty($errors)): ?>

                        <div class="alert alert-danger">

                            <?php foreach ($errors as $error): ?>
                                <p class="mb-1">
                                    <?php echo htmlspecialchars($error); ?>
                                </p>
                            <?php endforeach; ?>

                        </div>

                    <?php endif; ?>

                    <?php if ($success): ?>

                        <div class="alert alert-success">
                            <?php echo htmlspecialchars($success); ?>
                            <a href="login.php">Log in here.</a>
                        </div>

                    <?php endif; ?>


                    <form method="POST" action="register.php">

                        <div class="mb-3">
                            <label class="form-label">Student ID</label>
                            <input type="text" name="student_id"
                                class="form-control" required
                                value="<?php echo htmlspecialchars($_POST['student_id'] ?? ''); ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="full_name"
                                class="form-control" required
                                value="<?php echo htmlspecialchars($_POST['full_name'] ?? ''); ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email"
                                class="form-control" required
                                value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password"
                                class="form-control" minlength="8" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Confirm Password</label>
                            <input type="password" name="confirm_password"
                                class="form-control" minlength="8" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            Create Account
                        </button>

                    </form>

                    <p class="text-center mt-4 mb-0">
                        Already have an account?
                        <a href="login.php">Log in</a>
                    </p>

                </div>

            </div>

        </div>

    </div>

</div>

<?php require_once "includes/footer.php"; ?>
