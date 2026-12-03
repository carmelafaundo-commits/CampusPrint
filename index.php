<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CampusPrint | School Printing Center</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>

    <!-- NAVIGATION BAR -->
    <nav class="navbar navbar-expand-lg navbar-dark custom-navbar">
        <div class="container">

            <a class="navbar-brand fw-bold" href="index.php">
                <i class="bi bi-printer"></i> CampusPrint
            </a>

            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarContent">

                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarContent">

                <ul class="navbar-nav ms-auto align-items-lg-center">

                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#services">Services</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#how-it-works">How It Works</a>
                    </li>

                    <li class="nav-item ms-lg-3">
                        <a href="login.php" class="btn btn-outline-light">
                            Login
                        </a>
                    </li>

                    <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                        <a href="register.php" class="btn btn-warning">
                            Register
                        </a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>


    <!-- HERO SECTION -->
    <section class="hero-section">

        <div class="container">

            <div class="row align-items-center">

                <div class="col-lg-7">

                    <span class="badge bg-warning text-dark mb-3">
                        SCHOOL PRINTING SERVICES
                    </span>

                    <h1 class="display-4 fw-bold">
                        Your Documents,
                        <span class="text-warning">Printed with Ease.</span>
                    </h1>

                    <p class="lead mt-3">
                        Submit your printing and photocopying requests
                        online and track your job from submission
                        to pickup.
                    </p>

                    <div class="mt-4">

                        <a href="register.php" class="btn btn-warning btn-lg me-2">
                            Get Started
                            <i class="bi bi-arrow-right"></i>
                        </a>

                        <a href="#services" class="btn btn-outline-light btn-lg">
                            Our Services
                        </a>

                    </div>

                </div>

                <div class="col-lg-5 text-center mt-5 mt-lg-0">

                    <div class="hero-icon">
                        <i class="bi bi-printer-fill"></i>
                    </div>

                    <h4 class="mt-3">Fast. Easy. Convenient.</h4>

                    <p>
                        Manage your printing requests in one place.
                    </p>

                </div>

            </div>

        </div>

    </section>


    <!-- SERVICES SECTION -->
    <section class="py-5" id="services">

        <div class="container">

            <div class="text-center mb-5">

                <h2 class="fw-bold">Our Services</h2>

                <p class="text-muted">
                    Printing solutions for students and school personnel.
                </p>

            </div>

            <div class="row g-4">

                <div class="col-md-4">

                    <div class="service-card text-center">

                        <i class="bi bi-file-earmark-text service-icon"></i>

                        <h5 class="fw-bold mt-3">Document Printing</h5>

                        <p class="text-muted">
                            Print school documents in black and white
                            or colored formats.
                        </p>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="service-card text-center">

                        <i class="bi bi-copy service-icon"></i>

                        <h5 class="fw-bold mt-3">Photocopying</h5>

                        <p class="text-muted">
                            Request document photocopies with
                            convenient job tracking.
                        </p>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="service-card text-center">

                        <i class="bi bi-clock-history service-icon"></i>

                        <h5 class="fw-bold mt-3">Job Tracking</h5>

                        <p class="text-muted">
                            Monitor the progress of your printing
                            requests until pickup.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- HOW IT WORKS SECTION -->
    <section class="how-section py-5" id="how-it-works">

        <div class="container">

            <div class="text-center mb-5">

                <h2 class="fw-bold">How It Works</h2>

                <p class="text-muted">
                    Three simple steps to get your documents printed.
                </p>

            </div>

            <div class="row text-center g-4">

                <div class="col-md-4">

                    <div class="step-number">1</div>

                    <h5 class="fw-bold mt-3">Submit a Request</h5>

                    <p class="text-muted">
                        Log in and provide your printing or
                        photocopying details.
                    </p>

                </div>

                <div class="col-md-4">

                    <div class="step-number">2</div>

                    <h5 class="fw-bold mt-3">Track Your Job</h5>

                    <p class="text-muted">
                        Monitor your request while the staff
                        processes your documents.
                    </p>

                </div>

                <div class="col-md-4">

                    <div class="step-number">3</div>

                    <h5 class="fw-bold mt-3">Pay and Pick Up</h5>

                    <p class="text-muted">
                        Pay in cash and collect your completed
                        printing job.
                    </p>

                </div>

            </div>

        </div>

    </section>


    <!-- FOOTER -->
    <footer class="footer text-center">

        <div class="container">

            <h5 class="fw-bold">
                <i class="bi bi-printer"></i> CampusPrint
            </h5>

            <p class="mb-1">
                School Printing & Photocopy Center Job Tracking System
            </p>

            <small>
                &copy; <?php echo date("Y"); ?> CampusPrint.
                All Rights Reserved.
            </small>

        </div>

    </footer>


    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

