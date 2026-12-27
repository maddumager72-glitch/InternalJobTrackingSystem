
<?php
session_start();

require_once '../config/database.php';

// Check applicant login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'applicant') {
    header('Location: ../login.php');
    exit;
}

$applicantId = (int) $_SESSION['user_id'];

// Get interviews belonging to the logged-in applicant
$stmt = $pdo->prepare("
    SELECT
        i.interview_id,
        i.interview_date,
        i.interview_time,
        i.location,
        i.interview_type,
        i.status,
        a.application_id,
        v.job_title,
        v.department
    FROM interviews i
    INNER JOIN applications a
        ON i.application_id = a.application_id
    INNER JOIN vacancies v
        ON a.vacancy_id = v.vacancy_id
    WHERE a.applicant_id = ?
    ORDER BY i.interview_date DESC, i.interview_time DESC
");

$stmt->execute([$applicantId]);
$interviews = $stmt->fetchAll();

// Separate upcoming and past interviews
$upcomingInterviews = [];
$pastInterviews = [];

$today = date('Y-m-d');

foreach ($interviews as $interview) {

    if (
        $interview['interview_date'] >= $today &&
        in_array($interview['status'], ['scheduled', 'rescheduled'])
    ) {
        $upcomingInterviews[] = $interview;
    } else {
        $pastInterviews[] = $interview;
    }
}

$pageTitle = 'Interview Schedule';
$pageSubtitle = 'View your scheduled and previous interviews';

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<div class="dashboard-section">

    <!-- Interview Summary -->
    <div class="dashboard-stats">

        <div class="stat-card">
            <div class="stat-info">
                <p>Total Interviews</p>
                <h2><?php echo count($interviews); ?></h2>
            </div>
            <div class="stat-icon">▤</div>
        </div>

        <div class="stat-card">
            <div class="stat-info">
                <p>Upcoming Interviews</p>
                <h2><?php echo count($upcomingInterviews); ?></h2>
            </div>
            <div class="stat-icon">◷</div>
        </div>

        <div class="stat-card">
            <div class="stat-info">
                <p>Previous / Other Interviews</p>
                <h2><?php echo count($pastInterviews); ?></h2>
            </div>
            <div class="stat-icon">✓</div>
        </div>

    </div>

    <!-- Upcoming Interviews -->
    <div class="card">

        <div class="section-header">
            <div>
                <h3>Upcoming Interviews</h3>
                <p>Your scheduled and rescheduled interviews.</p>
            </div>
        </div>

        <?php if (empty($upcomingInterviews)): ?>

            <div class="empty-notifications">
                <h3>No Upcoming Interviews</h3>
                <p>
                    You currently have no upcoming scheduled interviews.
                </p>
            </div>

        <?php else: ?>

            <div class="table-responsive">

                <table class="data-table">

                    <thead>
                        <tr>
                            <th>Interview ID</th>
                            <th>Job Position</th>
                            <th>Department</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Type</th>
                            <th>Location / Meeting Details</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($upcomingInterviews as $interview): ?>

                            <tr>

                                <td>
                                    <?php echo (int) $interview['interview_id']; ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($interview['job_title']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($interview['department']); ?>
                                </td>

                                <td>
                                    <?php echo date(
                                        'd M Y',
                                        strtotime($interview['interview_date'])
                                    ); ?>
                                </td>

                                <td>
                                    <?php echo date(
                                        'h:i A',
                                        strtotime($interview['interview_time'])
                                    ); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars(
                                        ucfirst($interview['interview_type'])
                                    ); ?>
                                </td>

                                <td>
                                    <?php echo !empty($interview['location'])
                                        ? htmlspecialchars($interview['location'])
                                        : 'Not specified'; ?>
                                </td>

                                <td>
                                    <span class="status-badge status-interview">
                                        <?php echo htmlspecialchars(
                                            ucfirst($interview['status'])
                                        ); ?>
                                    </span>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php endif; ?>

    </div>

    <!-- Previous and Other Interviews -->
    <div class="card">

        <div class="section-header">
            <div>
                <h3>Previous / Other Interviews</h3>
                <p>Completed, cancelled and other past interviews.</p>
            </div>
        </div>

        <?php if (empty($pastInterviews)): ?>

            <div class="empty-notifications">
                <p>No previous or other interviews to display.</p>
            </div>

        <?php else: ?>

            <div class="table-responsive">

                <table class="data-table">

                    <thead>
                        <tr>
                            <th>Interview ID</th>
                            <th>Job Position</th>
                            <th>Interview Date</th>
                            <th>Interview Time</th>
                            <th>Interview Type</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($pastInterviews as $interview): ?>

                            <tr>

                                <td>
                                    <?php echo (int) $interview['interview_id']; ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($interview['job_title']); ?>
                                </td>

                                <td>
                                    <?php echo date(
                                        'd M Y',
                                        strtotime($interview['interview_date'])
                                    ); ?>
                                </td>

                                <td>
                                    <?php echo date(
                                        'h:i A',
                                        strtotime($interview['interview_time'])
                                    ); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars(
                                        ucfirst($interview['interview_type'])
                                    ); ?>
                                </td>

                                <td>
                                    <span class="status-badge">
                                        <?php echo htmlspecialchars(
                                            ucfirst($interview['status'])
                                        ); ?>
                                    </span>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php endif; ?>

    </div>

</div>

<?php include '../includes/footer.php'; ?>
