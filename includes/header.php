<?php

$isLoggedIn = isset($_SESSION['username']);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description"
          content="A+ Library - Discover and reserve books online.">

    <title><?= htmlspecialchars($pageTitle ?? 'A+ Library') ?></title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<a class="skip-link" href="#main-content">
    Skip to main content
</a>

<header class="site-header">

    <a href="index.php" class="logo">
        A+ <span>Library</span>
    </a>

    <nav aria-label="Main navigation">

        <ul>

            <li>
                <a href="index.php">Home</a>
            </li>

            <?php if ($isLoggedIn): ?>

                <li>
                    <a href="books.php">Browse Books</a>
                </li>

                <li>
                    <a href="my_reservations.php">My Reservations</a>
                </li>

                <li>
                    <span>
                        Welcome,
                        <?= htmlspecialchars(
                            $_SESSION['firstname'] ?? $_SESSION['username'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>!
                    </span>
                </li>

                <li>
                    <a href="logout.php">Logout</a>
                </li>

            <?php else: ?>

                <li>
                    <a href="login.php">Login</a>
                </li>

                <li>
                    <a href="register.php" class="register-link">
                        Register
                    </a>
                </li>

            <?php endif; ?>

        </ul>

    </nav>

</header>