
<?php
require_once 'config/database.php';
require_once 'config/auth.php';

$error = '';
$success = '';

$token = $_POST['token'] ?? $_GET['token'] ?? '';

$resetRecord = null;

if (
    is_string($token) &&
    preg_match('/^[a-f0-9]{64}$/', $token)
) {
    $tokenHash = hash('sha256', $token);

    $stmt = $pdo->prepare(
        "SELECT id, user_id
         FROM password_reset_tokens
         WHERE token_hash = ?
         AND expires_at > NOW()
         AND used_at IS NULL"
    );

    $stmt->execute([$tokenHash]);
    $resetRecord = $stmt->fetch(PDO::FETCH_ASSOC);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if (!$resetRecord) {

        $error = 'Invalid or expired reset link.';

    } elseif (strlen($password) < 8) {

        $error = 'Password must contain at least 8 characters.';

    } elseif ($password !== $confirmPassword) {

        $error = 'Passwords do not match.';

    } else {

        try {
            $pdo->beginTransaction();

            $check = $pdo->prepare(
                "SELECT id, user_id
                 FROM password_reset_tokens
                 WHERE id = ?
                 AND token_hash = ?
                 AND expires_at > NOW()
                 AND used_at IS NULL
                 FOR UPDATE"
            );

            $check->execute([
                $resetRecord['id'],
                hash('sha256', $token)
            ]);

            $record = $check->fetch(PDO::FETCH_ASSOC);

            if (!$record) {

                $pdo->rollBack();
                $error = 'Invalid or expired reset link.';

            } else {

                $hashedPassword = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                $update = $pdo->prepare(
                    "UPDATE users
                     SET password = ?
                     WHERE user_id = ?"
                );

                $update->execute([
                    $hashedPassword,
                    $record['user_id']
                ]);

                $used = $pdo->prepare(
                    "UPDATE password_reset_tokens
                     SET used_at = NOW()
                     WHERE id = ?"
                );

                $used->execute([$record['id']]);

                $pdo->commit();

                $success = 'Your password has been changed successfully.';
                $resetRecord = null;
            }

        } catch (PDOException $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $error = 'Unable to update your password. Please try again.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Password</title>
</head>
<body>

<h2>Reset Your Password</h2>

<?php if ($error): ?>
    <p style="color:red;"><?= e($error) ?></p>
<?php endif; ?>

<?php if ($success): ?>

    <p style="color:green;"><?= e($success) ?></p>
    <p><a href="login.php">Go to Login</a></p>

<?php elseif ($resetRecord): ?>

    <form method="POST">

        <input type="hidden"
               name="csrf_token"
               value="<?= e(csrf_token()) ?>">

        <input type="hidden"
               name="token"
               value="<?= e($token) ?>">

        <p>
            <label>New Password:</label><br>
            <input type="password" name="password"
                   minlength="8" required>
        </p>

        <p>
            <label>Confirm New Password:</label><br>
            <input type="password" name="confirm_password"
                   minlength="8" required>
        </p>

        <button type="submit">Update Password</button>

    </form>

<?php else: ?>

    <p>This reset link is invalid or has expired.</p>
    <p><a href="forgot_password.php">Request another link</a></p>

<?php endif; ?>

</body>
</html>
