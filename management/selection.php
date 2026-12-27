
<?php
session_start();

require_once '../config/database.php';

// Check login and management role
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'management') {
    header("Location: ../login.php");
    exit();
}

// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$successMessage = '';
$errorMessage = '';

// Process management decision
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        $errorMessage = "Invalid request. Please refresh the page and try again.";
    } else {

        $applicationId = filter_input(INPUT_POST, 'application_id', FILTER_VALIDATE_INT);
        $decision = $_POST['decision'] ?? '';
        $remarks = trim($_POST['management_remarks'] ?? '');

        if (!$applicationId || !in_array($decision, ['approved', 'rejected'], true)) {
            $errorMessage = "Invalid application or management decision.";
        } else {

            try {
                $pdo->beginTransaction();

                // Get application and applicant details
                $stmt = $pdo->prepare("
                    SELECT
                        a.application_id,
                        a.applicant_id,
                        a.status,
                        a.management_decision,
                        v.job_title
                    FROM applications a
                    INNER JOIN vacancies v
                        ON a.vacancy_id = v.vacancy_id
                    WHERE a.application_id = ?
                    FOR UPDATE
                ");

                $stmt->execute([$applicationId]);
                $application = $stmt->fetch();

                if (!$application) {
                    throw new Exception("Application not found.");
                }

                // Ensure at least one interviewer evaluation exists
                $evaluationStmt = $pdo->prepare("
                    SELECT COUNT(*)
                    FROM interview_evaluations
                    WHERE application_id = ?
                ");

                $evaluationStmt->execute([$applicationId]);
                $evaluationCount = (int) $evaluationStmt->fetchColumn();

                if ($evaluationCount === 0) {
                    throw new Exception(
                        "This application cannot receive a final decision because no interviewer evaluation is available."
                    );
                }

                $oldDecision = $application['management_decision'];

                // Update final decision and application status
                $newStatus = ($decision === 'approved')
                    ? 'selected'
                    : 'not_selected';

                $updateStmt = $pdo->prepare("
                    UPDATE applications
                    SET
                        management_decision = ?,
                        management_decided_by = ?,
                        management_decided_at = NOW(),
                        management_remarks = ?,
                        status = ?
                    WHERE application_id = ?
                ");

                $updateStmt->execute([
                    $decision,
                    $_SESSION['user_id'],
                    $remarks,
                    $newStatus,
                    $applicationId
                ]);

                // Send notification only when the decision changes
                if ($oldDecision !== $decision) {

                    if ($decision === 'approved') {
                        $title = "Application Approved";

                        $message = "Congratulations! Your application for the position of "
                            . $application['job_title']
                            . " has been approved by Management.";

                    } else {
                        $title = "Application Decision Updated";

                        $message = "Management has decided not to select your application for the position of "
                            . $application['job_title'] . ".";
                    }

                    if ($remarks !== '') {
                        $message .= " Management remarks: " . $remarks;
                    }

                    $notificationStmt = $pdo->prepare("
                        INSERT INTO notifications
                        (user_id, title, message, notification_type)
                        VALUES (?, ?, ?, ?)
                    ");

                    $notificationStmt->execute([
                        $application['applicant_id'],
                        $title,
                        $message,
                        'selection'
                    ]);
                }

                $pdo->commit();

                $successMessage = ($decision === 'approved')
                    ? "Applicant successfully approved. A notification has been sent."
                    : "Applicant selection rejected. A notification has been sent.";

            } catch (Exception $e) {

                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }

                $errorMessage = $e->getMessage();
            }
        }
    }
}

// Get all application and selection information
$sql = "
    SELECT
        a.application_id,
        a.application_date,
        a.status AS application_status,
        a.management_decision,
        a.management_decided_at,
        a.management_remarks,

        u.full_name AS applicant_name,
        u.email AS applicant_email,

        v.job_title,
        v.department,

        evaluation_data.average_score,
        COALESCE(evaluation_data.evaluation_count, 0) AS evaluation_count,
        evaluation_data.recommendations

    FROM applications a

    INNER JOIN users u
        ON a.applicant_id = u.user_id

    INNER JOIN vacancies v
        ON a.vacancy_id = v.vacancy_id

    LEFT JOIN (
        SELECT
            application_id,
            AVG(score) AS average_score,
            COUNT(*) AS evaluation_count,
            GROUP_CONCAT(
                DISTINCT recommendation
                ORDER BY recommendation
                SEPARATOR ', '
            ) AS recommendations
        FROM interview_evaluations
        GROUP BY application_id
    ) evaluation_data
        ON a.application_id = evaluation_data.application_id

    ORDER BY a.application_date DESC
";

$stmt = $pdo->prepare($sql);
$stmt->execute();
$applicants = $stmt->fetchAll();

// Calculate summary statistics
$totalApplications = count($applicants);
$approvedCount = 0;
$rejectedCount = 0;
$pendingCount = 0;

foreach ($applicants as $applicant) {
    if ($applicant['management_decision'] === 'approved') {
        $approvedCount++;
    } elseif ($applicant['management_decision'] === 'rejected') {
        $rejectedCount++;
    } else {
        $pendingCount++;
    }
}

$pageTitle = "Selection Overview";

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<div class="dashboard-container">

    <h2>Selection Overview</h2>

    <p>
        Review interviewer evaluations and make final applicant selection decisions.
    </p>

    <?php if ($successMessage): ?>
        <div class="alert alert-success">
            <?php echo htmlspecialchars($successMessage); ?>
        </div>
    <?php endif; ?>

    <?php if ($errorMessage): ?>
        <div class="alert alert-danger">
            <?php echo htmlspecialchars($errorMessage); ?>
        </div>
    <?php endif; ?>

    <!-- Summary Cards -->

    <div class="dashboard-cards">

        <div class="dashboard-card">
            <h3>Total Applications</h3>
            <p><?php echo $totalApplications; ?></p>
        </div>

        <div class="dashboard-card">
            <h3>Approved</h3>
            <p><?php echo $approvedCount; ?></p>
        </div>

        <div class="dashboard-card">
            <h3>Rejected</h3>
            <p><?php echo $rejectedCount; ?></p>
        </div>

        <div class="dashboard-card">
            <h3>Pending Decision</h3>
            <p><?php echo $pendingCount; ?></p>
        </div>

    </div>

    <!-- Applicant Selection Table -->

    <div class="dashboard-section">

        <h3>Applicant Selection Details</h3>

        <table>
            <thead>
                <tr>
                    <th>Applicant</th>
                    <th>Position</th>
                    <th>Department</th>
                    <th>Applied Date</th>
                    <th>Average Score</th>
                    <th>Interviewer Recommendation</th>
                    <th>Management Decision</th>
                    <th>Management Remarks</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

                <?php if (!empty($applicants)): ?>

                    <?php foreach ($applicants as $applicant): ?>

                        <tr>

                            <td>
                                <?php echo htmlspecialchars($applicant['applicant_name']); ?>
                                <br>
                                <small>
                                    <?php echo htmlspecialchars($applicant['applicant_email']); ?>
                                </small>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($applicant['job_title']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($applicant['department']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($applicant['application_date']); ?>
                            </td>

                            <td>
                                <?php
                                echo $applicant['evaluation_count'] > 0
                                    ? htmlspecialchars(number_format((float)$applicant['average_score'], 2)) . ' / 100'
                                    : 'Not evaluated';
                                ?>
                            </td>

                            <td>
                                <?php
                                echo $applicant['recommendations']
                                    ? htmlspecialchars(
                                        ucwords(str_replace('_', ' ', $applicant['recommendations']))
                                    )
                                    : 'No recommendation';
                                ?>
                            </td>

                            <td>
                                <?php
                                echo htmlspecialchars(
                                    ucwords(str_replace('_', ' ', $applicant['management_decision'] ?? 'pending'))
                                );
                                ?>
                            </td>

                            <td>
                                <?php
                                echo htmlspecialchars(
                                    $applicant['management_remarks'] ?? 'No remarks'
                                );
                                ?>
                            </td>

                            <td>

                                <?php if ($applicant['evaluation_count'] > 0): ?>

                                    <form method="POST"
                                          onsubmit="return confirm('Are you sure you want to save this final management decision? The applicant will receive a notification if the decision changes.');">

                                        <input
                                            type="hidden"
                                            name="csrf_token"
                                            value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="application_id"
                                            value="<?php echo (int)$applicant['application_id']; ?>"
                                        >

                                        <select name="decision" required>
                                            <option value="">Select Decision</option>

                                            <option value="approved"
                                                <?php echo ($applicant['management_decision'] === 'approved') ? 'selected' : ''; ?>>
                                                Approve Selection
                                            </option>

                                            <option value="rejected"
                                                <?php echo ($applicant['management_decision'] === 'rejected') ? 'selected' : ''; ?>>
                                                Reject Selection
                                            </option>
                                        </select>

                                        <textarea
                                            name="management_remarks"
                                            placeholder="Enter management remarks"
                                            rows="2"
                                        ><?php echo htmlspecialchars($applicant['management_remarks'] ?? ''); ?></textarea>

                                        <button type="submit" class="btn-primary">
                                            Save Decision
                                        </button>

                                    </form>

                                <?php else: ?>

                                    <span>Awaiting Interview Evaluation</span>

                                <?php endif; ?>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="9">No applicant records available.</td>
                    </tr>

                <?php endif; ?>

            </tbody>
        </table>

    </div>

</div>

<?php include '../includes/footer.php'; ?>
