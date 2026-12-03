<?php

declare(strict_types=1);

session_start();

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

// Only logged-in users can access this page
if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$pageTitle = 'My Reservations | A+ Library';

$reservations = [];
$errorMessage = '';

try {

    // Retrieve reservations belonging to the logged-in user
    $sql = "SELECT
                r.ISBN,
                r.ReservedDate,
                b.BookTitle,
                b.Author,
                c.CategoryDescription

            FROM Reservations r

            INNER JOIN Books b
            ON r.ISBN = b.ISBN

            INNER JOIN Categories c
            ON b.CategoryID = c.CategoryID

            WHERE r.Username = :username

            ORDER BY r.ReservedDate DESC";

    $statement = $pdo->prepare($sql);

    $statement->execute([
        ':username' => $_SESSION['username']
    ]);

    $reservations = $statement->fetchAll();

} catch (PDOException $exception) {

    error_log($exception->getMessage());

    $errorMessage =
        'Unable to retrieve your reservations. Please try again later.';
}

require_once __DIR__ . '/includes/header.php';

?>

<main id="main-content" class="reservations-page">

    <section class="reservations-hero" aria-labelledby="reservations-heading">

        <div class="reservations-hero-content">

            <p class="hero-label">YOUR READING COLLECTION</p>

            <h1 id="reservations-heading">My Reservations</h1>

            <p>
                View and manage the books you have reserved.
            </p>

        </div>

    </section>


    <!-- SUCCESS MESSAGE -->

    <?php if (isset($_SESSION['reservation_message'])): ?>

        <p role="status" style="background-color: #00C896 !important; color: #05012D !important;">
            <?= e($_SESSION['reservation_message']) ?>
        </p>

        <?php unset($_SESSION['reservation_message']); ?>

    <?php endif; ?>


    <!-- ERROR MESSAGE -->

    <?php if ($errorMessage !== ''): ?>

        <p role="alert">
            <?= e($errorMessage) ?>
        </p>


    <!-- EMPTY RESERVATIONS -->

    <?php elseif (empty($reservations)): ?>

        <section class="empty-reservations">

            <h2>No Reservations Yet</h2>

            <p>
                You haven't reserved any books yet.
                Explore our collection and find your next favourite read!
            </p>

            <a href="books.php" class="button-primary">
                Browse Books
            </a>

        </section>


    <!-- DISPLAY RESERVATIONS -->

    <?php else: ?>

        <div class="reservations-heading">

            <h2>Your Reserved Books</h2>

            <p>
                You currently have
                <?= count($reservations) ?>
                reserved
                <?= count($reservations) === 1 ? 'book' : 'books' ?>.
            </p>

        </div>


        <div class="reservation-grid">

            <?php foreach ($reservations as $reservation): ?>

                <article class="reservation-card">

                    <h3>
                        <?= e($reservation['BookTitle']) ?>
                    </h3>

                    <p>
                        <strong>Author:</strong>
                        <?= e($reservation['Author']) ?>
                    </p>

                    <p>
                        <strong>Category:</strong>
                        <?= e($reservation['CategoryDescription']) ?>
                    </p>

                    <p>
                        <strong>ISBN:</strong>
                        <?= e($reservation['ISBN']) ?>
                    </p>

                    <p>
                        <strong>Reservation Date:</strong>
                        <?= e($reservation['ReservedDate']) ?>
                    </p>


                    <!-- CUSTOM CANCELLATION CONFIRMATION -->

                    <details class="cancel-confirm">

                        <summary>
                            Cancel Reservation
                        </summary>

                        <div class="cancel-confirm-content">

                            <p>
                                Are you sure you want to cancel
                                <strong>
                                    <?= e($reservation['BookTitle']) ?>
                                </strong>?
                            </p>

                            <form
                                method="POST"
                                action="cancel_reservation.php"
                            >

                                <input
                                    type="hidden"
                                    name="isbn"
                                    value="<?= e($reservation['ISBN']) ?>"
                                >

                                <input
                                    type="hidden"
                                    name="csrf_token"
                                    value="<?= e(csrfToken()) ?>"
                                >

                                <button
                                    type="submit"
                                    aria-label="Confirm cancellation of <?= e($reservation['BookTitle']) ?>"
                                >
                                    Yes, Cancel Reservation
                                </button>

                            </form>

                            <p>
                                Close this section to keep your reservation.
                            </p>

                        </div>

                    </details>

                </article>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>