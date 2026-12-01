<?php
require_once "includes/auth.php";
require_once "includes/db.php";

if (isLoggedIn()) {
    header("Location: dashboard.php");
    exit;
}

$pageTitle = "Log in";
$error = "";
$identifier = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $identifier = trim($_POST["identifier"] ?? "");
    $password   = $_POST["password"] ?? "";

    if (!csrfValid()) {
        $error = "Invalid form submission. Please try again.";
    } else {
        $stmt = $conn->prepare("
            SELECT User.pk_user, User.username, User.passwordHash, Role.name AS role
            FROM User
            JOIN Role ON Role.pk_role = User.fk_role_holds
            WHERE User.username = ? OR User.email = ?
        ");
        $stmt->bind_param("ss", $identifier, $identifier);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        if ($user && password_verify($password, $user["passwordHash"])) {
            session_regenerate_id(true);
            $_SESSION["user_id"]  = (int)$user["pk_user"];
            $_SESSION["username"] = $user["username"];
            $_SESSION["role"]     = $user["role"];
            header("Location: dashboard.php");
            exit;
        }
        $error = "Incorrect username/email or password.";
    }
}

include "includes/header.php";
?>

<section class="section auth-section">
    <div class="auth-card">
        <span class="section-label">WELCOME BACK</span>
        <h1>Log in to <span class="green">PIF.</span></h1>

        <?php if (isset($_GET["registered"])): ?>
            <div class="alert alert-success">Account created! You can log in now.</div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="post">
            <input type="hidden" name="csrf" value="<?= csrfToken() ?>">

            <div class="form-group">
                <label for="identifier">Username or email</label>
                <input type="text" id="identifier" name="identifier"
                       value="<?= htmlspecialchars($identifier) ?>" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>

            <button type="submit" class="btn btn-primary btn-large auth-submit">
                Log in →
            </button>
        </form>

        <p class="auth-switch">No account yet? <a href="register.php" class="green">Create one</a></p>
    </div>
</section>

<?php include "includes/footer.php"; ?>