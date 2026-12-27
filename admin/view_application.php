
<?php
session_start();

require_once '../config/database.php';

// Admin access validation
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$pageTitle = "Interview Details";
$pageSubtitle = "View complete interview information";

$interviewId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$interviewId) {
    header("Location: interviews.php");
    exit();
}

// Retrieve interview details
$stmt = $pdo->prepare("
    SELECT
        i.interview_id,
        i.application_id,
        i.interview_date,
        i.interview_time,
        i.location,
        i.interview_type,
        i.status,
        i.created_at,
        u.full_name,
        u.email,
        u.phone,
        u.employee_id,
        v.job_title AS vacancy_title
    FROM interviews i
    INNER JOIN applications a
        ON i.application_id = a.application_id
    INNER JOIN users u
        ON a.applicant_id = u.user_id
    INNER JOIN vacancies v
        ON a.vacancy_id = v.vacancy_id
    WHERE i.interview_id = :interview_id
");

$stmt->execute([
    ':interview_id' => $interviewId
]);

$interview = $stmt->fetch();

if (!$interview) {
    header("Location: interviews.php");
    exit();
}

require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<div class="dashboard-section">

    <div class="section-header">
        <h2>Interview Details</h2>

        <div>
            <a href="edit_interview.php?id=<?php echo (int)$interview['interview_id']; ?>"
               class="btn btn-primary">
                Edit Interview
            </a>

            <a href="interviews.php" class="btn btn-secondary">
                Back to Interviews
            </a>
        </div>
    </div>

    <!-- Interview Information -->
    <div class="dashboard-section">

        <h3>Interview Information</h3>

        <table class="data-table">

            <tr>
                <th>Interview ID</th>
                <td>#<?php echo (int)$interview['interview_id']; ?></td>
            </tr>

            <tr>
                <th>Application ID</th>
                <td>#<?php echo (int)$interview['application_id']; ?></td>
            </tr>

            <tr>
                <th>Interview Date</th>
                <td>
                    <?php echo date(
                        'd M Y',
                        strtotime($interview['interview_date'])
                    ); ?>
                </td>
            </tr>

            <tr>
                <th>Interview Time</th>
                <td>
                    <?php echo date(
                        'h:i A',
                        strtotime($interview['interview_time'])
                    ); ?>
                </td>
            </tr>

            <tr>
                <th>Interview Type</th>
                <td>
                    <?php echo htmlspecialchars(
                        ucfirst($interview['interview_type'])
                    ); ?>
                </td>
            </tr>

            <tr>
                <th>Location / Meeting Link</th>
                <td>
                    <?php echo htmlspecialchars(
                        $interview['location'] ?? 'Not provided'
                    ); ?>
                </td>
            </tr>

            <tr>
                <th>Interview Status</th>
                <td>
                    <span class="status-badge">
                        <?php echo htmlspecialchars(
                            ucfirst($interview['status'])
                        ); ?>
                    </span>
                </td>
            </tr>

            <tr>
                <th>Created Date</th>
                <td>
                    <?php echo date(
                        'd M Y h:i A',
                        strtotime($interview['created_at'])
                    ); ?>
                </td>
            </tr>

        </table>

    </div>

    <!-- Applicant Information -->
    <div class="dashboard-section">

        <h3>Applicant Information</h3>

        <table class="data-table">

            <tr>
                <th>Full Name</th>
                <td>
                    <?php echo htmlspecialchars($interview['full_name']); ?>
                </td>
            </tr>

            <tr>
                <th>Employee ID</th>
                <td>
                    <?php echo htmlspecialchars(
                        $interview['employee_id'] ?? 'Not provided'
                    ); ?>
                </td>
            </tr>

            <tr>
                <th>Email Address</th>
                <td>
                    <?php echo htmlspecialchars($interview['email']); ?>
                </td>
            </tr>

            <tr>
                <th>Phone Number</th>
                <td>
                    <?php echo htmlspecialchars(
                        $interview['phone'] ?? 'Not provided'
                    ); ?>
                </td>
            </tr>

            <tr>
                <th>Applied Position</th>
                <td>
                    <?php echo htmlspecialchars($interview['vacancy_title']); ?>
                </td>
            </tr>

        </table>

    </div>

</div>

<?php require_once '../includes/footer.php'; ?>
