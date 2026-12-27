
<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'recruitment') {
    header("Location: ../login.php");
    exit();
}

require_once "../config/database.php";

$pageTitle = "Recruitment Dashboard";
$pageSubtitle = "Overview of recruitment activities";

// Total vacancies
$stmt = $pdo->query("
    SELECT COUNT(*)
    FROM vacancies
");
$totalVacancies = (int) $stmt->fetchColumn();

// Published vacancies
$stmt = $pdo->query("
    SELECT COUNT(*)
    FROM vacancies
    WHERE status = 'published'
");
$publishedVacancies = (int) $stmt->fetchColumn();

// Total applications
$stmt = $pdo->query("
    SELECT COUNT(*)
    FROM applications
");
$totalApplications = (int) $stmt->fetchColumn();

// Applications under review
$stmt = $pdo->query("
    SELECT COUNT(*)
    FROM applications
    WHERE status = 'under_review'
");
$underReview = (int) $stmt->fetchColumn();

// Shortlisted applications
$stmt = $pdo->query("
    SELECT COUNT(*)
    FROM applications
    WHERE status = 'shortlisted'
");
$shortlisted = (int) $stmt->fetchColumn();

// Upcoming interviews
$stmt = $pdo->query("
    SELECT COUNT(*)
    FROM interviews
    WHERE interview_date >= CURDATE()
    AND status IN ('scheduled', 'rescheduled')
");
$upcomingInterviews = (int) $stmt->fetchColumn();

// Recent applications
$stmt = $pdo->query("
    SELECT
        a.application_id,
        a.application_date,
        a.status,
        u.full_name,
        v.job_title,
        v.department
    FROM applications a
    INNER JOIN users u ON a.applicant_id = u.user_id
    INNER JOIN vacancies v ON a.vacancy_id = v.vacancy_id
    ORDER BY a.application_date DESC
    LIMIT 5
");
$recentApplications = $stmt->fetchAll();

// Include common layout
include "../includes/header.php";
include "../includes/sidebar.php";
?>

<div class="dashboard-container">

    <div class="page-header">
        <h2>Recruitment Dashboard</h2>
        <p>Monitor vacancies, applications and interview activities.</p>
    </div>

    <div class="dashboard-stats">

        <div class="stat-card">
            <div class="stat-info">
                <h3>Total Vacancies</h3>
                <p><?php echo $totalVacancies; ?></p>
            </div>
            <div class="stat-icon">▤</div>
        </div>

        <div class="stat-card">
            <div class="stat-info">
                <h3>Published Vacancies</h3>
                <p><?php echo $publishedVacancies; ?></p>
            </div>
            <div class="stat-icon">✓</div>
        </div>

        <div class="stat-card">
            <div class="stat-info">
                <h3>Total Applications</h3>
                <p><?php echo $totalApplications; ?></p>
            </div>
            <div class="stat-icon">▣</div>
        </div>

        <div class="stat-card">
            <div class="stat-info">
                <h3>Under Review</h3>
                <p><?php echo $underReview; ?></p>
            </div>
            <div class="stat-icon">◷</div>
        </div>

        <div class="stat-card">
            <div class="stat-info">
                <h3>Shortlisted</h3>
                <p><?php echo $shortlisted; ?></p>
            </div>
            <div class="stat-icon">★</div>
        </div>

        <div class="stat-card">
            <div class="stat-info">
                <h3>Upcoming Interviews</h3>
                <p><?php echo $upcomingInterviews; ?></p>
            </div>
            <div class="stat-icon">◉</div>
        </div>

    </div>

    <div class="content-card">

        <h3>Recent Applications</h3>

        <div class="table-responsive">

            <table class="data-table">

                <thead>
                    <tr>
                        <th>Application ID</th>
                        <th>Applicant</th>
                        <th>Position</th>
                        <th>Department</th>
                        <th>Applied Date</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (count($recentApplications) > 0): ?>

                        <?php foreach ($recentApplications as $application): ?>

                            <tr>
                                <td>
                                    <?php echo htmlspecialchars($application['application_id']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($application['full_name']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($application['job_title']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($application['department']); ?>
                                </td>

                                <td>
                                    <?php echo date('d M Y', strtotime($application['application_date'])); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars(ucwords(str_replace('_', ' ', $application['status']))); ?>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6">
                                No applications available.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<?php include "../includes/footer.php"; ?>
