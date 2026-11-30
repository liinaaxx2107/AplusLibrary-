<?php
declare(strict_types=1);
require_once __DIR__ . '/config/database.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="A+ Library - Discover, explore and reserve your favourite books online.">

    <title>A+ Library | Online Books</title>
</head>

<body>

    <a href="#main-content">Skip to main content</a>

    <header>
        <h1>A+ Library</h1>
        <p>Online Books</p>
    </header>

    <main id="main-content">

    
        <h2>Welcome to A+ Library!</h2>

        <p>
            Your online destination to discover,
            explore and reserve books.
        </p>
        
        <p>Database connection successful!</p>
        <p>PHP is running successfully!</p>

    </main>

    <footer>
        <p>&copy; <?= date('Y') ?> A+ Library. All rights reserved.</p>
    </footer>

</body>

</html>