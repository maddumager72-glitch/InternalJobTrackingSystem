
<?php
session_start();

require_once __DIR__ . '/../config/database.php';

// Check administrator access
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

if (($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: ../index.php');
    exit;
}

// Escape output safely
function um_escape($value)
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

// Search and filter values
$search = trim($_GET['search'] ?? '');
$roleFilter = $_GET['role'] ?? '';
$statusFilter = $_GET['status'] ?? '';

$allowedRoles = [
    'admin',
    'applicant',
    'recruitment',
    'interviewer',
    'management'
];

$allowedStatuses = [
    'active',
    'inactive',
    'pending',
    'rejected'
];

// Build the query
$sql = "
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
    WHERE 1 = 1
";

$params = [];

if ($search !== '') {
    $sql .= "
        AND (
            full_name LIKE :search_name
            OR employee_id LIKE :search_employee
            OR email LIKE :search_email
        )
    ";

    $searchValue = '%' . $search . '%';

    $params['search_name'] = $searchValue;
    $params['search_employee'] = $searchValue;
    $params['search_email'] = $searchValue;
}

if (in_array($roleFilter, $allowedRoles, true)) {
    $sql .= " AND role = :role";
    $params['role'] = $roleFilter;
} else {
    $roleFilter = '';
}

if (in_array($statusFilter, $allowedStatuses, true)) {
    $sql .= " AND account_status = :status";
    $params['status'] = $statusFilter;
} else {
    $statusFilter = '';
}

$sql .= " ORDER BY created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

$totalUsers = count($users);

$pageTitle = 'User Management';
$pageSubtitle = 'View, search and manage system users';

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<style>
.user-management {
    width: 100%;
}

.um-summary {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 20px;
    flex-wrap: wrap;
}

.um-total {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 16px 22px;
    min-width: 190px;
}

.um-total small {
    display: block;
    color: #64748b;
    margin-bottom: 6px;
}

.um-total strong {
    font-size: 25px;
    color: #263b63;
}

.um-filter-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 20px;
    margin-bottom: 20px;
}

.um-filter-form {
    display: grid;
    grid-template-columns: 2fr 1fr 1fr auto auto;
    gap: 12px;
    align-items: end;
}

.um-field label {
    display: block;
    font-size: 13px;
    font-weight: 600;
    color: #334155;
    margin-bottom: 7px;
}

.um-field input,
.um-field select {
    width: 100%;
    height: 40px;
    padding: 8px 11px;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    background: #fff;
    font-size: 13px;
}

.um-btn {
    height: 40px;
    padding: 0 17px;
    border: none;
    border-radius: 6px;
    background: #263b63;
    color: white;
    text-decoration: none;
    display: inline-flex;
    justify-content: center;
    align-items: center;
    cursor: pointer;
    font-size: 13px;
    font-weight: 600;
}

.um-btn:hover {
    background: #1b2d4d;
}

.um-reset {
    background: #e8edf5;
    color: #263b63;
}

.um-reset:hover {
    background: #dce4ef;
}

.um-table-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    overflow: hidden;
}

.um-table-heading {
    padding: 18px 20px;
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
}

.um-table-heading h3 {
    margin: 0;
    color: #263b63;
    font-size: 16px;
}

.um-table-heading span {
    font-size: 13px;
    color: #64748b;
}

.um-table-scroll {
    width: 100%;
    overflow-x: auto;
}

.um-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 900px;
}

.um-table th {
    background: #f5f7fb;
    color: #475569;
    font-size: 12px;
    font-weight: 700;
    text-align: left;
    padding: 14px 16px;
    white-space: nowrap;
}

.um-table td {
    padding: 14px 16px;
    border-top: 1px solid #edf0f5;
    font-size: 13px;
    color: #334155;
    vertical-align: middle;
}

.um-table tbody tr:hover {
    background: #fafbfd;
}

.um-user-name {
    font-weight: 600;
    color: #263b63;
}

.um-user-email {
    color: #64748b;
    font-size: 12px;
    margin-top: 4px;
}

.um-role {
    text-transform: capitalize;
}

.um-status {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
    text-transform: capitalize;
}

.um-active {
    background: #dcfce7;
    color: #166534;
}

.um-inactive {
    background: #e2e8f0;
    color: #475569;
}

