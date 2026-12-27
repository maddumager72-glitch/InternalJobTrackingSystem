
<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'recruitment') {
    header("Location: ../login.php");
    exit();
}

require_once "../config/database.php";

$pageTitle = "Applicants";
$pageSubtitle = "View registered applicant information";

$search = trim($_GET['search'] ?? '');

$sql = "
    SELECT
        u.user_id,
        u.full_name,
        u.employee_id,
        u.email,
        u.phone,
        u.department,
        u.job_title,
        u.account_status,
        u.created_at,
        COUNT(a.application_id) AS application_count
    FROM users u
    LEFT JOIN applications a ON u.user_id = a.applicant_id
    WHERE u.role = 'applicant'
";

$params = [];

if ($search !== '') {
    $sql .= "
        AND (
            u.full_name LIKE ?
            OR u.email LIKE ?
            OR u.employee_id LIKE ?
            OR u.department LIKE ?
        )
    ";

    $term = "%$search%";
    $params = [$term, $term, $term, $term];
}

$sql .= "
    GROUP BY u.user_id
    ORDER BY u.created_at DESC
";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$applicants = $stmt->fetchAll();

include "../includes/header.php";
include "../includes/sidebar.php";
?>

<div class="content-card">

    <h3>Registered Applicants</h3>

    <form method="GET" class="search-form">
        <div class="form-group">
            <label>Search Applicants</label>
            <input type="text" name="search"
                   placeholder="Name, email, employee ID or department"
                   value="<?php echo htmlspecialchars($search); ?>">
        </div>

        <button type="submit" class="btn btn-primary">Search</button>
        <a href="applicants.php" class="btn btn-secondary">Reset</a>
    </form>

    <p>Total applicants found: <strong><?php echo count($applicants); ?></strong></p>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Applicant ID</th>
                    <th>Full Name</th>
                    <th>Employee ID</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Department</th>
                    <th>Job Title</th>
                    <th>Applications</th>
                    <th>Account Status</th>
                </tr>
            </thead>

            <tbody>
                <?php if ($applicants): ?>
                    <?php foreach ($applicants as $applicant): ?>
                        <tr>
                            <td><?php echo $applicant['user_id']; ?></td>
                            <td><?php echo htmlspecialchars($applicant['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($applicant['employee_id'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($applicant['email']); ?></td>
                            <td><?php echo htmlspecialchars($applicant['phone'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($applicant['department'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($applicant['job_title'] ?? '-'); ?></td>
                            <td><?php echo (int)$applicant['application_count']; ?></td>
                            <td><?php echo htmlspecialchars(ucfirst($applicant['account_status'])); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="9">No applicants found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
