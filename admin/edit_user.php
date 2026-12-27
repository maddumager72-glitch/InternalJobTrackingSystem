
<?php
session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

// Check administrator access
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

if (($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: ../index.php');
    exit;
}

function edit_escape($value)
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

$allowedRoles = [
    'admin',
    'applicant',
    'recruitment',
    'interviewer',
    'management'
];

$error = '';
$success = '';

$userId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = filter_input(INPUT_POST, 'user_id', FILTER_VALIDATE_INT);
}

if (!$userId || $userId <= 0) {
    header('Location: manage_users.php');
    exit;
}

// Retrieve existing user
$stmt = $pdo->prepare("
    SELECT user_id, full_name, employee_id, email, phone,
           department, job_title, role, account_status
    FROM users
    WHERE user_id = ?
");

$stmt->execute([$userId]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    header('Location: manage_users.php');
    exit;
}

// Update user details
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    $fullName = trim($_POST['full_name'] ?? '');
    $employeeId = trim($_POST['employee_id'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $department = trim($_POST['department'] ?? '');
    $jobTitle = trim($_POST['job_title'] ?? '');
    $role = $_POST['role'] ?? '';

    if ($fullName === '' || $email === '' || $role === '') {
        $error = 'Please fill in all required fields.';

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';

    } elseif (!in_array($role, $allowedRoles, true)) {
        $error = 'Invalid user role selected.';

    } else {

        // Prevent duplicate email addresses
        $checkEmail = $pdo->prepare("
            SELECT user_id
            FROM users
            WHERE email = ?
            AND user_id != ?
        ");

        $checkEmail->execute([$email, $userId]);

        if ($checkEmail->fetch()) {
            $error = 'This email address is already registered.';
        }

        // Prevent duplicate employee IDs
        if (!$error && $employeeId !== '') {

            $checkEmployee = $pdo->prepare("
                SELECT user_id
                FROM users
                WHERE employee_id = ?
                AND user_id != ?
            ");

            $checkEmployee->execute([$employeeId, $userId]);

            if ($checkEmployee->fetch()) {
                $error = 'This employee ID is already registered.';
            }
        }

        if (!$error) {

            try {

                $update = $pdo->prepare("
                    UPDATE users
                    SET
                        full_name = ?,
                        employee_id = ?,
                        email = ?,
                        phone = ?,
                        department = ?,
                        job_title = ?,
                        role = ?
                    WHERE user_id = ?
                ");

                $update->execute([
                    $fullName,
                    $employeeId !== '' ? $employeeId : null,
                    $email,
                    $phone !== '' ? $phone : null,
                    $department !== '' ? $department : null,
                    $jobTitle !== '' ? $jobTitle : null,
                    $role,
                    $userId
                ]);

                header('Location: view_user.php?id=' . $userId . '&updated=1');
                exit;

            } catch (PDOException $e) {
                error_log($e->getMessage());
                $error = 'Unable to update user details. Please try again.';
            }
        }
    }

    // Preserve entered values if validation fails
    $user['full_name'] = $fullName;
    $user['employee_id'] = $employeeId;
    $user['email'] = $email;
    $user['phone'] = $phone;
    $user['department'] = $department;
    $user['job_title'] = $jobTitle;
    $user['role'] = $role;
}

$pageTitle = 'Edit User';
$pageSubtitle = 'Update registered user information';

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<style>
.edit-user-page {
    max-width: 950px;
}

.edit-user-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    overflow: hidden;
}

.edit-user-heading {
    padding: 20px 24px;
    border-bottom: 1px solid #e2e8f0;
}

.edit-user-heading h3 {
    color: #263b63;
    font-size: 17px;
    margin: 0 0 5px;
}

.edit-user-heading p {
    color: #64748b;
    font-size: 13px;
    margin: 0;
}

.edit-user-form {
    padding: 24px;
}

.edit-form-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
}

.edit-field label {
    display: block;
    color: #334155;
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 8px;
}

.edit-field input,
.edit-field select {
    width: 100%;
    height: 42px;
    padding: 9px 12px;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    font-size: 13px;
    background: #fff;
}

.edit-field input:focus,
.edit-field select:focus {
    outline: none;
    border-color: #263b63;
    box-shadow: 0 0 0 2px rgba(38, 59, 99, 0.1);
}

.edit-required {
    color: #dc2626;
}

.edit-error {
    background: #fee2e2;
    color: #991b1b;
    padding: 12px 15px;
    border-radius: 6px;
    margin-bottom: 20px;
    font-size: 13px;
}

.edit-form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 12px;
    margin-top: 25px;
    padding-top: 20px;
    border-top: 1px solid #e2e8f0;
}

.edit-btn {
    border: none;
    padding: 11px 20px;
    border-radius: 6px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
}

.edit-save {
    background: #263b63;
    color: white;
}

.edit-save:hover {
    background: #1b2d4d;
}

.edit-cancel {
    background: #e8edf5;
    color: #263b63;
}

@media (max-width: 650px) {
    .edit-form-grid {
        grid-template-columns: 1fr;
    }

    .edit-form-actions {
        flex-direction: column;
    }

    .edit-btn {
        text-align: center;
    }
}
</style>

<div class="edit-user-page">

    <div class="edit-user-card">

        <div class="edit-user-heading">
            <h3>Edit User Information</h3>
            <p>Update the personal, employment and system role details.</p>
        </div>

        <form method="POST" class="edit-user-form">

            <input type="hidden" name="user_id"
                   value="<?= (int)$user['user_id'] ?>">

            <input type="hidden" name="csrf_token"
                   value="<?= edit_escape(csrf_token()) ?>">

            <?php if ($error): ?>
                <div class="edit-error">
                    <?= edit_escape($error) ?>
                </div>
            <?php endif; ?>

            <div class="edit-form-grid">

                <div class="edit-field">
                    <label>Full Name <span class="edit-required">*</span></label>
                    <input type="text" name="full_name"
                           value="<?= edit_escape($user['full_name']) ?>"
                           maxlength="150" required>
                </div>
        
                <div class="edit-field">
                    <label>Email Address <span class="edit-required">*</span></label>
                    <input type="email" name="email"
                           value="<?= edit_escape($user['email']) ?>"
                           maxlength="150" required>
                </div>

                <div class="edit-field">
                    <label>Employee ID</label>
                    <input type="text" name="employee_id"
                           value="<?= edit_escape($user['employee_id']) ?>"
                           maxlength="50">
                </div>

                <div class="edit-field">
                    <label>Phone Number</label>
                    <input type="text" name="phone"
                           value="<?= edit_escape($user['phone']) ?>"
                           maxlength="20">
                </div>

                <div class="edit-field">
                    <label>Department</label>
                    <input type="text" name="department"
                           value="<?= edit_escape($user['department']) ?>"
                           maxlength="150">
                </div>

                <div class="edit-field">
                    <label>Job Title</label>
                    <input type="text" name="job_title"
                           value="<?= edit_escape($user['job_title']) ?>"
                           maxlength="150">
                </div>

                <div class="edit-field">
                    <label>System Role <span class="edit-required">*</span></label>

                    <select name="role" required>
                        <?php foreach ($allowedRoles as $role): ?>
                            <option value="<?= edit_escape($role) ?>"
                                <?= $user['role'] === $role ? 'selected' : '' ?>>
                                <?= edit_escape(ucfirst($role)) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

            </div>

            <div class="edit-form-actions">

                <a href="view_user.php?id=<?= (int)$userId ?>"
                   class="edit-btn edit-cancel">
                    Cancel
                </a>

                <button type="submit" class="edit-btn edit-save">
                    Save Changes
                </button>

            </div>

        </form>

    </div>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
