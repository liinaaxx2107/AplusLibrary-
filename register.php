<?php

declare(strict_types=1);

session_start();

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Register | A+ Library';

$errors = [];
$successMessage = '';

$values = [
    'username' => '',
    'firstname' => '',
    'surname' => '',
    'address1' => '',
    'address2' => '',
    'city' => '',
    'country_code' => '+353',
    'mobile' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Collect form information
    foreach ($values as $field => $value) {

        $input = $_POST[$field] ?? '';

        $values[$field] = is_string($input)
            ? trim($input)
            : '';
    }

    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    $password = is_string($password) ? $password : '';
    $confirmPassword = is_string($confirmPassword)
        ? $confirmPassword
        : '';

    // Check required fields
    $labels = [
        'country_code' => 'Country code',
        'username' => 'Username',
        'firstname' => 'First name',
        'surname' => 'Surname',
        'address1' => 'Address line 1',
        'address2' => 'Address line 2',
        'city' => 'City',
        'mobile' => 'Mobile number'
    ];

    foreach ($labels as $field => $label) {

        if ($values[$field] === '') {
            $errors[$field] = "$label is required.";
        }
    }

    // Check username length
    if (strlen($values['username']) > 50) {
        $errors['username'] = 'Username cannot exceed 50 characters.';
    }

    // Validate mobile number

    // Validate country code
$allowedCountryCodes = [
    '+353',
    '+380',
    '+44',
    '+48',
    '+49',
    '+33',
    '+1'
];

if (!in_array($values['country_code'], $allowedCountryCodes, true)) {
    $errors['country_code'] = 'Please select a valid country code.';
}
    if (
        $values['mobile'] !== '' &&
        !preg_match('/^[0-9]{10}$/', $values['mobile'])
    ) {
        $errors['mobile'] =
            'Mobile number must contain exactly 10 digits.';
    }

    // Validate password length (exactly 6 characters)
    if (preg_match('/^.{6}$/us', $password) !== 1) {
        $errors['password'] =
            'Password must contain exactly 6 characters.';
    }

    // Confirm password
    if ($password !== $confirmPassword) {
        $errors['confirm_password'] =
            'Passwords do not match.';
    }

    // Continue only if validation succeeds
    if (empty($errors)) {

        try {

            // Check whether username already exists
            $checkUser = $pdo->prepare(
                'SELECT Username FROM Users WHERE Username = ?'
            );

            $checkUser->execute([$values['username']]);

            if ($checkUser->fetch()) {

                $errors['username'] =
                    'This username is already taken.';

            } else {

                // Securely hash the password
                $hashedPassword = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                // Insert new user into database
                $sql = "INSERT INTO Users
                (Username, `Password`, FirstName, Surname,
                AddressLine1, AddressLine2, City, CountryCode, Mobile)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

                $statement = $pdo->prepare($sql);

                $statement->execute([
                    $values['username'],
                    $hashedPassword,
                    $values['firstname'],
                    $values['surname'],
                    $values['address1'],
                    $values['address2'],
                    $values['city'],
                    $values['country_code'],
                    $values['mobile']
                ]);

                $successMessage =
                    'Registration successful! You can now log in.';

                // Clear form values after successful registration
                foreach ($values as $field => $value) {
                    $values[$field] = '';
                }
            }

        } catch (PDOException $exception) {

            error_log($exception->getMessage());

            if ($exception->getCode() === '23000') {

                $errors['username'] =
                    'This username is already taken.';

            } else {
                    $errors['general'] =
                        'Something went wrong. Please try again later.';
            }
        }
    }
}

require_once __DIR__ . '/includes/header.php';

?>

<main id="main-content" class="auth-page registration-page">

    <section class="auth-panel registration-panel"
             aria-labelledby="register-heading">

    <h1 id="register-heading">Create Your Account</h1>

<p class="auth-description">
    Join A+ Library and discover your next favourite book.
