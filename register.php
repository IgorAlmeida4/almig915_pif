<?php
require_once "includes/auth.php";
require_once "includes/db.php";

if (isLoggedIn()) {
    header("Location: dashboard.php");
    exit;
}

$pageTitle = "Register";
$errors = [];          // field name => message
$generalError = "";
$success = false;
$username = $email = $phone = "";

function fieldError(array $errors, string $field): void {
    if (isset($errors[$field])) {
        echo '<span class="field-error">' . htmlspecialchars($errors[$field]) . '</span>';
    }
}

function inputClass(array $errors, string $field): string {
    return isset($errors[$field]) ? "input-error" : "";
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $email    = trim($_POST["email"] ?? "");
    $phone    = trim($_POST["phone"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm  = $_POST["confirm"] ?? "";

    if (!csrfValid()) {
        $generalError = "Your session expired. Please try again.";
    }

    // Username
    if ($username === "") {
        $errors["username"] = "Please choose a username.";
    } elseif (strlen($username) < 3) {
        $errors["username"] = "Your username is too short (minimum 3 characters).";
    } elseif (strlen($username) > 13) {
        $errors["username"] = "Your username is too long (maximum 13 characters).";
    } elseif (!preg_match('/^[A-Za-z0-9_]+$/', $username)) {
        $errors["username"] = "Username can only contain letters, numbers and underscores.";
    }

    // Email
    if ($email === "") {
        $errors["email"] = "Please enter your email address.";
    } elseif (strlen($email) > 254) {
        $errors["email"] = "Your email is too long (maximum 254 characters).";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "That doesn't look like a valid email address.";
    }

    // Phone
    if ($phone === "") {
        $errors["phone"] = "Please enter your phone number.";
    } elseif (!preg_match('/^\+?[0-9 ]{7,20}$/', $phone)) {
        $errors["phone"] = "Phone number must be 7-20 digits (spaces and a leading + are allowed).";
    }

    // Password
    if ($password === "") {
        $errors["password"] = "Please choose a password.";
    } elseif (strlen($password) < 8) {
        $errors["password"] = "Your password is too short (minimum 8 characters).";
    } elseif (strlen($password) > 72) {
        $errors["password"] = "Your password is too long (maximum 72 characters).";
    }

    // Confirm
    if ($confirm === "") {
        $errors["confirm"] = "Please confirm your password.";
    } elseif ($password !== $confirm) {
        $errors["confirm"] = "Passwords do not match.";
    }

    if (!$errors && !$generalError) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        try {
            $stmt = $conn->prepare("
                INSERT INTO User (username, email, phoneNumber, passwordHash, fk_role_holds)
                VALUES (?, ?, ?, ?, (SELECT pk_role FROM Role WHERE name = 'User'))
            ");
            $stmt->bind_param("ssss", $username, $email, $phone, $hash);
            $stmt->execute();

            $success = true;
            $username = $email = $phone = "";
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() === 1062) {
                if (str_contains($e->getMessage(), "username")) {
                    $errors["username"] = "That username is already taken.";
                } elseif (str_contains($e->getMessage(), "email")) {
                    $errors["email"] = "An account with this email already exists.";
                } else {
                    $generalError = "That username or email is already in use.";
                }
            } else {
                $generalError = "Something went wrong while creating your account. Please try again.";
            }
        }
    }
}

include "includes/header.php";
?>

<section class="section auth-section">
    <div class="auth-card">
        <span class="section-label">JOIN PIF</span>
        <h1>Create your <span class="green">account.</span></h1>

        <?php if ($success): ?>

            <div class="alert alert-success">
                ✅ Your account was created successfully! You can now log in.
            </div>
            <a href="login.php" class="btn btn-primary btn-large auth-submit">Go to login →</a>

        <?php else: ?>

            <?php if ($generalError): ?>
                <div class="alert alert-error"><?= htmlspecialchars($generalError) ?></div>
            <?php elseif ($errors): ?>
                <div class="alert alert-error">Please fix the highlighted fields below.</div>
            <?php endif; ?>

            <form method="post" novalidate>
                <input type="hidden" name="csrf" value="<?= csrfToken() ?>">

                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username"
                           class="<?= inputClass($errors, 'username') ?>"
                           value="<?= htmlspecialchars($username) ?>">
                    <?php fieldError($errors, "username"); ?>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email"
                           class="<?= inputClass($errors, 'email') ?>"
                           value="<?= htmlspecialchars($email) ?>">
                    <?php fieldError($errors, "email"); ?>
                </div>

                <div class="form-group">
                    <label for="phone">Phone number</label>
                    <input type="tel" id="phone" name="phone"
                           class="<?= inputClass($errors, 'phone') ?>"
                           value="<?= htmlspecialchars($phone) ?>">
                    <?php fieldError($errors, "phone"); ?>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password"
                           class="<?= inputClass($errors, 'password') ?>">
                    <?php fieldError($errors, "password"); ?>
                </div>

                <div class="form-group">
                    <label for="confirm">Confirm password</label>
                    <input type="password" id="confirm" name="confirm"
                           class="<?= inputClass($errors, 'confirm') ?>">
                    <?php fieldError($errors, "confirm"); ?>
                </div>

                <button type="submit" class="btn btn-primary btn-large auth-submit">
                    Create account →
                </button>
            </form>

            <p class="auth-switch">Already have an account? <a href="login.php" class="green">Log in</a></p>

        <?php endif; ?>
    </div>
</section>

<?php include "includes/footer.php"; ?>