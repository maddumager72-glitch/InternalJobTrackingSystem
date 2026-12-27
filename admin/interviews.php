
<?php
session_start();

require_once '../config/database.php';

// Admin access validation
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$pageTitle = "Interviews Management";
$pageSubtitle = "Manage and monitor applicant interviews";

// Retrieve interviews
$stmt = $pdo->prepare("
    SELECT
        i.interview_id,
        i.application_id,
        i.interview_date,
        i.interview_time,
        i.location,
        i.interview_type,
        i.status,
        u.full_name,
        v.job_title AS vacancy_title
    FROM interviews i
    INNER JOIN applications a
        ON i.application_id = a.application_id
    INNER JOIN users u
        ON a.applicant_id = u.user_id
    INNER JOIN vacancies v
        ON a.vacancy_id = v.vacancy_id
    ORDER BY i.interview_date DESC, i.interview_time DESC
");

$stmt->execute();
$interviews = $stmt->fetchAll();

require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<div class="dashboard-section">

    <div class="section-header">
        <div>
            <h2>Interviews Management</h2>
            <p>View and manage applicant interviews.</p>
        </div>

        <a href="add_interview.php" class="btn btn-primary">
            + Schedule Interview
        </a>
    </div>

    <div class="dashboard-section">

        <h3>All Interviews</h3>

        <table class="data-table">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Applicant</th>
                    <th>Vacancy</th>
                    <th>Interview Date</th>
                    <th>Time</th>
                    <th>Type</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

            <?php if (count($interviews) > 0): ?>

                <?php foreach ($interviews as $interview): ?>

                    <tr>

                        <td>
                            #<?php echo (int)$interview['interview_id']; ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($interview['full_name']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($interview['vacancy_title']); ?>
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
                            <?php echo ucfirst($interview['interview_type']); ?>
                        </td>

                        <td>
                            <span class="status-badge">
                                <?php echo htmlspecialchars(
                                    ucfirst($interview['status'])
                                ); ?>
                            </span>
                        </td>

                        <td>
                            <a href="view_interview.php?id=<?php echo (int)$interview['interview_id']; ?>"
                               class="btn btn-sm btn-info">
                                View
                            </a>

                            <a href="edit_interview.php?id=<?php echo (int)$interview['interview_id']; ?>"
                               class="btn btn-sm btn-primary">
                                Edit
                            </a>

                            <a href="delete_interview.php?id=<?php echo (int)$interview['interview_id']; ?>"
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Are you sure you want to delete this interview?');">
                                Delete
                            </a>

                            <a href="manage_interview_panel.php?id=<?php echo $interview['interview_id']; ?>"
                            class="btn btn-primary">
                            Panel
                            </a>
                        </td>

                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="8" style="text-align:center;">
                        No interviews found.
                    </td>
                </tr>

            <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<?php require_once '../includes/footer.php'; ?>
