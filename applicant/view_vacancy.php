
<?php
session_start();

require_once '../config/database.php';

// Check applicant login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'applicant') {
    header('Location: ../login.php');
    exit;
}

// Get vacancy ID
$vacancyId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$vacancyId || $vacancyId <= 0) {
    header('Location: vacancies.php');
    exit;
}

// Get vacancy details
$stmt = $pdo->prepare("
    SELECT *
    FROM vacancies
    WHERE vacancy_id = ?
      AND status = 'published'
      AND opening_date <= CURDATE()
      AND closing_date >= CURDATE()
");

$stmt->execute([$vacancyId]);
$vacancy = $stmt->fetch();

if (!$vacancy) {
    $pageTitle = 'Vacancy Not Available';
    $pageSubtitle = 'The requested vacancy could not be found';

    include '../includes/header.php';
    include '../includes/sidebar.php';
    ?>

    <div class="card">
        <div class="empty-notifications">
            <h3>Vacancy Not Available</h3>
            <p>
                This vacancy may have been closed,
                expired or is no longer available.
            </p>

            <a href="vacancies.php" class="btn btn-primary">
                Back to Available Vacancies
            </a>
        </div>
    </div>

    <?php
    include '../includes/footer.php';
    exit;
}

// Check whether applicant has already applied
$applicantId = (int) $_SESSION['user_id'];

$checkStmt = $pdo->prepare("
    SELECT application_id
    FROM applications
    WHERE vacancy_id = ?
      AND applicant_id = ?
    LIMIT 1
");

$checkStmt->execute([$vacancyId, $applicantId]);
$existingApplication = $checkStmt->fetch();

$pageTitle = 'Vacancy Details';
$pageSubtitle = 'Review the job opportunity before applying';

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<div class="dashboard-section">

    <div class="card">

        <div class="section-header">
            <div>
                <h2>
                    <?php echo htmlspecialchars($vacancy['job_title']); ?>
                </h2>

                <p>
                    <?php echo htmlspecialchars($vacancy['department']); ?>
                </p>
            </div>

            <span class="status-badge">
                Published
            </span>
        </div>

        <hr>

        <div class="vacancy-details-section">

            <h3>Vacancy Information</h3>

            <div class="vacancy-info">

                <div>
                    <strong>Department</strong>
                    <p>
                        <?php echo htmlspecialchars($vacancy['department']); ?>
                    </p>
                </div>

                <div>
                    <strong>Number of Positions</strong>
                    <p>
                        <?php echo (int) $vacancy['number_of_positions']; ?>
                    </p>
                </div>

                <div>
                    <strong>Opening Date</strong>
                    <p>
                        <?php echo date(
                            'd M Y',
                            strtotime($vacancy['opening_date'])
                        ); ?>
                    </p>
                </div>

                <div>
                    <strong>Closing Date</strong>
                    <p>
                        <?php echo date(
                            'd M Y',
                            strtotime($vacancy['closing_date'])
                        ); ?>
                    </p>
                </div>

            </div>

            <hr>

            <h3>Job Description</h3>

            <p>
                <?php echo nl2br(htmlspecialchars(
                    $vacancy['description']
                )); ?>
            </p>

            <hr>

            <h3>Required Qualifications</h3>

            <p>
                <?php echo nl2br(htmlspecialchars(
                    $vacancy['qualifications']
                )); ?>
            </p>

            <hr>

            <h3>Additional Requirements</h3>

            <p>
                <?php
                if (!empty($vacancy['requirements'])) {
                    echo nl2br(htmlspecialchars(
                        $vacancy['requirements']
                    ));
                } else {
                    echo 'No additional requirements specified.';
                }
                ?>
            </p>

        </div>

        <hr>

        <div class="quick-actions">

            <a href="vacancies.php" class="btn btn-secondary">
                Back to Vacancies
            </a>

            <?php if ($existingApplication): ?>

                <span class="status-badge">
                    Already Applied
                </span>

            <?php else: ?>

                <a
                    href="apply_vacancy.php?id=<?php echo (int)
                        $vacancy['vacancy_id']; ?>"
                    class="btn btn-primary"
                >
                    Apply Now
                </a>

            <?php endif; ?>

        </div>

    </div>

</div>

<?php include '../includes/footer.php'; ?>
