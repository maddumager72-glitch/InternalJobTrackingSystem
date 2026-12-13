
<?php
session_start();

require_once '../config/database.php';

// Check Administrator access
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

if (($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];

$message = '';
$error = '';

// Create CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Get Administrator details
$stmt = $pdo->prepare(
    "SELECT user_id, full_name, email, employee_id,
            phone, department, job_title, password
     FROM users
     WHERE user_id = ? AND role = 'admin'
     LIMIT 1"
);

$stmt->execute([$user_id]);
$admin = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$admin) {
    die("Administrator account not found.");
}

// Process form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? '';

    if (!$token || !hash_equals($_SESSION['csrf_token'], $token)) {

        $error = "Invalid request. Please try again.";

    } else {

        $action = $_POST['action'] ?? '';
        $current_password = $_POST['current_password'] ?? '';

        if (!password_verify($current_password, $admin['password'])) {

            $error = "Your current password is incorrect.";

        } elseif ($action === 'update_profile') {

            $full_name = trim($_POST['full_name'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $department = trim($_POST['department'] ?? '');
            $job_title = trim($_POST['job_title'] ?? '');

            if ($full_name === '') {

                $error = "Full name is required.";

            } elseif (
                strlen($full_name) > 150 ||
                strlen($phone) > 20 ||
                strlen($department) > 150 ||
                strlen($job_title) > 150
            ) {

                $error = "One or more fields exceed the allowed length.";

            } else {

                $stmt = $pdo->prepare(
                    "UPDATE users
                     SET full_name = ?,
                         phone = ?,
                         department = ?,
                         job_title = ?
                     WHERE user_id = ? AND role = 'admin'"
                );

                $stmt->execute([
                    $full_name,
                    $phone !== '' ? $phone : null,
                    $department !== '' ? $department : null,
                    $job_title !== '' ? $job_title : null,
                    $user_id
                ]);

                $_SESSION['full_name'] = $full_name;

                $message = "Profile updated successfully.";

            }

        } elseif ($action === 'change_password') {

            $new_password = $_POST['new_password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';

            if (strlen($new_password) < 8) {

                $error = "New password must contain at least 8 characters.";

            } elseif ($new_password !== $confirm_password) {

                $error = "New password and confirmation do not match.";

            } else {

                $hashed_password = password_hash(
                    $new_password,
                    PASSWORD_DEFAULT
                );

                $stmt = $pdo->prepare(
                    "UPDATE users
                     SET password = ?
                     WHERE user_id = ? AND role = 'admin'"
                );

                $stmt->execute([$hashed_password, $user_id]);

                $message = "Password changed successfully.";

            }

        } else {

            $error = "Invalid action.";

        }

        // Refresh Administrator details
        $stmt = $pdo->prepare(
            "SELECT user_id, full_name, email, employee_id,
                    phone, department, job_title, password
             FROM users
             WHERE user_id = ? AND role = 'admin'
             LIMIT 1"
        );

        $stmt->execute([$user_id]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);
    }
}

function h($value) {
    return htmlspecialchars(
        (string)($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Administrator Profile</title>

    <style>

        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            background: #f4f6f9;
            color: #333;
        }

        .header {
            background: #172b4d;
            color: white;
            padding: 22px 30px;
        }

        .container {
            max-width: 850px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .back {
            display: inline-block;
            margin-bottom: 20px;
            color: #2457a7;
            text-decoration: none;
        }

        .panel {
            background: white;
            padding: 25px;
            margin-bottom: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.07);
        }

        h2 {
            color: #172b4d;
            margin-top: 0;
        }

        label {
            display: block;
            margin: 15px 0 7px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        input:disabled {
            background: #eee;
            color: #555;
        }

        button {
            margin-top: 20px;
            padding: 12px 22px;
            background: #2457a7;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background: #172b4d;
        }

        .message {
            background: #d4edda;
            color: #155724;
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 5px;
        }

        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 5px;
        }

        .note {
            color: #666;
            font-size: 13px;
            margin-top: 7px;
        }

    </style>

</head>

<body>

<div class="header">
    <h1>Administrator Panel</h1>
    <p>My Profile</p>
</div>

<div class="container">

    <a href="dashboard.php" class="back">
        &larr; Back to Dashboard
    </a>

    <?php if ($message !== ''): ?>
        <div class="message">
            <?php echo h($message); ?>
        </div>
    <?php endif; ?>

    <?php if ($error !== ''): ?>
        <div class="error">
            <?php echo h($error); ?>
        </div>
    <?php endif; ?>

    <!-- Update Profile -->

    <div class="panel">

        <h2>Personal Information</h2>

        <form method="POST">

            <input type="hidden" name="csrf_token"
                   value="<?php echo h($_SESSION['csrf_token']); ?>">

            <input type="hidden" name="action"
                   value="update_profile">

            <label>User ID</label>

            <input type="text"
                   value="<?php echo h($admin['user_id']); ?>"
                   disabled>

            <label>Full Name</label>

            <input type="text"
                   name="full_name"
                   value="<?php echo h($admin['full_name']); ?>"
                   maxlength="150"
                   required>

            <label>Email Address</label>

            <input type="email"
                   value="<?php echo h($admin['email']); ?>"
                   disabled>

            <p class="note">Email address cannot be changed on this page.</p>

            <label>Employee ID</label>

            <input type="text"
                   value="<?php echo h($admin['employee_id']); ?>"
                   disabled>

            <label>Phone Number</label>

            <input type="text"
                   name="phone"
                   value="<?php echo h($admin['phone']); ?>"
                   maxlength="20">

            <label>Department</label>

            <input type="text"
                   name="department"
                   value="<?php echo h($admin['department']); ?>"
                   maxlength="150">

            <label>Job Title</label>

            <input type="text"
                   name="job_title"
                   value="<?php echo h($admin['job_title']); ?>"
                   maxlength="150">

            <label>Current Password</label>

            <input type="password"
                   name="current_password"
                   autocomplete="current-password"
                   required>

            <button type="submit">
                Update Profile
            </button>

        </form>

    </div>

    <!-- Change Password -->

    <div class="panel">

        <h2>Change Password</h2>

        <form method="POST">

            <input type="hidden" name="csrf_token"
                   value="<?php echo h($_SESSION['csrf_token']); ?>">

            <input type="hidden" name="action"
                   value="change_password">

            <label>Current Password</label>

            <input type="password"
                   name="current_password"
                   autocomplete="current-password"
                   required>

            <label>New Password</label>

            <input type="password"
                   name="new_password"
                   minlength="8"
                   autocomplete="new-password"
                   required>

            <label>Confirm New Password</label>

            <input type="password"
                   name="confirm_password"
                   minlength="8"
                   autocomplete="new-password"
                   required>

            <button type="submit">
                Change Password
            </button>

        </form>

    </div>

</div>

</body>
</html>
