<?php

declare(strict_types=1);

session_start();

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Login | A+ Library';

$errors = [];
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {

        $errors[] = 'Please enter both username and password.';

    } else {

        try {

            // Find user in database
            $sql = "SELECT Username, `Password`, FirstName
                    FROM Users
                    WHERE Username = ?";

            $statement = $pdo->prepare($sql);
            $statement->execute([$username]);

            $user = $statement->fetch();

            // Verify password
            if ($user && password_verify($password, $user['Password'])) {

                // Create a new secure session
                session_regenerate_id(true);

                $_SESSION['username'] = $user['Username'];
                $_SESSION['firstname'] = $user['FirstName'];

                // Redirect to homepage
                header('Location: index.php');
                exit;

            } else {

                $errors[] = 'Incorrect username or password.';

            }

        } catch (PDOException $exception) {

            error_log($exception->getMessage());

            $errors[] = 'Unable to log in. Please try again later.';
        }
    }
}

require_once __DIR__ . '/includes/header.php';

?>

<main id="main-content" class="auth-page login-page">

    <section class="auth-panel" aria-labelledby="login-heading">

    <h1 id="login-heading">Welcome Back!</h1>
    <p class="auth-description">
         Sign in to continue exploring A+ Library.
    </p>

    

    <?php if (!empty($errors)): ?>

        <div role="alert">

            <?php foreach ($errors as $error): ?>

                <p><?= e($error) ?></p>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

    <form method="POST" action="login.php" class="auth-form">

        <div>

            <label for="username">Username</label>

            <input
                type="text"
                id="username"
                name="username"
                autocomplete="username"
                value="<?= e($username) ?>"
                required
            >

        </div>

        <div>

            <label for="password">Password</label>

            <input
                type="password"
                id="password"
                name="password"
                autocomplete="current-password"
                required
            >

        </div>

        <button type="submit">
            Login
        </button>

    </form>

    <p>
        Don't have an account?
        <a href="register.php">Register here</a>.
    </p>

</section>
</main>
    

<?php require_once __DIR__ . '/includes/footer.php'; ?>