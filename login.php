<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'includes/db_connect.inc';

require_once 'includes/functions.inc';

if (is_logged_in()) {
    set_flash('flash_success', 'You are already logged in.');
    header('Location: index.php');
    exit;
}

$page_title = 'PetConnect | Login';

$errors = [];
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'A valid email is required.';
    }

    if ($password === '') {
        $errors[] = 'Password is required.';
    }

    if (empty($errors)) {
        $sql = "SELECT user_id, username, email, password FROM users WHERE email = ?";
        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 's', $email);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            $user = $result ? mysqli_fetch_assoc($result) : null;

            mysqli_stmt_close($stmt);

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = (int) $user['user_id'];
                $_SESSION['user_name'] = $user['username'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['flash_success'] = 'Welcome back, ' . $user['username'] . '!';

                mysqli_close($conn);

                header('Location: index.php');
                exit;
            } else {
                $errors[] = 'Invalid email or password.';
            }
        } else {
            $errors[] = 'Unable to prepare login query.';
        }
    }
}

include 'includes/header.inc';
include 'includes/nav.inc';
?>

<main class="login-main">
    <section class="login-page">
        <h1 class="gradient-heading login-title">Login to PetConnect</h1>

        <div class="login-card">
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach ($errors as $error): ?>
                            <li><?= htmlspecialchars($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="login.php" method="post" novalidate>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email"
                        value="<?= htmlspecialchars($email ?? '') ?>" required>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>

                <button type="submit" class="btn login-submit-btn w-100">Login</button>

                <p class="login-register-link">
                    Don’t have an account?
                    <a href="register.php">Register here</a>
                </p>
            </form>
        </div>
    </section>
</main>

<?php include 'includes/footer.inc'; ?>