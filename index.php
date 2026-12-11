<?php
session_start();
?>

<!DOCTYPE html>
<html>

<head>
    <title>DailyPulse</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body>

<!-- Navigation Bar -->

<nav class="navbar navbar-light py-3">

    <div class="container">

        <a class="navbar-brand fw-bold" href="index.php">
            DailyPulse
        </a>

        <div>

            <a href="index.php" class="text-dark text-decoration-none me-3">
                Home
            </a>

            <?php if (isset($_SESSION["admin_name"])) { ?>

                <a href="admin.php" class="text-dark text-decoration-none me-3">
                    Admin Dashboard
                </a>

                <a href="logout.php" class="text-dark text-decoration-none">
                    Logout
                </a>

            <?php } elseif (isset($_SESSION["user_name"])) { ?>

                <a href="admin_login.php" class="text-dark text-decoration-none me-3">
                    Admin Login
                </a>

                <a href="logout.php" class="text-dark text-decoration-none">
                    Logout
                </a>

            <?php } else { ?>

                <a href="login.php" class="text-dark text-decoration-none me-3">
                    Login
                </a>

                <a href="signup.php" class="text-dark text-decoration-none me-3">
                    Sign Up
                </a>

                <a href="admin_login.php" class="text-dark text-decoration-none">
                    Admin Login
                </a>

            <?php } ?>

        </div>

    </div>

</nav>

<!-- Main Content -->

<div class="container mt-5">

    <?php
    if (isset($_SESSION["user_name"])) {
        echo "<p class='text-center'>Welcome, "
             . htmlspecialchars($_SESSION["user_name"])
             . "</p>";
    } elseif (isset($_SESSION["admin_name"])) {
        echo "<p class='text-center'>Welcome, "
             . htmlspecialchars($_SESSION["admin_name"])
             . "</p>";
    }
    ?>

    <h1 class="text-center fw-bold">
        Featured Stories
    </h1>

    <p class="text-center text-secondary">
        Simple updates on everyday gadgets and modern tech.
    </p>

    <div class="row justify-content-center mt-4">

        <!-- Smartwatch News -->

        <div class="col-md-5 mb-4">

            <div class="card shadow-sm h-100">

                <img src="images/minimalist_smartwatch.jpg"
                     class="card-img-top"
                     style="height: 250px; object-fit: cover;"
                     alt="Minimalist Smartwatch">

                <div class="card-body">

                    <h5 class="card-title">
                        Smartwatches Focus on Everyday Health
                    </h5>

                    <p class="card-text">
                        Modern wearables are becoming lighter and easier to
                        use. Improved sensors track sleep, heart rate, and
                        daily movement with multi-day battery life for busy
                        routines.
                    </p>

                </div>

            </div>

        </div>

        <!-- Headphones News -->

        <div class="col-md-5 mb-4">

            <div class="card shadow-sm h-100">

                <img src="images/minimalist_headphones.jpg"
                     class="card-img-top"
                     style="height: 250px; object-fit: cover;"
                     alt="Minimalist Wireless Headphones">

                <div class="card-body">

                    <h5 class="card-title">
                        Wireless Audio Gets Longer Battery Life
                    </h5>

                    <p class="card-text">
                        New wireless headphones offer clearer sound, gentle
                        noise cancellation, and fast USB-C charging. Clean
                        designs make them comfortable for study, travel,
                        and daily work.
                    </p>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- Footer -->

<footer class="bg-light text-center py-3 mt-4">

    <p class="mb-0">
        DailyPulse
    </p>

</footer>

</body>

</html>