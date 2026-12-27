
<?php
session_start();

require_once '../config/database.php';

// Check applicant login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'applicant') {
    header('Location: ../login.php');
    exit;
}

$applicantId = (int) $_SESSION['user_id'];
$fullName = $_SESSION['full_name'] ?? 'Applicant';

// Total applications
$stmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM applications
    WHERE applicant_id = ?
");
$stmt->execute([$applicantId]);
$totalApplications = $stmt->fetchColumn();

// Applications under review
$stmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM applications
    WHERE applicant_id = ?
    AND status = 'under_review'
");
$stmt->execute([$applicantId]);
$underReview = $stmt->fetchColumn();

// Shortlisted applications
$stmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM applications
    WHERE applicant_id = ?
    AND status = 'shortlisted'
");
$stmt->execute([$applicantId]);
$shortlisted = $stmt->fetchColumn();

// Upcoming interviews
$stmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM interviews i
    INNER JOIN applications a
        ON i.application_id = a.application_id
    WHERE a.applicant_id = ?
    AND i.status IN ('scheduled', 'rescheduled')
    AND i.interview_date >= CURDATE()
");
$stmt->execute([$applicantId]);
$upcomingInterviews = $stmt->fetchColumn();

// Recent applications
$stmt = $pdo->prepare("
    SELECT
        a.application_id,
        a.application_date,
        a.status,
        v.job_title,
        v.department
    FROM applications a
    INNER JOIN vacancies v
        ON a.vacancy_id = v.vacancy_id
    WHERE a.applicant_id = ?
    ORDER BY a.application_date DESC
    LIMIT 5
");
$stmt->execute([$applicantId]);
$recentApplications = $stmt->fetchAll();

$pageTitle = 'Applicant Dashboard';
$pageSubtitle = 'Overview of your recruitment activities';

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<div class="dashboard-section">

    <div class="section-header">
        <div>
            <h2>Welcome, <?php echo htmlspecialchars($fullName); ?>!</h2>
            <p>Here is an overview of your job applications.</p>
        </div>
    </div>

    <!-- Dashboard Statistics -->
    <div class="dashboard-stats">

        <div class="stat-card">
            <div class="stat-info">
                <p>Total Applications</p>
                <h2><?php echo $totalApplications; ?></h2>
            </div>
            <div class="stat-icon">▣</div>
        </div>

        <div class="stat-card">
            <div class="stat-info">
                <p>Under Review</p>
                <h2><?php echo $underReview; ?></h2>
            </div>
            <div class="stat-icon">◷</div>
        </div>

        <div class="stat-card">
            <div class="stat-info">
                <p>Shortlisted</p>
                <h2><?php echo $shortlisted; ?></h2>
            </div>
            <div class="stat-icon">✓</div>
        </div>

        <div class="stat-card">
            <div class="stat-info">
                <p>Upcoming Interviews</p>
                <h2><?php echo $upcomingInterviews; ?></h2>
            </div>
            <div class="stat-icon">▤</div>
        </div>

    </div>

    <!-- Quick Actions -->
    <div class="card">
        <div class="section-header">
            <div>
                <h3>Quick Actions</h3>
                <p>Access your recruitment activities.</p>
            </div>
        </div>

        <div class="quick-actions">

            <a href="vacancies.php" class="btn btn-primary">
                Browse Available Vacancies
            </a>

            <a href="my_applications.php" class="btn btn-secondary">
                View My Applications
            </a>

        </div>
    </div>

    <!-- Recent Applications -->
    <div class="card">

        <div class="section-header">
            <div>
                <h3>Recent Applications</h3>
                <p>Your latest submitted job applications.</p>
            </div>

            <a href="my_applications.php" class="btn btn-secondary btn-sm">
                View All
            </a>
        </div>

        <?php if (empty($recentApplications)): ?>

            <div class="empty-notifications">
                <h3>No Applications Yet</h3>
                <p>You have not submitted any job applications.</p>

                <a href="vacancies.php" class="btn btn-primary">
                    Explore Vacancies
                </a>
            </div>

        <?php else: ?>

            <div class="table-responsive">
                <table class="data-table">

                    <thead>
                        <tr>
                            <th>Application ID</th>
                            <th>Job Title</th>
                            <th>Department</th>
                            <th>Applied Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($recentApplications as $application): ?>

                            <tr>
                                <td>
                                    <?php echo (int) $application['application_id']; ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($application['job_title']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($application['department']); ?>
                                </td>

                                <td>
                                    <?php echo date(
                                        'd M Y',
                                        strtotime($application['application_date'])
                                    ); ?>
                                </td>

                                <td>
                                    <span class="status-badge">
                                        <?php echo htmlspecialchars(
                                            ucwords(str_replace(
                                                '_',
                                                ' ',
                                                $application['status']
                                            ))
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
