
<?php
require_once '../config/auth.php';
require_once '../config/database.php';

if (
    !isset($_SESSION['user_id']) ||
    $_SESSION['role'] !== 'admin'
) {
    header('Location: ../login.php');
    exit;
}

$vacancyId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$vacancyId) {
    header('Location: vacancies.php');
    exit;
}

$stmt = $pdo->prepare(
    "SELECT v.*, u.full_name AS creator_name
     FROM vacancies v
     LEFT JOIN users u ON v.created_by = u.user_id
     WHERE v.vacancy_id = :id"
);

$stmt->execute([':id' => $vacancyId]);
$vacancy = $stmt->fetch();

if (!$vacancy) {
    header('Location: vacancies.php');
    exit;
}

$pageTitle = 'Vacancy Details';
$pageSubtitle = 'View complete job vacancy information';

require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<div class="dashboard-section">

    <div class="section-header">
        <div>
            <h2><?php echo htmlspecialchars($vacancy['job_title']); ?></h2>
            <p>Vacancy ID: <?php echo (int)$vacancy['vacancy_id']; ?></p>
        </div>

        <div>
            <a href="edit_vacancy.php?id=<?php echo (int)$vacancy['vacancy_id']; ?>"
               class="btn btn-primary">Edit Vacancy</a>

            <a href="vacancies.php" class="btn btn-secondary">
                Back
            </a>
        </div>
    </div>

    <table class="data-table">
        <tbody>
            <tr>
                <th>Job Title</th>
                <td><?php echo htmlspecialchars($vacancy['job_title']); ?></td>
            </tr>

            <tr>
                <th>Department</th>
                <td><?php echo htmlspecialchars($vacancy['department']); ?></td>
            </tr>

            <tr>
                <th>Description</th>
                <td><?php echo nl2br(htmlspecialchars($vacancy['description'])); ?></td>
            </tr>

            <tr>
                <th>Qualifications</th>
                <td><?php echo nl2br(htmlspecialchars($vacancy['qualifications'])); ?></td>
            </tr>

            <tr>
                <th>Additional Requirements</th>
                <td>
                    <?php echo $vacancy['requirements']
                        ? nl2br(htmlspecialchars($vacancy['requirements']))
                        : 'Not specified'; ?>
                </td>
            </tr>

            <tr>
                <th>Number of Positions</th>
                <td><?php echo (int)$vacancy['number_of_positions']; ?></td>
            </tr>

            <tr>
                <th>Opening Date</th>
                <td><?php echo date('d M Y', strtotime($vacancy['opening_date'])); ?></td>
            </tr>

            <tr>
                <th>Closing Date</th>
                <td><?php echo date('d M Y', strtotime($vacancy['closing_date'])); ?></td>
            </tr>

            <tr>
                <th>Status</th>
                <td><?php echo htmlspecialchars(ucfirst($vacancy['status'])); ?></td>
            </tr>

            <tr>
                <th>Created By</th>
                <td><?php echo htmlspecialchars($vacancy['creator_name'] ?? 'Unknown'); ?></td>
            </tr>

            <tr>
                <th>Created Date</th>
                <td><?php echo date('d M Y H:i', strtotime($vacancy['created_at'])); ?></td>
            </tr>

            <tr>
                <th>Last Updated</th>
                <td><?php echo date('d M Y H:i', strtotime($vacancy['updated_at'])); ?></td>
            </tr>
        </tbody>
    </table>

</div>

<?php require_once '../includes/footer.php'; ?>
