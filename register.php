<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'includes/functions.inc';

if (is_logged_in()) {
    set_flash('flash_success', 'You are already logged in.');
    header('Location: index.php');
    exit;
}

include 'includes/db_connect.inc';

$page_title = 'PetConnect | Register';

$errors = [];
$username = '';
$email = '';
$phone = '';
$location = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $phone = trim($_POST['phone'] ?? '');
    $location = trim($_POST['location'] ?? '');

    if ($username === '') {
        $errors[] = 'Username is required.';
    }

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'A valid email is required.';
    }

    if ($password === '') {
        $errors[] = 'Password is required.';
    }

    if (empty($errors)) {
        $check_sql = "SELECT user_id FROM users WHERE email = ?";
        $check_stmt = mysqli_prepare($conn, $check_sql);

        if ($check_stmt) {
            mysqli_stmt_bind_param($check_stmt, 's', $email);
            mysqli_stmt_execute($check_stmt);
            $check_result = mysqli_stmt_get_result($check_stmt);

            if ($check_result && mysqli_num_rows($check_result) > 0) {
                $errors[] = 'An account with that email already exists.';
            }

            mysqli_stmt_close($check_stmt);
        } else {
            $errors[] = 'Unable to check for existing email.';
        }
    }

    if (empty($errors)) {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        $insert_sql = "INSERT INTO users (username, email, password, phone, location, joined_at)
                       VALUES (?, ?, ?, ?, ?, NOW())";
        $insert_stmt = mysqli_prepare($conn, $insert_sql);

        if ($insert_stmt) {
            mysqli_stmt_bind_param($insert_stmt, 'sssss', $username, $email, $password_hash, $phone, $location);

            if (mysqli_stmt_execute($insert_stmt)) {
                $new_user_id = mysqli_insert_id($conn);

                $_SESSION['user_id'] = $new_user_id;
                $_SESSION['user_name'] = $username;
                $_SESSION['user_email'] = $email;
                $_SESSION['flash_success'] = 'Welcome, ' . $username . '!';

                mysqli_stmt_close($insert_stmt);
                mysqli_close($conn);

                header('Location: index.php');
                exit;
            } else {
                $errors[] = 'Unable to create account.';
            }

            mysqli_stmt_close($insert_stmt);
        } else {
            $errors[] = 'Unable to prepare registration query.';
        }
    }
}

include 'includes/header.inc';
include 'includes/nav.inc';
?>

<main class="register-main">
    <section class="register-page">
        <h1 class="gradient-heading register-title">Register for PetConnect</h1>

        <div class="register-card">
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach ($errors as $error): ?>
                            <li><?= htmlspecialchars($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="register.php" method="post" novalidate>
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="username"
                        value="<?= htmlspecialchars($username ?? '') ?>" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email"
                        value="<?= htmlspecialchars($email ?? '') ?>" required>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>

                <div class="mb-3">
                    <label for="phone" class="form-label">Phone (Optional)</label>
                    <input type="text" class="form-control" id="phone" name="phone"
                        value="<?= htmlspecialchars($phone ?? '') ?>">
                </div>

                <div class="mb-4">
                    <label for="location" class="form-label">Location (Optional)</label>
                    <input type="text" class="form-control" id="location" name="location"
                        value="<?= htmlspecialchars($location ?? '') ?>" placeholder="e.g., Melbourne, VIC">
                </div>

                <button type="submit" class="btn register-submit-btn w-100">Sign Up</button>

                <p class="register-login-link">
                    Already have an account?
                    <a href="login.php">Login here</a>
                </p>
            </form>
        </div>
    </section>
</main>

<?php include 'includes/footer.inc'; ?>