
<?php
session_start();

require_once 'config/database.php';

$error = '';
$email = '';

$dashboardPages = [
    'admin'       => 'admin/dashboard.php',
    'applicant'   => 'applicant/dashboard.php',
    'recruitment' => 'recruitment/dashboard.php',
    'interviewer' => 'interviewer/dashboard.php',
    'management'  => 'management/dashboard.php'
];

// Redirect already logged-in users
if (isset($_SESSION['user_id'], $_SESSION['role'])) {
    $role = $_SESSION['role'];

    if (isset($dashboardPages[$role])) {
        header('Location: ' . $dashboardPages[$role]);
        exit;
    }
}

// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $csrfToken = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'], $csrfToken)) {
        $error = 'Invalid request. Please refresh the page and try again.';

    } elseif ($email === '' || $password === '') {
        $error = 'Please enter your email address and password.';

    } else {

        try {
            $sql = "SELECT user_id, full_name, email, password, role, account_status
                    FROM users
                    WHERE email = :email
                    LIMIT 1";

            $stmt = $pdo->prepare($sql);
            $stmt->execute(['email' => $email]);

            $user = $stmt->fetch();

            if (!$user || !password_verify($password, $user['password'])) {

                $error = 'Invalid email address or password.';

            } elseif ($user['account_status'] === 'pending') {

                $error = 'Your account is waiting for Administrator approval.';

            } elseif ($user['account_status'] === 'rejected') {

                $error = 'Your account registration has been rejected.';

            } elseif ($user['account_status'] === 'inactive') {

                $error = 'Your account is inactive. Please contact the Administrator.';

            } elseif ($user['account_status'] === 'active') {

                $role = $user['role'];

                if (!isset($dashboardPages[$role])) {
                    $error = 'Invalid user role. Please contact the Administrator.';

                } else {

                    session_regenerate_id(true);

                    $_SESSION['user_id'] = $user['user_id'];
                    $_SESSION['full_name'] = $user['full_name'];
                    $_SESSION['email'] = $user['email'];
                    $_SESSION['role'] = $user['role'];

                    unset($_SESSION['csrf_token']);

                    header('Location: ' . $dashboardPages[$role]);
                    exit;
                }

            } else {
                $error = 'Unable to process your login. Please contact the Administrator.';
            }

        } catch (PDOException $e) {
            error_log($e->getMessage());
            $error = 'A system error occurred. Please try again later.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | Internal Job Tracking System</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="login-body">

<div class="login-container">

    <div class="login-card">

        <div class="login-logo">
            <div class="logo-icon">JS</div>
            <h2>Internal Job Tracking</h2>
            <p>Recruitment Management System</p>
        </div>

        <div class="login-heading">
            <h1>Welcome </h1>
            <p>Please sign in to continue</p>
        </div>

        <?php if ($error !== ''): ?>
            <div class="alert alert-danger">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">

            <input
                type="hidden"
                name="csrf_token"
                value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>"
            >

            <div class="form-group">
                <label for="email">Email Address</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control"
                    placeholder="Enter your email address"
                    value="<?php echo htmlspecialchars($email); ?>"
                    required
                    autocomplete="username"
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-control"
                    placeholder="Enter your password"
                    required
                    autocomplete="current-password"
                >
            </div>

            <button type="submit" class="btn btn-primary login-button">
                Sign In
            </button>

        </form>

<div class="forgot-password">
    <a href="forgot_password.php">Forgot Password?</a>
     </div>

<div class="forgot-password">
    <a href="register.php">Sign Up</a>
     </div>

<div class="login-footer">
            <p>Internal Job Application Tracking System</p>
            <p>&copy; <?php echo date('Y'); ?> All Rights Reserved.</p>
        </div>

    </div>

</div>

</body>
</html>
