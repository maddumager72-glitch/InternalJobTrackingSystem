
<?php
require_once '../config/auth.php';
require_once '../config/database.php';

// Check administrator access
if (
    !isset($_SESSION['user_id']) ||
    $_SESSION['role'] !== 'admin'
) {
    header('Location: ../login.php');
    exit;
}

// Page information
$pageTitle = 'Admin Dashboard';
$pageSubtitle = 'Welcome to the Internal Job Application Tracking System';

// Get dashboard statistics
$totalUsers = $pdo->query(
    "SELECT COUNT(*) FROM users"
)->fetchColumn();

$activeUsers = $pdo->query(
    "SELECT COUNT(*) FROM users WHERE account_status = 'active'"
)->fetchColumn();

$pendingUsers = $pdo->query(
    "SELECT COUNT(*) FROM users WHERE account_status = 'pending'"
)->fetchColumn();

$totalApplicants = $pdo->query(
    "SELECT COUNT(*) FROM users WHERE role = 'applicant'"
)->fetchColumn();

// Get recent registered users
$stmt = $pdo->query(
    "SELECT full_name, email, role, account_status, created_at
     FROM users
     ORDER BY created_at DESC
     LIMIT 6"
);

$recentUsers = $stmt->fetchAll();

// Common layout
require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<!-- Dashboard Welcome Section -->
<div class="dashboard-welcome">
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?>!</h2>
    <p>Here is an overview of your recruitment management system.</p>
</div>

<!-- Statistics Cards -->
<div class="stats-grid">

    <div class="stat-card">
        <div class="stat-info">
            <p>Total Users</p>
            <h2><?php echo $totalUsers; ?></h2>
        </div>
        <div class=""> </div>
    </div>

    <div class="stat-card">
        <div class="stat-info">
            <p>Active Users</p>
            <h2><?php echo $activeUsers; ?></h2>
        </div>
        <div class=""> </div>
    </div>

    <div class="stat-card">
        <div class="stat-info">
            <p>Pending Approvals</p>
            <h2><?php echo $pendingUsers; ?></h2>
        </div>
        <div class=""> </div>
    </div>

    <div class="stat-card">
        <div class="stat-info">
            <p>Total Applicants</p>
            <h2><?php echo $totalApplicants; ?></h2>
        </div>
        <div class=""> </div>
    </div>

</div>

<!-- Recent Users -->
<div class="dashboard-section">

    <div class="section-header">
        <div>
            <h2>Recently Registered Users</h2>
            <p>Latest user registrations in the system</p>
        </div>

       
    </div>

    <div class="table-responsive">
        <table class="data-table">

            <thead>
                <tr>
                    <th>Full Name</th>
                    <th>Email Address</th>
                    <th>Role</th>
                    <th>Account Status</th>
                    <th>Registered Date</th>
                </tr>
            </thead>

            <tbody>

                <?php if (count($recentUsers) > 0): ?>

                    <?php foreach ($recentUsers as $user): ?>

                        <tr>
                            <td>
                                <?php echo htmlspecialchars($user['full_name']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($user['email']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars(ucfirst($user['role'])); ?>
                            </td>

                            <td>
                                <span class="status-badge">
                                    <?php echo htmlspecialchars(ucfirst($user['account_status'])); ?>
                                </span>
                            </td>

                            <td>
                                <?php echo date('d M Y', strtotime($user['created_at'])); ?>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="5">No registered users found.</td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>
    </div>

</div>

<?php
require_once '../includes/footer.php';
?>
