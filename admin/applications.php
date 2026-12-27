
<?php
session_start();

require_once '../config/database.php';

// Admin access validation
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$pageTitle = "Applications";
$pageSubtitle = "View and monitor job applications";

$success = '';

if (isset($_GET['updated'])) {
    $success = "Application updated successfully.";
}

// Retrieve all applications
$stmt = $pdo->query("
    SELECT
        a.application_id,
        a.application_date,
        a.status,
        u.full_name,
        u.email,
        v.job_title,
        v.department
    FROM applications a
    INNER JOIN users u ON a.applicant_id = u.user_id
    INNER JOIN vacancies v ON a.vacancy_id = v.vacancy_id
    ORDER BY a.application_date DESC
");

$applications = $stmt->fetchAll();

require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<div class="dashboard-section">

    <div class="section-header">
        <div>
            <h2>Application Management</h2>
            <p>View and monitor submitted job applications.</p>
        </div>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success">
            <?php echo htmlspecialchars($success); ?>
        </div>
    <?php endif; ?>

    <div class="section-header">
        <h3>All Applications</h3>

        <span>
            Total Applications:
            <strong><?php echo count($applications); ?></strong>
        </span>
    </div>

    <?php if (!empty($applications)): ?>

        <div class="table-responsive">
            <table class="data-table">

                <thead>
                    <tr>
                        <th>Application ID</th>
                        <th>Applicant</th>
                        <th>Vacancy</th>
                        <th>Department</th>
                        <th>Applied Date</th>
                        <th>Current Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                <?php foreach ($applications as $application): ?>

                    <tr>

                        <td>
                            #<?php echo (int)$application['application_id']; ?>
                        </td>

                        <td>
                            <strong>
                                <?php echo htmlspecialchars($application['full_name']); ?>
                            </strong>
                            <br>
                            <small>
                                <?php echo htmlspecialchars($application['email']); ?>
                            </small>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($application['job_title']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($application['department']); ?>
                        </td>

                        <td>
                            <?php
                            echo date(
                                'd M Y',
                                strtotime($application['application_date'])
                            );
                            ?>
                        </td>

                        <td>
                            <span class="status-badge">
                                <?php
                                echo htmlspecialchars(
                                    ucwords(str_replace('_', ' ', $application['status']))
                                );
                                ?>
                            </span>
                        </td>

                        <td>
                            <div class="action-buttons">

                                <a
                                    href="view_application.php?id=<?php echo (int)$application['application_id']; ?>"
                                    class="btn btn-secondary">
                                    View
                                </a>

                                <a
                                    href="edit_application.php?id=<?php echo (int)$application['application_id']; ?>"
                                    class="btn btn-primary">
                                    Edit
                                </a>

                            </div>
                        </td>

                    </tr>

                <?php endforeach; ?>

                </tbody>

            </table>
        </div>

    <?php else: ?>

        <div class="alert">
            No applications have been submitted yet.
        </div>

    <?php endif; ?>

</div>

<?php require_once '../includes/footer.php'; ?>