</p>

    <?php if ($successMessage): ?>

        <p role="status">
            <?= e($successMessage) ?>
        </p>

    <?php endif; ?>

    <?php if (!empty($errors)): ?>

        <section role="alert" aria-labelledby="error-heading">

            <h2 id="error-heading">
                Please correct the following errors:
            </h2>

            <ul>

                <?php foreach ($errors as $error): ?>

                    <li><?= e($error) ?></li>

                <?php endforeach; ?>

            </ul>

        </section>

    <?php endif; ?>

    <form method="POST" action="register.php" class="auth-form registration-form">

        <div>
            <label for="username">Username</label>

            <input
                type="text"
                id="username"
                name="username"
                maxlength="50"
                autocomplete="username"
                value="<?= e($values['username']) ?>"
                required
            >
        </div>

        <div>
            <label for="firstname">First Name</label>

            <input
                type="text"
                id="firstname"
                name="firstname"
                maxlength="80"
                autocomplete="given-name"
                value="<?= e($values['firstname']) ?>"
                required
            >
        </div>

        <div>
            <label for="surname">Surname</label>

            <input
                type="text"
                id="surname"
                name="surname"
                maxlength="80"
                autocomplete="family-name"
                value="<?= e($values['surname']) ?>"
                required
            >
        </div>

        <div>
            <label for="address1">Address Line 1</label>

            <input
                type="text"
                id="address1"
                name="address1"
                maxlength="150"
                autocomplete="address-line1"
                value="<?= e($values['address1']) ?>"
                required
            >
        </div>

        <div>
            <label for="address2">Address Line 2</label>

            <input
                type="text"
                id="address2"
                name="address2"
                maxlength="150"
                autocomplete="address-line2"
                value="<?= e($values['address2']) ?>"
                required
            >
        </div>

        <div>
            <label for="city">City</label>

            <input
                type="text"
                id="city"
                name="city"
                maxlength="100"
                autocomplete="address-level2"
                value="<?= e($values['city']) ?>"
                required
            >
        </div>
            <div>
                <label for="country_code">Country Code</label>

                <select
                    id="country_code"
                    name="country_code"
                    required
                >
                    <option value="+353" <?= $values['country_code'] === '+353' ? 'selected' : '' ?>>+353 Ireland</option>
                    <option value="+380" <?= $values['country_code'] === '+380' ? 'selected' : '' ?>>+380 Ukraine</option>
                    <option value="+44" <?= $values['country_code'] === '+44' ? 'selected' : '' ?>>+44 United Kingdom</option>
                    <option value="+48" <?= $values['country_code'] === '+48' ? 'selected' : '' ?>>+48 Poland</option>
                    <option value="+49" <?= $values['country_code'] === '+49' ? 'selected' : '' ?>>+49 Germany</option>
                    <option value="+33" <?= $values['country_code'] === '+33' ? 'selected' : '' ?>>+33 France</option>
                    <option value="+1" <?= $values['country_code'] === '+1' ? 'selected' : '' ?>>+1 United States</option>
                </select>
            </div>
        <div>
            <label for="mobile">Mobile Number</label>

            <input
                type="tel"
                id="mobile"
                name="mobile"
                maxlength="10"
                pattern="[0-9]{10}"
                inputmode="numeric"
                autocomplete="tel"
                value="<?= e($values['mobile']) ?>"
                aria-describedby="mobile-help"
                required
            >

            <small id="mobile-help">
                Enter exactly 10 digits.
            </small>
        </div>

        <div>
            <label for="password">Password</label>

            <input
                type="password"
                id="password"
                name="password"
                minlength="6"
                autocomplete="new-password"
                required
            >

            <small>Exactly 6 characters.</small>
        </div>

        <div>
            <label for="confirm_password">
                Confirm Password
            </label>

            <input
                type="password"
                id="confirm_password"
                name="confirm_password"
                minlength="6"
                autocomplete="new-password"
                required
            >
        </div>

        <button type="submit">
            Create Account
        </button>

    </form>
        </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>