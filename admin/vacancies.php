
<?php
require_once '../config/auth.php';
require_once '../config/database.php';

// Allow Admin access only
if (
    !isset($_SESSION['user_id']) ||
    $_SESSION['role'] !== 'admin'
) {
    header('Location: ../login.php');
    exit;
}

// Retrieve success messages
$message = '';

if (isset($_GET['created'])) {
    $message = 'New vacancy created successfully.';
} elseif (isset($_GET['updated'])) {
    $message = 'Vacancy updated successfully.';
}

// Retrieve all vacancies
$stmt = $pdo->query(
    "SELECT *
     FROM vacancies
     ORDER BY created_at DESC"
);

$vacancies = $stmt->fetchAll();

// Page information
$pageTitle = 'Manage Vacancies';
$pageSubtitle = 'Create and manage job vacancy announcements';

require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<div class="dashboard-section">

    <div class="section-header">

        <div>
            <h2>Vacancy Management</h2>
            <p>View, create and manage job vacancies in the system.</p>
        </div>

        <a href="add_vacancy.php" class="btn btn-primary">
            + Create New Vacancy
        </a>

    </div>

    <!-- Success Message -->
    <?php if ($message !== ''): ?>

        <div class="alert alert-success">
            <?php echo htmlspecialchars($message); ?>
        </div>

    <?php endif; ?>

    <!-- Vacancy Table -->
    <div class="table-responsive">

        <table class="data-table">

            <thead>
                <tr>
                    <th>Vacancy ID</th>
                    <th>Job Title</th>
                    <th>Department</th>
                    <th>Positions</th>
                    <th>Opening Date</th>
                    <th>Closing Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php if (count($vacancies) > 0): ?>

                    <?php foreach ($vacancies as $vacancy): ?>

                        <tr>

                            <td>
                                <?php echo (int)$vacancy['vacancy_id']; ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($vacancy['job_title']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($vacancy['department']); ?>
                            </td>

                            <td>
                                <?php echo (int)$vacancy['number_of_positions']; ?>
                            </td>

                            <td>
                                <?php echo date(
                                    'd M Y',
                                    strtotime($vacancy['opening_date'])
                                ); ?>
                            </td>

                            <td>
                                <?php echo date(
                                    'd M Y',
                                    strtotime($vacancy['closing_date'])
                                ); ?>
                            </td>

                            <td>

                                <span class="status-badge">
                                    <?php echo htmlspecialchars(
                                        ucfirst($vacancy['status'])
                                    ); ?>
                                </span>

                            </td>

                            <td>

                                <!-- View Vacancy -->
                                <a
                                    href="view_vacancy.php?id=<?php echo (int)$vacancy['vacancy_id']; ?>"
                                    class="btn btn-primary"
                                >
                                    View
                                </a>

                                <!-- Edit Vacancy -->
                                <a
                                    href="edit_vacancy.php?id=<?php echo (int)$vacancy['vacancy_id']; ?>"
                                    class="btn btn-secondary"
                                >
                                    Edit
                                </a>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="8" style="text-align:center;">
                            No vacancies have been created yet.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<?php require_once '../includes/footer.php'; ?>
