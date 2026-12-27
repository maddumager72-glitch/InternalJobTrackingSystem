
<?php
session_start();

require_once '../config/database.php';

// Check applicant login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'applicant') {
    header('Location: ../login.php');
    exit;
}

$applicantId = (int) $_SESSION['user_id'];
$vacancyId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$vacancyId || $vacancyId <= 0) {
    header('Location: vacancies.php');
    exit;
}

// Get applicant details
$userStmt = $pdo->prepare("
    SELECT full_name, email, employee_id, department, job_title
    FROM users
    WHERE user_id = ?
      AND role = 'applicant'
      AND account_status = 'active'
");

$userStmt->execute([$applicantId]);
$applicant = $userStmt->fetch();

if (!$applicant) {
    die('Applicant account not found or inactive.');
}

// Get currently available vacancy
$vacancyStmt = $pdo->prepare("
    SELECT vacancy_id, job_title, department,
           opening_date, closing_date
    FROM vacancies
    WHERE vacancy_id = ?
      AND status = 'published'
      AND opening_date <= CURDATE()
      AND closing_date >= CURDATE()
");

$vacancyStmt->execute([$vacancyId]);
$vacancy = $vacancyStmt->fetch();

if (!$vacancy) {
    header('Location: vacancies.php');
    exit;
}

// Check existing application
$checkStmt = $pdo->prepare("
    SELECT application_id
    FROM applications
    WHERE vacancy_id = ?
      AND applicant_id = ?
    LIMIT 1
");

$checkStmt->execute([$vacancyId, $applicantId]);
$existingApplication = $checkStmt->fetch();

$error = '';

// Create CSRF token
if (empty($_SESSION['application_csrf_token'])) {
    $_SESSION['application_csrf_token'] = bin2hex(random_bytes(32));
}

// Handle application submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$existingApplication) {

    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals(
            $_SESSION['application_csrf_token'],
            $_POST['csrf_token']
        )
    ) {
        $error = 'Invalid request. Please refresh the page and try again.';
    } else {

        $coverLetter = trim($_POST['cover_letter'] ?? '');

        if ($coverLetter === '') {

            $error = 'Please enter your cover letter.';

        } else {

            try {

                // Recheck vacancy and duplicate application
                $pdo->beginTransaction();

                $currentVacancyStmt = $pdo->prepare("
                    SELECT vacancy_id
                    FROM vacancies
                    WHERE vacancy_id = ?
                      AND status = 'published'
                      AND opening_date <= CURDATE()
                      AND closing_date >= CURDATE()
                    FOR UPDATE
                ");

                $currentVacancyStmt->execute([$vacancyId]);

                if (!$currentVacancyStmt->fetch()) {
                    throw new Exception(
                        'This vacancy is no longer available.'
                    );
                }

                $duplicateStmt = $pdo->prepare("
                    SELECT application_id
                    FROM applications
                    WHERE vacancy_id = ?
                      AND applicant_id = ?
                ");

                $duplicateStmt->execute([$vacancyId, $applicantId]);

                if ($duplicateStmt->fetch()) {
                    throw new Exception(
                        'You have already applied for this vacancy.'
                    );
                }

                // Insert application
                $insertStmt = $pdo->prepare("
                    INSERT INTO applications
                    (
                        vacancy_id,
                        applicant_id,
                        cover_letter,
                        status
                    )
                    VALUES (?, ?, ?, 'submitted')
                ");

                $insertStmt->execute([
                    $vacancyId,
                    $applicantId,
                    $coverLetter
                ]);

                $pdo->commit();

                $_SESSION['application_success'] =
                    'Your application has been submitted successfully.';

                header('Location: my_applications.php');
                exit;

            } catch (PDOException $e) {

                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }

                // Duplicate-key protection if a unique constraint exists
                if ($e->getCode() === '23000') {
                    $error = 'You have already applied for this vacancy.';
                } else {
                    $error = 'An error occurred while submitting your application. Please try again.';
                }

            } catch (Exception $e) {

                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }

                $error = $e->getMessage();
            }
        }
    }

    // Refresh existing application status
    $checkStmt->execute([$vacancyId, $applicantId]);
    $existingApplication = $checkStmt->fetch();
}

$pageTitle = 'Apply for Vacancy';
$pageSubtitle = 'Submit your job application';

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<div class="dashboard-section">

    <div class="card">

        <div class="section-header">
            <div>
                <h3>Job Application Form</h3>
                <p>Complete the following details to apply for this vacancy.</p>
            </div>
        </div>

        <?php if ($error !== ''): ?>
            <div class="alert alert-danger">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <?php if ($existingApplication): ?>

            <div class="alert alert-success">
                You have already submitted an application for this vacancy.
            </div>

            <a href="my_applications.php" class="btn btn-primary">
                View My Applications
            </a>

        <?php else: ?>

            <form method="POST" action="">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?php echo htmlspecialchars(
                        $_SESSION['application_csrf_token']
                    ); ?>"
                >

                <h3>Vacancy Information</h3>

                <div class="form-group">
                    <label>Job Title</label>
                    <input
                        type="text"
                        class="form-control"
                        value="<?php echo htmlspecialchars($vacancy['job_title']); ?>"
                        readonly
                    >
                </div>

                <div class="form-group">
                    <label>Department</label>
                    <input
                        type="text"
                        class="form-control"
                        value="<?php echo htmlspecialchars($vacancy['department']); ?>"
                        readonly
                    >
                </div>

                <hr>

                <h3>Applicant Information</h3>

                <div class="form-group">
                    <label>Full Name</label>
                    <input
                        type="text"
                        class="form-control"
                        value="<?php echo htmlspecialchars($applicant['full_name']); ?>"
                        readonly
                    >
                </div>

                <div class="form-group">
                    <label>Email Address</label>
                    <input
                        type="email"
                        class="form-control"
                        value="<?php echo htmlspecialchars($applicant['email']); ?>"
                        readonly
                    >
                </div>

                <div class="form-group">
                    <label>Cover Letter <span>*</span></label>

                    <textarea
                        name="cover_letter"
                        class="form-control"
                        rows="7"
                        placeholder="Explain why you are interested in this position and why you are suitable for it..."
                        required
                    ></textarea>
                </div>

                <div class="quick-actions">

                    <button
                        type="submit"
                        class="btn btn-primary"
                    >
                        Submit Application
                    </button>

                    <a
                        href="view_vacancy.php?id=<?php echo (int) $vacancyId; ?>"
                        class="btn btn-secondary"
                    >
                        Cancel
                    </a>

                </div>

            </form>

        <?php endif; ?>

    </div>

</div>

<?php include '../includes/footer.php'; ?>
