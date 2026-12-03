<?php

$isLoggedIn = isset($_SESSION['username']);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Carrois+Gothic+SC&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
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

    <?php if ($isLoggedIn): ?>
        <div class="header-welcome">
            Welcome back,
            <strong>
                <?= htmlspecialchars(
                    $_SESSION['firstname'] ?? $_SESSION['username'],
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>!
            </strong>
        </div>
    <?php endif; ?>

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
                    <a href="logout.php">Logout</a>
                </li>

            <?php else: ?>

                <li>
                    <a href="login.php">Login</a>
                </li>

                <li>
                    <a href="register.php" class="register-link">Register</a>
                </li>

            <?php endif; ?>
        </ul>
    </nav>

</header>