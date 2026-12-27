
<?php
session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

// Administrator access control
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: ../login.php');
    exit;
}

$error = '';
$success = '';

$allowedRoles = [
    'admin',
    'applicant',
    'recruitment',
    'interviewer',
    'management'
];

// Escape output
function ar_escape($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

// Handle approval and rejection
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    $userId = filter_input(INPUT_POST, 'user_id', FILTER_VALIDATE_INT);
    $action = $_POST['action'] ?? '';

    if (!$userId || !in_array($action, ['approve', 'reject'], true)) {
        $error = 'Invalid request. Please try again.';
    } else {

        try {
            $pdo->beginTransaction();

            // Lock the request while processing it
            $stmt = $pdo->prepare("
                SELECT user_id, full_name, role, requested_role, account_status
                FROM users
                WHERE user_id = ?
                FOR UPDATE
            ");

            $stmt->execute([$userId]);
            $requestedUser = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$requestedUser) {
                throw new Exception('User request not found.');
            }

            $isRegistration = ($requestedUser['account_status'] === 'pending');
            $hasRoleRequest = !empty($requestedUser['requested_role']);

            if (!$isRegistration && !$hasRoleRequest) {
                throw new Exception('This request has already been processed.');
            }

            if ($action === 'approve') {

                $newRole = $hasRoleRequest
                    ? $requestedUser['requested_role']
                    : $requestedUser['role'];

                if (!in_array($newRole, $allowedRoles, true)) {
                    throw new Exception('Invalid requested role.');
                }

                $update = $pdo->prepare("
                    UPDATE users
                    SET role = ?,
                        account_status = 'active',
                        requested_role = NULL
                    WHERE user_id = ?
                ");

                $update->execute([$newRole, $userId]);

                $success = 'The request has been approved successfully.';

            } else {

                if ($isRegistration) {

                    // Reject a new registration
                    $update = $pdo->prepare("
                        UPDATE users
                        SET account_status = 'rejected',
                            requested_role = NULL
                        WHERE user_id = ?
                    ");

                    $update->execute([$userId]);

                } else {

                    // Reject a role-change request without changing the current role
                    $update = $pdo->prepare("
                        UPDATE users
                        SET requested_role = NULL
                        WHERE user_id = ?
                    ");

                    $update->execute([$userId]);
                }

                $success = 'The request has been rejected successfully.';
            }

            $pdo->commit();

        } catch (Exception $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            error_log($e->getMessage());
            $error = $e->getMessage();

        } catch (PDOException $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            error_log($e->getMessage());
            $error = 'A database error occurred. Please try again.';
        }
    }
}

// Retrieve all pending registration and role-change requests
$stmt = $pdo->query("
    SELECT
        user_id,
        full_name,
        employee_id,
        email,
        department,
        job_title,
        role,
        requested_role,
        account_status,
        created_at
    FROM users
    WHERE account_status = 'pending'
       OR requested_role IS NOT NULL
    ORDER BY created_at DESC
");

$requests = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Summary counts
$stmt = $pdo->query("
    SELECT COUNT(*)
    FROM users
    WHERE account_status = 'pending'
");

$pendingRegistrations = (int)$stmt->fetchColumn();

$stmt = $pdo->query("
    SELECT COUNT(*)
    FROM users
    WHERE requested_role IS NOT NULL
");

$roleChangeRequests = (int)$stmt->fetchColumn();

$totalRequests = count($requests);

$pageTitle = 'Account Approvals';
$pageSubtitle = 'Review and manage registration and role-change requests';

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<style>
.ar-container {
    width: 100%;
}

.ar-summary {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 18px;
    margin-bottom: 22px;
}

.ar-summary-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 20px;
}

.ar-summary-card small {
    display: block;
    color: #64748b;
    margin-bottom: 8px;
    font-size: 13px;
}

.ar-summary-card strong {
    font-size: 26px;
    color: #263b63;
}

.ar-table-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    overflow: hidden;
}

.ar-heading {
    padding: 18px 20px;
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
}

.ar-heading h3 {
    margin: 0;
    color: #263b63;
    font-size: 16px;
}

.ar-heading span {
    color: #64748b;
    font-size: 13px;
}

.ar-table-scroll {
    width: 100%;
    overflow-x: auto;
}

.ar-table {
    width: 100%;
    min-width: 1050px;
    border-collapse: collapse;
}

.ar-table th {
    background: #f5f7fb;
    color: #475569;
    font-size: 12px;
    text-align: left;
    padding: 14px;
    white-space: nowrap;
}

.ar-table td {
    padding: 14px;
    border-top: 1px solid #edf0f5;
    font-size: 13px;
    color: #334155;
    vertical-align: middle;
}

.ar-table tbody tr:hover {
    background: #fafbfd;
}

.ar-name {
    font-weight: 600;
    color: #263b63;
}

.ar-email {
    color: #64748b;
    font-size: 12px;
    margin-top: 4px;
}

.ar-type {
    display: inline-block;
    padding: 5px 9px;
    border-radius: 5px;
    font-size: 11px;
    font-weight: 600;
}

.ar-registration {
    background: #e0e7ff;
    color: #3730a3;
}

.ar-role-change {
    background: #dbeafe;
    color: #1e40af;
}

.ar-pending {
    background: #fef3c7;
    color: #92400e;
}

.ar-actions {
    display: flex;
    gap: 7px;
    align-items: center;
}

.ar-action-btn {
    border: none;
    border-radius: 5px;
    padding: 8px 11px;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
}

.ar-approve {
    background: #15803d;
    color: #ffffff;
}

.ar-reject {
    background: #dc2626;
    color: #ffffff;
}

.ar-approve:hover,
.ar-reject:hover {
    opacity: 0.85;
}

.ar-message {
    padding: 13px 16px;
    border-radius: 7px;
    margin-bottom: 18px;
}

.ar-error {
    background: #fee2e2;
    color: #991b1b;
}

.ar-success {
    background: #dcfce7;
    color: #166534;
}

.ar-empty {
    text-align: center;
    padding: 45px 20px;
    color: #64748b;
}

.ar-empty strong {
    display: block;
    color: #263b63;
    font-size: 16px;
    margin-bottom: 7px;
}

@media (max-width: 800px) {
    .ar-summary {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="ar-container">

    <!-- Summary cards -->
    <div class="ar-summary">

        <div class="ar-summary-card">
            <small>Total Pending Requests</small>
            <strong><?= $totalRequests ?></strong>
        </div>

        <div class="ar-summary-card">
            <small>New Registration Requests</small>
            <strong><?= $pendingRegistrations ?></strong>
        </div>

        <div class="ar-summary-card">
            <small>Role Change Requests</small>
            <strong><?= $roleChangeRequests ?></strong>
        </div>

    </div>

    <!-- Messages -->
    <?php if ($error): ?>
        <div class="ar-message ar-error">
            <?= ar_escape($error) ?>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="ar-message ar-success">
            <?= ar_escape($success) ?>
        </div>
    <?php endif; ?>

    <!-- Requests table -->
    <div class="ar-table-card">

        <div class="ar-heading">
            <h3>Pending Approval Requests</h3>
            <span><?= $totalRequests ?> request(s)</span>
        </div>

        <div class="ar-table-scroll">

            <table class="ar-table">

                <thead>
                    <tr>
                        <th>User ID</th>
                        <th>Applicant Details</th>
                        <th>Employee ID</th>
                        <th>Department</th>
                        <th>Request Type</th>
                        <th>Current Role</th>
                        <th>Requested Role</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (!empty($requests)): ?>

                        <?php foreach ($requests as $user): ?>

                            <?php
                            $isRegistration = (
                                $user['account_status'] === 'pending'
                            );
                            ?>

                            <tr>

                                <td>
                                    #<?= (int)$user['user_id'] ?>
                                </td>

                                <td>
                                    <div class="ar-name">
                                        <?= ar_escape($user['full_name']) ?>
                                    </div>

                                    <div class="ar-email">
                                        <?= ar_escape($user['email']) ?>
                                    </div>
                                </td>

                                <td>
                                    <?= ar_escape($user['employee_id'] ?: 'N/A') ?>
                                </td>

                                <td>
                                    <?= ar_escape($user['department'] ?: 'N/A') ?>
                                </td>

                                <td>
                                    <?php if ($isRegistration): ?>
                                        <span class="ar-type ar-registration">
                                            New Registration
                                        </span>
                                    <?php else: ?>
                                        <span class="ar-type ar-role-change">
                                            Role Change
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <?= ar_escape(ucfirst($user['role'])) ?>
                                </td>

                                <td>
                                    <?= ar_escape(
                                        $user['requested_role']
                                            ? ucfirst($user['requested_role'])
                                            : 'Same as current role'
                                    ) ?>
                                </td>

                                <td>

                                    <div class="ar-actions">

                                        <form method="POST"
                                              onsubmit="return confirm('Are you sure you want to approve this request?');">

                                            <input type="hidden"
                                                   name="csrf_token"
                                                   value="<?= ar_escape(csrf_token()) ?>">

                                            <input type="hidden"
                                                   name="user_id"
                                                   value="<?= (int)$user['user_id'] ?>">

                                            <input type="hidden"
                                                   name="action"
                                                   value="approve">

                                            <button type="submit"
                                                    class="ar-action-btn ar-approve">
                                                Approve
                                            </button>

                                        </form>

                                        <form method="POST"
                                              onsubmit="return confirm('Are you sure you want to reject this request?');">

                                            <input type="hidden"
                                                   name="csrf_token"
                                                   value="<?= ar_escape(csrf_token()) ?>">

                                            <input type="hidden"
                                                   name="user_id"
                                                   value="<?= (int)$user['user_id'] ?>">

                                            <input type="hidden"
                                                   name="action"
                                                   value="reject">

                                            <button type="submit"
                                                    class="ar-action-btn ar-reject">
                                                Reject
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="8">
                                <div class="ar-empty">
                                    <strong>No Pending Requests</strong>
                                    There are currently no registration
                                    or role-change requests awaiting approval.
                                </div>
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
