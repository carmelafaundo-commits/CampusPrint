<?php
$page_title = $page_title ?? "CampusPrint";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo htmlspecialchars($page_title); ?> | CampusPrint</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="/school_printing_system/assets/css/style.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark custom-navbar">
    <div class="container">

        <a class="navbar-brand fw-bold" href="/school_printing_system/index.php">
            <i class="bi bi-printer"></i> CampusPrint
        </a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarContent">

            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarContent">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link" href="/school_printing_system/index.php">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/school_printing_system/index.php#services">Services</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/school_printing_system/login.php">Login</a>
                </li>

            </ul>

        </div>
    </div>
</nav>

<main>
