
<?php
session_start();

// Allow only logged-in applicants
if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['role']) ||
    $_SESSION['role'] !== 'applicant'
) {
    header("Location: ../login.php");
    exit();
}

require_once '../config/database.php';

$userId = $_SESSION['user_id'];

$successMessage = '';
$errorMessage = '';

// Create CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Validate CSRF token
    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        $_SESSION['profile_error'] = "Invalid request. Please try again.";
    } else {

        $action = $_POST['action'] ?? '';

        // Update personal information
        if ($action === 'update_profile') {

            $fullName = trim($_POST['full_name'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $department = trim($_POST['department'] ?? '');
            $jobTitle = trim($_POST['job_title'] ?? '');

            if ($fullName === '') {
                $_SESSION['profile_error'] = "Full name is required.";
            } else {
                try {
                    $stmt = $pdo->prepare("
                        UPDATE users
                        SET full_name = ?,
                            phone = ?,
                            department = ?,
                            job_title = ?
                        WHERE user_id = ? AND role = 'applicant'
                    ");

                    $stmt->execute([
                        $fullName,
                        $phone !== '' ? $phone : null,
                        $department !== '' ? $department : null,
                        $jobTitle !== '' ? $jobTitle : null,
                        $userId
                    ]);

                    $_SESSION['full_name'] = $fullName;
                    $_SESSION['profile_success'] =
                        "Your profile information has been updated.";

                } catch (PDOException $e) {
                    $_SESSION['profile_error'] =
                        "Unable to update your profile. Please try again.";
                }
            }
        }

        // Change password
        elseif ($action === 'change_password') {

            $currentPassword = $_POST['current_password'] ?? '';
            $newPassword = $_POST['new_password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';

            if (
                $currentPassword === '' ||
                $newPassword === '' ||
                $confirmPassword === ''
            ) {
                $_SESSION['profile_error'] =
                    "Please complete all password fields.";
            } elseif (strlen($newPassword) < 8) {
                $_SESSION['profile_error'] =
                    "Your new password must contain at least 8 characters.";
            } elseif ($newPassword !== $confirmPassword) {
                $_SESSION['profile_error'] =
                    "The new password and confirmation do not match.";
            } else {
                $stmt = $pdo->prepare("
                    SELECT password
                    FROM users
                    WHERE user_id = ? AND role = 'applicant'
                ");
                $stmt->execute([$userId]);
                $userPassword = $stmt->fetchColumn();

                if (!$userPassword || !password_verify($currentPassword, $userPassword)) {
                    $_SESSION['profile_error'] =
                        "Your current password is incorrect.";
                } else {
                    $hashedPassword = password_hash(
                        $newPassword,
                        PASSWORD_DEFAULT
                    );

                    $stmt = $pdo->prepare("
                        UPDATE users
                        SET password = ?
                        WHERE user_id = ? AND role = 'applicant'
                    ");

                    $stmt->execute([$hashedPassword, $userId]);

                    $_SESSION['profile_success'] =
                        "Your password has been changed successfully.";
                }
            }
        }
    }

    // Redirect to prevent form resubmission
    header("Location: profile.php");
    exit();
}

// Display messages after redirect
if (isset($_SESSION['profile_success'])) {
    $successMessage = $_SESSION['profile_success'];
    unset($_SESSION['profile_success']);
}

if (isset($_SESSION['profile_error'])) {
    $errorMessage = $_SESSION['profile_error'];
    unset($_SESSION['profile_error']);
}

// Get applicant details
$stmt = $pdo->prepare("
    SELECT
        user_id,
        full_name,
        employee_id,
        email,
        phone,
        department,
        job_title,
        role,
        account_status,
        created_at
    FROM users
    WHERE user_id = ? AND role = 'applicant'
");

$stmt->execute([$userId]);
$user = $stmt->fetch();

if (!$user) {
    session_destroy();
    header("Location: ../login.php");
    exit();
}

// Escape output
function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<div class="page-header">
    <h2>My Profile</h2>
    <p>View and manage your personal information and account security.</p>
</div>

<?php if ($successMessage): ?>
    <div class="alert alert-success">
        <?php echo e($successMessage); ?>
    </div>
<?php endif; ?>

<?php if ($errorMessage): ?>
    <div class="alert alert-danger">
        <?php echo e($errorMessage); ?>
    </div>
<?php endif; ?>


<!-- Personal Information -->
<div class="content-card">

    <div class="card-header">
        <h3>Personal Information</h3>
    </div>

    <div class="card-body">

        <form method="POST" action="profile.php">

            <input type="hidden" name="csrf_token"
                   value="<?php echo e($_SESSION['csrf_token']); ?>">

            <input type="hidden" name="action"
                   value="update_profile">

            <div class="form-group">
                <label>Full Name</label>
                <input
                    type="text"
                    name="full_name"
                    class="form-control"
                    value="<?php echo e($user['full_name']); ?>"
                    maxlength="150"
                    required
                >
            </div>

            <div class="form-group">
                <label>Employee ID</label>
                <input
                    type="text"
                    class="form-control"
                    value="<?php echo e($user['employee_id']); ?>"
                    readonly
                >
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <input
                    type="email"
                    class="form-control"
                    value="<?php echo e($user['email']); ?>"
                    readonly
                >
            </div>

            <div class="form-group">
                <label>Phone Number</label>
                <input
                    type="text"
                    name="phone"
                    class="form-control"
                    value="<?php echo e($user['phone']); ?>"
                    maxlength="20"
                >
            </div>

            <div class="form-group">
                <label>Department</label>
                <input
                    type="text"
                    name="department"
                    class="form-control"
                    value="<?php echo e($user['department']); ?>"
                    maxlength="150"
                >
            </div>

            <div class="form-group">
                <label>Job Title</label>
                <input
                    type="text"
                    name="job_title"
                    class="form-control"
                    value="<?php echo e($user['job_title']); ?>"
                    maxlength="150"
                >
            </div>

            <div class="form-group">
                <label>Account Role</label>
                <input
                    type="text"
                    class="form-control"
                    value="<?php echo e(ucfirst($user['role'])); ?>"
                    readonly
                >
            </div>

            <div class="form-group">
                <label>Account Status</label>
                <input
                    type="text"
                    class="form-control"
                    value="<?php echo e(ucfirst($user['account_status'])); ?>"
                    readonly
                >
            </div>

            <button type="submit" class="btn btn-primary">
                Update Profile
            </button>

        </form>

    </div>
</div>


<!-- Change Password -->
<div class="content-card">

    <div class="card-header">
        <h3>Change Password</h3>
    </div>

    <div class="card-body">

        <form method="POST" action="profile.php">

            <input type="hidden" name="csrf_token"
                   value="<?php echo e($_SESSION['csrf_token']); ?>">

            <input type="hidden" name="action"
                   value="change_password">

            <div class="form-group">
                <label>Current Password</label>
                <input
                    type="password"
                    name="current_password"
                    class="form-control"
                    autocomplete="current-password"
                    required
                >
            </div>

            <div class="form-group">
                <label>New Password</label>
                <input
                    type="password"
                    name="new_password"
                    class="form-control"
                    minlength="8"
                    autocomplete="new-password"
                    required
                >
                <small>Minimum 8 characters.</small>
            </div>

            <div class="form-group">
                <label>Confirm New Password</label>
                <input
                    type="password"
                    name="confirm_password"
                    class="form-control"
                    minlength="8"
                    autocomplete="new-password"
                    required
                >
            </div>

            <button type="submit" class="btn btn-primary">
                Change Password
            </button>

        </form>

    </div>
</div>


<?php include '../includes/footer.php'; ?>
