
<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'recruitment') {
    header("Location: ../login.php");
    exit();
}

require_once "../config/database.php";

$pageTitle = "Manage Applications";
$pageSubtitle = "Review applications and update recruitment progress";

$success = "";
$error = "";

$statuses = [
    'submitted',
    'under_review',
    'shortlisted',
    'rejected',
    'interview_scheduled',
    'selected',
    'not_selected'
];

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        $error = "Invalid request. Please try again.";
    } else {

        $applicationId = (int)($_POST['application_id'] ?? 0);
        $status = $_POST['status'] ?? '';
        $remarks = trim($_POST['remarks'] ?? '');

        if (!in_array($status, $statuses, true)) {
            $error = "Invalid application status.";
        } else {
            $stmt = $pdo->prepare("
                UPDATE applications
                SET status = ?, remarks = ?
                WHERE application_id = ?
            ");

            $stmt->execute([
                $status,
                $remarks !== '' ? $remarks : null,
                $applicationId
            ]);

            $_SESSION['application_message'] =
                "Application updated successfully.";

            header("Location: applications.php");
            exit();
        }
    }
}

if (isset($_SESSION['application_message'])) {
    $success = $_SESSION['application_message'];
    unset($_SESSION['application_message']);
}

$search = trim($_GET['search'] ?? '');
$statusFilter = $_GET['status'] ?? '';

$sql = "
    SELECT
        a.application_id,
        a.application_date,
        a.status,
        a.remarks,
        u.full_name,
        u.email,
        v.job_title,
        v.department
    FROM applications a
    INNER JOIN users u ON a.applicant_id = u.user_id
    INNER JOIN vacancies v ON a.vacancy_id = v.vacancy_id
    WHERE 1=1
";

$params = [];

if ($search !== '') {
    $sql .= "
        AND (
            u.full_name LIKE ?
            OR u.email LIKE ?
            OR v.job_title LIKE ?
            OR v.department LIKE ?
        )
    ";

    $term = "%$search%";
    $params = array_merge($params, [$term, $term, $term, $term]);
}

if (in_array($statusFilter, $statuses, true)) {
    $sql .= " AND a.status = ?";
    $params[] = $statusFilter;
}

$sql .= " ORDER BY a.application_date DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$applications = $stmt->fetchAll();

include "../includes/header.php";
include "../includes/sidebar.php";
?>

<div class="content-card">

    <h3>Application Management</h3>

    <?php if ($success): ?>
        <div class="alert alert-success">
            <?php echo htmlspecialchars($success); ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <form method="GET" class="search-form">

        <div class="form-group">
            <label>Search</label>
            <input type="text" name="search"
                   placeholder="Applicant name, email or vacancy"
                   value="<?php echo htmlspecialchars($search); ?>">
        </div>

        <div class="form-group">
            <label>Filter by Status</label>
            <select name="status">
                <option value="">All Statuses</option>
                <?php foreach ($statuses as $item): ?>
                    <option value="<?php echo $item; ?>"
                        <?php echo $statusFilter === $item ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars(ucwords(str_replace('_', ' ', $item))); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Search</button>
        <a href="applications.php" class="btn btn-secondary">Reset</a>

    </form>

    <div class="table-responsive">
        <table class="data-table">

            <thead>
                <tr>
                    <th>Application ID</th>
                    <th>Applicant</th>
                    <th>Vacancy</th>
                    <th>Department</th>
                    <th>Applied Date</th>
                    <th>Update Status and Remarks</th>
                </tr>
            </thead>

            <tbody>

                <?php if ($applications): ?>

                    <?php foreach ($applications as $application): ?>

                        <tr>
                            <td><?php echo $application['application_id']; ?></td>

                            <td>
                                <strong><?php echo htmlspecialchars($application['full_name']); ?></strong>
                                <br>
                                <small><?php echo htmlspecialchars($application['email']); ?></small>
                            </td>

                            <td><?php echo htmlspecialchars($application['job_title']); ?></td>

                            <td><?php echo htmlspecialchars($application['department']); ?></td>

                            <td>
                                <?php echo date('d M Y', strtotime($application['application_date'])); ?>
                            </td>

                            <td>
                                <form method="POST">

                                    <input type="hidden" name="csrf_token"
                                           value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">

                                    <input type="hidden" name="application_id"
                                           value="<?php echo $application['application_id']; ?>">

                                    <div class="form-group">
                                        <select name="status" required>
                                            <?php foreach ($statuses as $item): ?>
                                                <option value="<?php echo $item; ?>"
                                                    <?php echo $application['status'] === $item ? 'selected' : ''; ?>>
                                                    <?php echo htmlspecialchars(ucwords(str_replace('_', ' ', $item))); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <textarea name="remarks" rows="2"
                                                  placeholder="Recruitment remarks"><?php
                                            echo htmlspecialchars($application['remarks'] ?? '');
                                        ?></textarea>
                                    </div>

                                    <button type="submit" class="btn btn-primary">
                                        Update
                                    </button>

                                </form>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="6">No applications found.</td>
                    </tr>

                <?php endif; ?>

            </tbody>
        </table>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
