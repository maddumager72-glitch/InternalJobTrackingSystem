
<?php
session_start();

require_once '../config/database.php';

// Admin access validation
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$pageTitle = "Schedule Interview";
$pageSubtitle = "Schedule an interview for an applicant";

$errors = [];

$applicationId = '';
$interviewDate = '';
$interviewTime = '';
$interviewType = 'physical';
$location = '';

// Retrieve applications eligible for interviews
$stmt = $pdo->prepare("
    SELECT
        a.application_id,
        u.full_name,
        v.job_title
    FROM applications a
    INNER JOIN users u ON a.applicant_id = u.user_id
    INNER JOIN vacancies v ON a.vacancy_id = v.vacancy_id
    WHERE a.status = 'shortlisted'
    ORDER BY a.application_date DESC
");

$stmt->execute();
$applications = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $applicationId = filter_input(
        INPUT_POST,
        'application_id',
        FILTER_VALIDATE_INT
    );

    $interviewDate = $_POST['interview_date'] ?? '';
    $interviewTime = $_POST['interview_time'] ?? '';
    $interviewType = $_POST['interview_type'] ?? 'physical';
    $location = trim($_POST['location'] ?? '');

    // Validation
    if (!$applicationId) {
        $errors[] = "Please select an applicant.";
    }

    if (!$interviewDate) {
        $errors[] = "Please select an interview date.";
    } elseif ($interviewDate < date('Y-m-d')) {
        $errors[] = "Interview date cannot be in the past.";
    }

    if (!$interviewTime) {
        $errors[] = "Please select an interview time.";
    }

    if (!in_array($interviewType, ['physical', 'online'], true)) {
        $errors[] = "Invalid interview type.";
    }

    if ($location === '') {
        $errors[] = "Please enter the interview location or meeting link.";
    }

    // Verify selected application
    if ($applicationId) {
        $check = $pdo->prepare("
            SELECT application_id
            FROM applications
            WHERE application_id = :application_id
              AND status = 'shortlisted'
        ");

        $check->execute([
            ':application_id' => $applicationId
        ]);

        if (!$check->fetch()) {
            $errors[] = "The selected application is not available for interview scheduling.";
        }
    }

    // Save interview
    if (empty($errors)) {

        $stmt = $pdo->prepare("
            INSERT INTO interviews (
                application_id,
                interview_date,
                interview_time,
                location,
                interview_type,
                status,
                created_by
            ) VALUES (
                :application_id,
                :interview_date,
                :interview_time,
                :location,
                :interview_type,
                'scheduled',
                :created_by
            )
        ");

        $stmt->execute([
            ':application_id' => $applicationId,
            ':interview_date' => $interviewDate,
            ':interview_time' => $interviewTime,
            ':location' => $location,
            ':interview_type' => $interviewType,
            ':created_by' => $_SESSION['user_id']
        ]);

        $_SESSION['success_message'] = "Interview scheduled successfully.";

        header("Location: interviews.php");
        exit();
    }
}

require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<div class="dashboard-section">

    <div class="section-header">
        <h2>Schedule New Interview</h2>

        <a href="interviews.php" class="btn btn-secondary">
            Back to Interviews
        </a>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $error): ?>
                <p><?php echo htmlspecialchars($error); ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="dashboard-section">

        <form method="POST">

            <div class="form-group">
                <label>Select Applicant / Application</label>

                <select name="application_id" required>
                    <option value="">-- Select Applicant --</option>

                    <?php foreach ($applications as $app): ?>
                        <option
                            value="<?php echo (int)$app['application_id']; ?>"
                            <?php echo (string)$applicationId === (string)$app['application_id'] ? 'selected' : ''; ?>
                        >
                            <?php echo htmlspecialchars(
                                $app['full_name'] . ' - ' . $app['job_title']
                            ); ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <div class="form-group">
                <label>Interview Date</label>

                <input
                    type="date"
                    name="interview_date"
                    min="<?php echo date('Y-m-d'); ?>"
                    value="<?php echo htmlspecialchars($interviewDate); ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label>Interview Time</label>

                <input
                    type="time"
                    name="interview_time"
                    value="<?php echo htmlspecialchars($interviewTime); ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label>Interview Type</label>

                <select name="interview_type" required>
                    <option value="physical"
                        <?php echo $interviewType === 'physical' ? 'selected' : ''; ?>>
                        Physical
                    </option>

                    <option value="online"
                        <?php echo $interviewType === 'online' ? 'selected' : ''; ?>>
                        Online
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label>Location / Meeting Link</label>

                <input
                    type="text"
                    name="location"
                    value="<?php echo htmlspecialchars($location); ?>"
                    placeholder="Enter interview location or online meeting link"
                    maxlength="255"
                    required
                >
            </div>

            <div class="form-group">
                <label>Interview Status</label>

                <input type="text" value="Scheduled" disabled>
            </div>

            <button type="submit" class="btn btn-primary">
                Schedule Interview
            </button>

            <a href="interviews.php" class="btn btn-secondary">
                Cancel
            </a>

        </form>

    </div>

</div>

<?php require_once '../includes/footer.php'; ?>
