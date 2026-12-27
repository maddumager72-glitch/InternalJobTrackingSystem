
<?php
session_start();

require_once '../config/database.php';

// Admin access validation
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$pageTitle = "Edit Application";
$pageSubtitle = "Update application status and administrative remarks";

// CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$applicationId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$applicationId) {
    header("Location: applications.php");
    exit();
}

$statuses = [
    'submitted',
    'under_review',
    'shortlisted',
    'rejected',
    'interview_scheduled',
    'selected',
    'not_selected'
];

$error = '';

// Fetch application
$stmt = $pdo->prepare("
    SELECT
        a.*,
        u.full_name,
        u.email,
        v.job_title,
        v.department
    FROM applications a
    INNER JOIN users u ON a.applicant_id = u.user_id
    INNER JOIN vacancies v ON a.vacancy_id = v.vacancy_id
    WHERE a.application_id = :id
");

$stmt->execute([':id' => $applicationId]);
$application = $stmt->fetch();

if (!$application) {
    header("Location: applications.php");
    exit();
}

// Update application
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        $error = "Invalid request. Please try again.";
    } else {

        $status = $_POST['status'] ?? '';
        $remarks = trim($_POST['remarks'] ?? '');

        if (!in_array($status, $statuses, true)) {
            $error = "Please select a valid application status.";
        } else {

            try {
                $update = $pdo->prepare("
                    UPDATE applications
                    SET status = :status,
                        remarks = :remarks
                    WHERE application_id = :id
                ");

                $update->execute([
                    ':status' => $status,
                    ':remarks' => $remarks,
                    ':id' => $applicationId
                ]);

                header("Location: applications.php?updated=1");
                exit();

            } catch (PDOException $e) {
                $error = "Unable to update the application. Please try again.";
            }
        }
    }

    // Keep entered values when validation fails
    $application['status'] = $status ?? $application['status'];
    $application['remarks'] = $remarks ?? $application['remarks'];
}

require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<div class="dashboard-section">

    <div class="section-header">
        <h2>Edit Application</h2>

        <a href="applications.php" class="btn btn-secondary">
            Back to Applications
        </a>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <div class="dashboard-section">

        <h3>Applicant Information</h3>

        <table class="data-table">
            <tr>
                <th>Application ID</th>
                <td>#<?php echo (int)$application['application_id']; ?></td>
            </tr>

            <tr>
                <th>Applicant Name</th>
                <td><?php echo htmlspecialchars($application['full_name']); ?></td>
            </tr>

            <tr>
                <th>Email Address</th>
                <td><?php echo htmlspecialchars($application['email']); ?></td>
            </tr>

            <tr>
                <th>Vacancy</th>
                <td><?php echo htmlspecialchars($application['job_title']); ?></td>
            </tr>

            <tr>
                <th>Department</th>
                <td><?php echo htmlspecialchars($application['department']); ?></td>
            </tr>

            <tr>
                <th>Application Date</th>
                <td>
                    <?php echo date('d M Y', strtotime($application['application_date'])); ?>
                </td>
            </tr>
        </table>

    </div>

    <div class="dashboard-section">

        <h3>Update Application Details</h3>

        <form method="POST" action="">

            <input
                type="hidden"
                name="csrf_token"
                value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>"
            >

            <div class="form-group">

                <label for="status">Application Status</label>

                <select name="status" id="status" required>

                    <?php foreach ($statuses as $status): ?>

                        <option
                            value="<?php echo htmlspecialchars($status); ?>"
                            <?php echo ($application['status'] === $status) ? 'selected' : ''; ?>
                        >
                            <?php
                            echo htmlspecialchars(
                                ucwords(str_replace('_', ' ', $status))
                            );
                            ?>
                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <div class="form-group">

                <label for="remarks">Administrative Remarks</label>

                <textarea
                    name="remarks"
                    id="remarks"
                    rows="5"
                    placeholder="Enter administrative remarks..."
                ><?php echo htmlspecialchars($application['remarks'] ?? ''); ?></textarea>

            </div>

            <div class="form-actions">

                <button type="submit" class="btn btn-primary">
                    Update Application
                </button>

                <a href="applications.php" class="btn btn-secondary">
                    Cancel
                </a>

            </div>

        </form>

    </div>

</div>

<?php require_once '../includes/footer.php'; ?>
