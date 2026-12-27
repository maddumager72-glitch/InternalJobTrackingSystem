
<?php
session_start();

require_once '../config/database.php';

// Check login and user role
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'management') {
    header("Location: ../login.php");
    exit();
}

// Dashboard statistics
$totalVacancies = $pdo->query("
    SELECT COUNT(*) FROM vacancies
")->fetchColumn();

$publishedVacancies = $pdo->query("
    SELECT COUNT(*) FROM vacancies
    WHERE status = 'published'
")->fetchColumn();

$totalApplications = $pdo->query("
    SELECT COUNT(*) FROM applications
")->fetchColumn();

$pendingApplications = $pdo->query("
    SELECT COUNT(*) FROM applications
    WHERE status IN ('submitted', 'under_review')
")->fetchColumn();

$totalInterviews = $pdo->query("
    SELECT COUNT(*) FROM interviews
")->fetchColumn();

$completedInterviews = $pdo->query("
    SELECT COUNT(*) FROM interviews
    WHERE status = 'completed'
")->fetchColumn();

$totalSelected = $pdo->query("
    SELECT COUNT(*) FROM applications
    WHERE status = 'selected'
")->fetchColumn();

// Recent applications
$recentApplications = $pdo->query("
    SELECT
        a.application_id,
        u.full_name,
        v.job_title,
        a.application_date,
        a.status
    FROM applications a
    INNER JOIN users u ON a.applicant_id = u.user_id
    INNER JOIN vacancies v ON a.vacancy_id = v.vacancy_id
    ORDER BY a.application_date DESC
    LIMIT 5
")->fetchAll();

// Recent interviews
$recentInterviews = $pdo->query("
    SELECT
        i.interview_id,
        u.full_name,
        v.job_title,
        i.interview_date,
        i.interview_time,
        i.status
    FROM interviews i
    INNER JOIN applications a ON i.application_id = a.application_id
    INNER JOIN users u ON a.applicant_id = u.user_id
    INNER JOIN vacancies v ON a.vacancy_id = v.vacancy_id
    ORDER BY i.interview_date DESC, i.interview_time DESC
    LIMIT 5
")->fetchAll();

$pageTitle = "Management Dashboard";

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<div class="dashboard-container">

    <h2>Management Dashboard</h2>
    <p>Overview of recruitment activities and application progress.</p>

    <div class="dashboard-cards">

        <div class="dashboard-card">
            <h3>Total Vacancies</h3>
            <p><?php echo $totalVacancies; ?></p>
        </div>

        <div class="dashboard-card">
            <h3>Published Vacancies</h3>
            <p><?php echo $publishedVacancies; ?></p>
        </div>

        <div class="dashboard-card">
            <h3>Total Applications</h3>
            <p><?php echo $totalApplications; ?></p>
        </div>

        <div class="dashboard-card">
            <h3>Pending Applications</h3>
            <p><?php echo $pendingApplications; ?></p>
        </div>

        <div class="dashboard-card">
            <h3>Total Interviews</h3>
            <p><?php echo $totalInterviews; ?></p>
        </div>

        <div class="dashboard-card">
            <h3>Completed Interviews</h3>
            <p><?php echo $completedInterviews; ?></p>
        </div>

        <div class="dashboard-card">
            <h3>Selected Applicants</h3>
            <p><?php echo $totalSelected; ?></p>
        </div>

    </div>

    <div class="dashboard-section">

        <h3>Recent Applications</h3>

        <table>
            <thead>
                <tr>
                    <th>Application ID</th>
                    <th>Applicant</th>
                    <th>Position</th>
                    <th>Applied Date</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                <?php if (count($recentApplications) > 0): ?>

                    <?php foreach ($recentApplications as $application): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($application['application_id']); ?></td>
                            <td><?php echo htmlspecialchars($application['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($application['job_title']); ?></td>
                            <td><?php echo htmlspecialchars($application['application_date']); ?></td>
                            <td><?php echo htmlspecialchars(ucwords(str_replace('_', ' ', $application['status']))); ?></td>
                        </tr>
                    <?php endforeach; ?>

                <?php else: ?>
                    <tr>
                        <td colspan="5">No applications available.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

    </div>

    <div class="dashboard-section">

        <h3>Recent Interviews</h3>

        <table>
            <thead>
                <tr>
                    <th>Interview ID</th>
                    <th>Applicant</th>
                    <th>Position</th>
                    <th>Interview Date</th>
                    <th>Interview Time</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                <?php if (count($recentInterviews) > 0): ?>

                    <?php foreach ($recentInterviews as $interview): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($interview['interview_id']); ?></td>
                            <td><?php echo htmlspecialchars($interview['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($interview['job_title']); ?></td>
                            <td><?php echo htmlspecialchars($interview['interview_date']); ?></td>
                            <td><?php echo htmlspecialchars($interview['interview_time']); ?></td>
                            <td><?php echo htmlspecialchars(ucwords($interview['status'])); ?></td>
                        </tr>
                    <?php endforeach; ?>

                <?php else: ?>
                    <tr>
                        <td colspan="6">No interviews available.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

    </div>

</div>

<?php include '../includes/footer.php'; ?>
