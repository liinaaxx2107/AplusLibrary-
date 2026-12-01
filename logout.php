<?php

declare(strict_types=1);

session_start();

// Make sure the user is logged in
if (!isset($_SESSION['username'])) {
    header('Location: index.php');
    exit;
}

// Process logout only after confirmation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Check the security token
    $token = $_POST['csrf_token'] ?? '';

    if (
        !is_string($token) ||
        !isset($_SESSION['logout_token']) ||
        !hash_equals($_SESSION['logout_token'], $token)
    ) {
        http_response_code(403);
        exit('Invalid request. Please try again.');
    }

    // Clear session data
    $_SESSION = [];

    // Remove session cookie
    if (ini_get('session.use_cookies')) {

        $params = session_get_cookie_params();

        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    // Destroy session
    session_destroy();

    // Return to homepage
    header('Location: index.php');
    exit;
}

// Generate security token
$_SESSION['logout_token'] = bin2hex(random_bytes(32));

$pageTitle = 'Confirm Logout | A+ Library';

require_once __DIR__ . '/includes/header.php';

?>

<main id="main-content" class="auth-page logout-page">

    <section class="auth-panel logout-panel"
             aria-labelledby="logout-heading">

        <div class="logout-icon" aria-hidden="true">
            !
        </div>

        <p class="section-label">
            BEFORE YOU GO
        </p>

        <h1 id="logout-heading">
            Leaving Already?
        </h1>

        <p class="auth-description">
            Are you sure you want to log out of your
            A+ Library account?
        </p>

        <p class="logout-information">
            You can always come back and continue
            exploring our collection.
        </p>

        <form method="POST" action="logout.php"
              class="logout-actions">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars(
                    $_SESSION['logout_token'],
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>"
            >

            <button type="submit">
                Yes, Log Me Out
            </button>

            <a href="index.php" class="logout-cancel">
                No, Take Me Back
            </a>

        </form>

    </section>

</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>