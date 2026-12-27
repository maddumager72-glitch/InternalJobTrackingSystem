
<?php
session_start();

require_once '../config/database.php';

// Check applicant login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'applicant') {
    header('Location: ../login.php');
    exit;
}

$applicantId = (int) $_SESSION['user_id'];

// Get success message
$successMessage = '';

if (isset($_SESSION['application_success'])) {
    $successMessage = $_SESSION['application_success'];
    unset($_SESSION['application_success']);
}

// Get applicant's applications
$stmt = $pdo->prepare("
    SELECT
        a.application_id,
        a.application_date,
        a.status,
        a.remarks,
        v.job_title,
        v.department
    FROM applications a
    INNER JOIN vacancies v
        ON a.vacancy_id = v.vacancy_id
    WHERE a.applicant_id = ?
    ORDER BY a.application_date DESC
");

$stmt->execute([$applicantId]);
$applications = $stmt->fetchAll();

// Count application statuses
$totalApplications = count($applications);

$pageTitle = 'My Applications';
$pageSubtitle = 'Track the progress of your job applications';

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<div class="dashboard-section">

    <?php if ($successMessage !== ''): ?>

        <div class="alert alert-success">
            <?php echo htmlspecialchars($successMessage); ?>
        </div>

    <?php endif; ?>

    <!-- Application Summary -->
    <div class="card">

        <div class="section-header">
            <div>
                <h3>Application Summary</h3>
                <p>Overview of your submitted applications.</p>
            </div>
        </div>

        <div class="dashboard-stats">

            <div class="stat-card">
                <div class="stat-info">
                    <p>Total Applications</p>
                    <h2><?php echo $totalApplications; ?></h2>
                </div>
                <div class="stat-icon">▣</div>
            </div>

        </div>

    </div>

    <!-- Applications Table -->
    <div class="card">

        <div class="section-header">
            <div>
                <h3>My Applications</h3>
                <p>Details and current progress of your applications.</p>
            </div>

            <a href="vacancies.php" class="btn btn-primary">
                Browse Vacancies
            </a>
        </div>

        <?php if (empty($applications)): ?>

            <div class="empty-notifications">

                <h3>No Applications Found</h3>

                <p>
                    You have not submitted any job applications yet.
                </p>

                <a href="vacancies.php" class="btn btn-primary">
                    Explore Available Vacancies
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
                            <th>Current Status</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($applications as $application): ?>

                            <?php
                            $statusClass = match ($application['status']) {
                                'submitted' => 'status-submitted',
                                'under_review' => 'status-review',
                                'shortlisted' => 'status-shortlisted',
                                'rejected', 'not_selected' => 'status-rejected',
                                'interview_scheduled' => 'status-interview',
                                'selected' => 'status-selected',
                                default => ''
                            };
                            ?>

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
                                    <span class="status-badge <?php
                                        echo $statusClass;
                                    ?>">
                                        <?php echo htmlspecialchars(
                                            ucwords(str_replace(
                                                '_',
                                                ' ',
                                                $application['status']
                                            ))
                                        ); ?>
                                    </span>
                                </td>

                                <td>
                                    <?php
                                    echo !empty($application['remarks'])
                                        ? htmlspecialchars($application['remarks'])
                                        : 'No remarks';
                                    ?>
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
