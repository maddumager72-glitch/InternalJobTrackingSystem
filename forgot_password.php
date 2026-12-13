
<?php
session_start();

require_once 'config/database.php';
require_once 'config/mail.php';

$message = '';
$email = '';

// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Process password reset request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $csrfToken = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'], $csrfToken)) {

        $message = 'Invalid request. Please refresh the page and try again.';

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = 'Please enter a valid email address.';

    } else {

        try {

            // Find registered user
            $stmt = $pdo->prepare("
                SELECT user_id, full_name, email
                FROM users
                WHERE email = :email
                LIMIT 1
            ");

            $stmt->execute(['email' => $email]);

            $user = $stmt->fetch();

            // Use a generic response to protect account privacy
            if ($user) {

                // Generate secure reset token
                $token = bin2hex(random_bytes(32));

                // Store only the hashed token
                $tokenHash = hash('sha256', $token);

               

                // Remove previous unused reset tokens
                $deleteStmt = $pdo->prepare("
                    DELETE FROM password_reset_tokens
                    WHERE user_id = :user_id
                    AND used_at IS NULL
                ");

                $deleteStmt->execute([
                    'user_id' => $user['user_id']
                ]);

                // Save new reset token
                $stmt = $pdo->prepare("
                  INSERT INTO password_reset_tokens  (user_id, token_hash, expires_at)
                   VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 1 HOUR))
                   ");

$stmt->execute([
    $user['user_id'],
    $tokenHash
]);

                // Generate password reset link
                $resetLink =
                    'http://localhost/InternalJobTrackingSystem/' .
                    'reset_password.php?token=' . urlencode($token);

                // Send reset email
                $emailSent = sendResetEmail(
                    $user['email'],
                    $user['full_name'],
                    $resetLink
                );

                // Remove token if email could not be sent
                if (!$emailSent) {

                    $removeStmt = $pdo->prepare("
                        DELETE FROM password_reset_tokens
                        WHERE token_hash = :token_hash
                    ");

                    $removeStmt->execute([
                        'token_hash' => $tokenHash
                    ]);

                    error_log(
                        'Password reset email could not be sent.'
                    );
                }
            }

            $message =
                'If an account exists with that email address, ' .
                'a password reset link will be sent. ' .
                'Please check your inbox.';

        } catch (PDOException $e) {

            error_log($e->getMessage());

            $message =
                'Unable to process your request. Please try again later.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Forgot Password | Internal Job Tracking System</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="login-body">

<div class="login-container">

    <div class="login-card">

        <div class="login-logo">

            <div class="logo-icon">JB</div>

            <h2>Internal Job Tracking</h2>

            <p>Recruitment Management System</p>

        </div>

        <div class="login-heading">

            <h1>Forgot Password?</h1>

            <p>
                Enter your registered email address.
                We will send you a password reset link.
            </p>

        </div>

        <?php if ($message !== ''): ?>

            <div class="alert alert-info">
                <?php echo htmlspecialchars($message); ?>
            </div>

        <?php endif; ?>

        <form method="POST" action="">

            <input type="hidden"
                   name="csrf_token"
                   value="<?php echo htmlspecialchars(
                       $_SESSION['csrf_token']
                   ); ?>">

            <div class="form-group">

                <label for="email">Email Address</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control"
                    placeholder="Enter your registered email"
                    value="<?php echo htmlspecialchars($email); ?>"
                    required
                >

            </div>

            <button type="submit"
                    class="btn btn-primary login-button">

                Send Reset Link

            </button>

        </form>

        <div class="login-footer">

            <p>
                Remember your password?
                <a href="login.php">Back to Login</a>
            </p>

            <p>
                &copy; <?php echo date('Y'); ?>
                Internal Job Tracking System
            </p>

        </div>

    </div>

</div>

</body>
</html>
