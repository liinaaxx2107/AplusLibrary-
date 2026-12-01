<?php

declare(strict_types=1);

session_start();

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

// Check authentication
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

if (!is_string($isbn) || $isbn === '' || strlen($isbn) > 20) {
    $_SESSION['reservation_message'] = 'Invalid book selection.';

    header('Location: my_reservations.php');
    exit;
}

// Verify CSRF token
if (!is_string($token) || !verifyCsrfToken($token)) {
    http_response_code(403);
    exit('Invalid security token. Please try again.');
}

try {

    $pdo->beginTransaction();

    // Lock the book record
    $bookQuery = $pdo->prepare(
        "SELECT ISBN
         FROM Books
         WHERE ISBN = ?
         FOR UPDATE"
    );

    $bookQuery->execute([$isbn]);

    $book = $bookQuery->fetch();

    // Check that this reservation belongs to the current user
    $reservationQuery = $pdo->prepare(
        "SELECT ISBN
         FROM Reservations
         WHERE ISBN = ?
         AND Username = ?
         FOR UPDATE"
    );

    $reservationQuery->execute([
        $isbn,
        $_SESSION['username']
    ]);

    $reservation = $reservationQuery->fetch();

    if (!$book || !$reservation) {

        $pdo->rollBack();

        $_SESSION['reservation_message'] =
            'Reservation not found or you do not have permission to cancel it.';

    } else {

        // Delete the reservation
        $delete = $pdo->prepare(
            "DELETE FROM Reservations
             WHERE ISBN = ?
             AND Username = ?"
        );

        $delete->execute([
            $isbn,
            $_SESSION['username']
        ]);

        // Make the book available again
        $update = $pdo->prepare(
            "UPDATE Books
             SET Reserved = 'N'
             WHERE ISBN = ?"
        );

        $update->execute([$isbn]);

        $pdo->commit();

        $_SESSION['reservation_message'] =
            'Your reservation has been cancelled successfully!';
    }

} catch (PDOException $exception) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log($exception->getMessage());

    $_SESSION['reservation_message'] =
        'Unable to cancel reservation. Please try again.';
}

header('Location: my_reservations.php');
exit;