.um-pending {
    background: #fef3c7;
    color: #92400e;
}

.um-rejected {
    background: #fee2e2;
    color: #991b1b;
}

.um-view-link {
    color: #2563eb;
    text-decoration: none;
    font-weight: 600;
    white-space: nowrap;
}

.um-view-link:hover {
    text-decoration: underline;
}

.um-empty {
    padding: 45px 20px;
    text-align: center;
    color: #64748b;
}

.um-empty strong {
    display: block;
    color: #334155;
    margin-bottom: 7px;
    font-size: 15px;
}

@media (max-width: 900px) {
    .um-filter-form {
        grid-template-columns: 1fr 1fr;
    }
}

@media (max-width: 550px) {
    .um-filter-form {
        grid-template-columns: 1fr;
    }

    .um-btn {
        width: 100%;
    }
}
</style>

<div class="user-management">

    <!-- Summary -->
    <div class="um-summary">

        <div class="um-total">
            <small>Users Found</small>
            <strong><?= $totalUsers ?></strong>
        </div>

    </div>

    <!-- Search and Filters -->
    <div class="um-filter-card">

        <form method="GET" class="um-filter-form">

            <div class="um-field">
                <label for="search">Search Users</label>
                <input
                    type="text"
                    id="search"
                    name="search"
                    placeholder="Name, Employee ID or Email"
                    value="<?= um_escape($search) ?>"
                >
            </div>

            <div class="um-field">
                <label for="role">User Role</label>
                <select name="role" id="role">
                    <option value="">All Roles</option>

                    <?php foreach ($allowedRoles as $role): ?>
                        <option
                            value="<?= um_escape($role) ?>"
                            <?= $roleFilter === $role ? 'selected' : '' ?>
                        >
                            <?= um_escape(ucfirst($role)) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <div class="um-field">
                <label for="status">Account Status</label>
                <select name="status" id="status">
                    <option value="">All Statuses</option>

                    <?php foreach ($allowedStatuses as $status): ?>
                        <option
                            value="<?= um_escape($status) ?>"
                            <?= $statusFilter === $status ? 'selected' : '' ?>
                        >
                            <?= um_escape(ucfirst($status)) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <button type="submit" class="um-btn">
                Search
            </button>

            <a href="manage_users.php" class="um-btn um-reset">
                Reset
            </a>

        </form>

    </div>

    <!-- Users Table -->
    <div class="um-table-card">

        <div class="um-table-heading">
            <h3>Registered Users</h3>
            <span><?= $totalUsers ?> user(s)</span>
        </div>

        <div class="um-table-scroll">

            <table class="um-table">

                <thead>
                    <tr>
                        <th>User ID</th>
                        <th>User Details</th>
                        <th>Employee ID</th>
                        <th>Department</th>
                        <th>Role</th>
                        <th>Account Status</th>
                        <th>Registered Date</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (!empty($users)): ?>

                        <?php foreach ($users as $user): ?>

                            <tr>

                                <td>
                                    #<?= (int)$user['user_id'] ?>
                                </td>

                                <td>
                                    <div class="um-user-name">
                                        <?= um_escape($user['full_name']) ?>
                                    </div>

                                    <div class="um-user-email">
                                        <?= um_escape($user['email']) ?>
                                    </div>
                                </td>

                                <td>
                                    <?= um_escape($user['employee_id'] ?: 'N/A') ?>
                                </td>

                                <td>
                                    <?= um_escape($user['department'] ?: 'N/A') ?>
                                </td>

                                <td class="um-role">
                                    <?= um_escape($user['role']) ?>
                                </td>

                                <td>
                                    <span class="um-status um-<?= um_escape($user['account_status']) ?>">
                                        <?= um_escape($user['account_status']) ?>
                                    </span>
                                </td>

                                <td>
                                    <?= $user['created_at']
                                        ? date('d M Y', strtotime($user['created_at']))
                                        : 'N/A' ?>
                                </td>

                                <td>
                                    <a
                                        class="um-view-link"
                                        href="view_user.php?id=<?= (int)$user['user_id'] ?>"
                                    >
                                        View Details
                                    </a>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="8">
                                <div class="um-empty">
                                    <strong>No users found</strong>
                                    Try changing your search or filter criteria.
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
