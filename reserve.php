<?php

declare(strict_types=1);

session_start();

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

// Only logged-in users can reserve books
if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

// Only POST requests are accepted
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed.');
}

// Retrieve submitted information
$isbn = $_POST['isbn'] ?? '';
$token = $_POST['csrf_token'] ?? '';

// Validate ISBN
if (!is_string($isbn) || $isbn === '' || strlen($isbn) > 20) {
    $_SESSION['reservation_message'] =
        'Invalid book selection.';

    header('Location: books.php');
    exit;
}

// Validate security token
if (
    !is_string($token) ||
    !verifyCsrfToken($token)
) {
    http_response_code(403);
    exit('Invalid security token. Please refresh the page.');
}

try {

    // Start database transaction
    $pdo->beginTransaction();

    // Lock the book record to prevent simultaneous reservations
    $sql = "SELECT ISBN, Reserved
            FROM Books
            WHERE ISBN = :isbn
            FOR UPDATE";

    $statement = $pdo->prepare($sql);
    $statement->execute([':isbn' => $isbn]);

    $book = $statement->fetch();

    if (!$book) {

        $pdo->rollBack();

        $_SESSION['reservation_message'] =
            'Book not found.';

    } else {

        // Check whether a reservation already exists
        $checkReservation = $pdo->prepare(
            "SELECT ISBN FROM Reservations WHERE ISBN = ?"
        );

        $checkReservation->execute([$isbn]);

        if (
            $book['Reserved'] === 'Y' ||
            $checkReservation->fetch()
        ) {

            $pdo->rollBack();

            $_SESSION['reservation_message'] =
                'Sorry, this book has already been reserved.';

        } else {

            // Insert reservation with today's date
            $insert = $pdo->prepare(
                "INSERT INTO Reservations
                 (ISBN, Username, ReservedDate)
                 VALUES (?, ?, CURDATE())"
            );

            $insert->execute([
                $isbn,
                $_SESSION['username']
            ]);

            // Update book availability
            $update = $pdo->prepare(
                "UPDATE Books
                 SET Reserved = 'Y'
                 WHERE ISBN = ?"
            );

            $update->execute([$isbn]);

            // Save transaction
            $pdo->commit();

            $_SESSION['reservation_message'] =
                'Book reserved successfully!';
        }
    }

} catch (PDOException $exception) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log($exception->getMessage());

    $_SESSION['reservation_message'] =
        'Unable to reserve this book. Please try again.';
}

// Return to book catalogue
header('Location: books.php');
exit;
