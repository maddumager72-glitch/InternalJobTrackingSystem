
<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'recruitment') {
    header("Location: ../login.php");
    exit();
}

require_once "../config/database.php";

$pageTitle = "Manage Interviews";
$pageSubtitle = "Schedule and manage applicant interviews";

$success = "";
$error = "";

$interviewStatuses = [
    'scheduled',
    'completed',
    'cancelled',
    'rescheduled'
];

$interviewTypes = ['physical', 'online'];

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        $error = "Invalid request. Please try again.";
    } else {

        $action = $_POST['action'] ?? '';

        if ($action === 'save_interview') {

            $interviewId = (int)($_POST['interview_id'] ?? 0);
            $applicationId = (int)($_POST['application_id'] ?? 0);
            $date = $_POST['interview_date'] ?? '';
            $time = $_POST['interview_time'] ?? '';
            $location = trim($_POST['location'] ?? '');
            $type = $_POST['interview_type'] ?? 'physical';
            $status = $_POST['status'] ?? 'scheduled';

            if ($applicationId <= 0 || $date === '' || $time === '') {
                $error = "Please complete all required interview fields.";
            } elseif (!in_array($type, $interviewTypes, true)) {
                $error = "Invalid interview type.";
            } elseif (!in_array($status, $interviewStatuses, true)) {
                $error = "Invalid interview status.";
            } else {

                // Get applicant and vacancy information
                $checkApplication = $pdo->prepare("
                    SELECT
                        a.application_id,
                        a.applicant_id,
                        u.full_name,
                        v.job_title
                    FROM applications a
                    INNER JOIN users u ON a.applicant_id = u.user_id
                    INNER JOIN vacancies v ON a.vacancy_id = v.vacancy_id
                    WHERE a.application_id = ?
                ");

                $checkApplication->execute([$applicationId]);
                $application = $checkApplication->fetch();

                if (!$application) {
                    $error = "The selected application does not exist.";
                } else {

                    try {

                        $pdo->beginTransaction();

                        $oldInterview = null;

                        // Get existing interview information when editing
                        if ($interviewId > 0) {

                            $oldStmt = $pdo->prepare("
                                SELECT
                                    i.*,
                                    a.applicant_id,
                                    v.job_title
                                FROM interviews i
                                INNER JOIN applications a
                                    ON i.application_id = a.application_id
                                INNER JOIN vacancies v
                                    ON a.vacancy_id = v.vacancy_id
                                WHERE i.interview_id = ?
                            ");

                            $oldStmt->execute([$interviewId]);
                            $oldInterview = $oldStmt->fetch();

                            if (!$oldInterview) {
                                throw new Exception("Interview record not found.");
                            }

                            // Update existing interview
                            $stmt = $pdo->prepare("
                                UPDATE interviews
                                SET application_id = ?,
                                    interview_date = ?,
                                    interview_time = ?,
                                    location = ?,
                                    interview_type = ?,
                                    status = ?
                                WHERE interview_id = ?
                            ");

                            $stmt->execute([
                                $applicationId,
                                $date,
                                $time,
                                $location !== '' ? $location : null,
                                $type,
                                $status,
                                $interviewId
                            ]);

                        } else {

                            // Create new interview
                            $stmt = $pdo->prepare("
                                INSERT INTO interviews
                                (
                                    application_id,
                                    interview_date,
                                    interview_time,
                                    location,
                                    interview_type,
                                    status,
                                    created_by
                                )
                                VALUES (?, ?, ?, ?, ?, ?, ?)
                            ");

                            $stmt->execute([
                                $applicationId,
                                $date,
                                $time,
                                $location !== '' ? $location : null,
                                $type,
                                $status,
                                $_SESSION['user_id']
                            ]);

                            $interviewId = (int)$pdo->lastInsertId();
                        }

                        // Determine whether a notification is required
                        $sendNotification = false;
                        $notificationTitle = "";
                        $notificationMessage = "";

                        if ($oldInterview === null) {

                            // First-time interview scheduling
                            $sendNotification = true;
                            $notificationTitle = "Interview Scheduled";

                            $notificationMessage =
                                "An interview has been scheduled for the position of " .
                                $application['job_title'] .
                                ". Interview date: " . $date .
                                ". Interview time: " .
                                date('h:i A', strtotime($time)) .
                                ". Type: " . ucfirst($type) .
                                ". Location / meeting details: " .
                                ($location !== '' ? $location : 'Not specified') .
                                ". Status: " . ucfirst($status) . ".";

                        } else {

                            // Check whether any interview details have changed
                            $statusChanged =
                                $oldInterview['status'] !== $status;

                            $detailsChanged =
                                $oldInterview['interview_date'] !== $date ||
                                $oldInterview['interview_time'] !== $time ||
                                ($oldInterview['location'] ?? '') !== $location ||
                                $oldInterview['interview_type'] !== $type;

                            $applicantChanged =
                                (int)$oldInterview['applicant_id'] !==
                                (int)$application['applicant_id'];

                            if ($statusChanged || $detailsChanged || $applicantChanged) {

                                $sendNotification = true;

                                if ($statusChanged) {

                                    $notificationTitle = "Interview Status Updated";

                                    $notificationMessage =
                                        "Your interview status for the position of " .
                                        $application['job_title'] .
                                        " has been changed to " .
                                        ucfirst($status) . ".";

                                } elseif ($detailsChanged || $applicantChanged) {

                                    $notificationTitle = "Interview Details Updated";

                                    $notificationMessage =
                                        "Your interview details for the position of " .
                                        $application['job_title'] .
                                        " have been updated.";
                                }

                                $notificationMessage .=
                                    " Interview date: " . $date .
                                    ". Interview time: " .
                                    date('h:i A', strtotime($time)) .
                                    ". Type: " . ucfirst($type) .
                                    ". Location / meeting details: " .
                                    ($location !== '' ? $location : 'Not specified') .
                                    ". Status: " . ucfirst($status) . ".";
                            }
                        }

                        // Send notification to the applicant
                        if ($sendNotification) {

                            $notificationStmt = $pdo->prepare("
                                INSERT INTO notifications
                                (
                                    user_id,
                                    title,
                                    message,
                                    notification_type
                                )
                                VALUES (?, ?, ?, ?)
                            ");

                            $notificationStmt->execute([
                                $application['applicant_id'],
                                $notificationTitle,
                                $notificationMessage,
                                'interview'
                            ]);
                        }

                        $pdo->commit();

                        if ($oldInterview === null) {
                            $_SESSION['interview_message'] =
                                "Interview scheduled successfully. Applicant notification sent.";
                        } elseif ($sendNotification) {
                            $_SESSION['interview_message'] =
                                "Interview updated successfully. Applicant notification sent.";
                        } else {
                            $_SESSION['interview_message'] =
                                "Interview updated successfully. No changes were detected.";
                        }

                        header("Location: interviews.php");
                        exit();

                    } catch (Exception $e) {

                        if ($pdo->inTransaction()) {
                            $pdo->rollBack();
                        }

                        error_log($e->getMessage());

                        $error = "Unable to save interview. Please try again.";
                    }
                }
            }
        }
    }
}

if (isset($_SESSION['interview_message'])) {
    $success = $_SESSION['interview_message'];
    unset($_SESSION['interview_message']);
}

// Get interview for editing
$editInterview = null;

if (isset($_GET['edit'])) {

    $editId = (int)$_GET['edit'];

    $stmt = $pdo->prepare("
        SELECT * FROM interviews
        WHERE interview_id = ?
    ");

    $stmt->execute([$editId]);
    $editInterview = $stmt->fetch();
}

// Get applications for interview scheduling
$stmt = $pdo->query("
    SELECT
        a.application_id,
        u.full_name,
        v.job_title,
        v.department
    FROM applications a
    INNER JOIN users u ON a.applicant_id = u.user_id
    INNER JOIN vacancies v ON a.vacancy_id = v.vacancy_id
    WHERE a.status IN ('shortlisted', 'interview_scheduled')
    ORDER BY a.application_date DESC
");

$eligibleApplications = $stmt->fetchAll();

// Get all interviews
$stmt = $pdo->query("
    SELECT
        i.interview_id,
        i.application_id,
        i.interview_date,
        i.interview_time,
        i.location,
        i.interview_type,
        i.status,
        u.full_name,
        v.job_title,
        v.department
    FROM interviews i
    INNER JOIN applications a ON i.application_id = a.application_id
    INNER JOIN users u ON a.applicant_id = u.user_id
    INNER JOIN vacancies v ON a.vacancy_id = v.vacancy_id
    ORDER BY i.interview_date DESC, i.interview_time DESC
");

$interviews = $stmt->fetchAll();

include "../includes/header.php";
include "../includes/sidebar.php";
?>

<div class="content-card">

    <h3><?php echo $editInterview ? 'Edit Interview' : 'Schedule New Interview'; ?></h3>

    <?php if ($success): ?>
        <div class="alert alert-success">
            <?php echo htmlspecialchars($success); ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <input type="hidden" name="csrf_token"
               value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">

        <input type="hidden" name="action" value="save_interview">

        <input type="hidden" name="interview_id"
               value="<?php echo htmlspecialchars($editInterview['interview_id'] ?? ''); ?>">

        <div class="form-group">
            <label>Applicant / Application *</label>

            <select name="application_id" required>
                <option value="">Select an application</option>

                <?php foreach ($eligibleApplications as $application): ?>
                    <option value="<?php echo $application['application_id']; ?>"
                        <?php echo (
                            (int)($editInterview['application_id'] ?? 0)
                            === (int)$application['application_id']
                        ) ? 'selected' : ''; ?>>

                        <?php
                        echo htmlspecialchars(
                            '#' . $application['application_id'] .
                            ' - ' . $application['full_name'] .
                            ' - ' . $application['job_title'] .
                            ' (' . $application['department'] . ')'
                        );
                        ?>

                    </option>
                <?php endforeach; ?>

                <?php if (
                    $editInterview &&
                    !in_array(
                        (int)$editInterview['application_id'],
                        array_map('intval', array_column($eligibleApplications, 'application_id')),
                        true
                    )
                ): ?>
                    <option value="<?php echo $editInterview['application_id']; ?>" selected>
                        Existing application #<?php echo $editInterview['application_id']; ?>
                    </option>
                <?php endif; ?>

            </select>
        </div>

        <div class="form-group">
            <label>Interview Date *</label>
            <input type="date" name="interview_date"
                   value="<?php echo htmlspecialchars($editInterview['interview_date'] ?? ''); ?>"
                   required>
        </div>

        <div class="form-group">
            <label>Interview Time *</label>
            <input type="time" name="interview_time"
                   value="<?php echo htmlspecialchars($editInterview['interview_time'] ?? ''); ?>"
                   required>
        </div>

        <div class="form-group">
            <label>Interview Type *</label>
            <select name="interview_type" required>
                <?php foreach ($interviewTypes as $type): ?>
                    <option value="<?php echo $type; ?>"
                        <?php echo ($editInterview['interview_type'] ?? 'physical') === $type ? 'selected' : ''; ?>>
                        <?php echo ucfirst($type); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Location / Online Meeting Details</label>
            <input type="text" name="location" maxlength="255"
                   value="<?php echo htmlspecialchars($editInterview['location'] ?? ''); ?>"
                   placeholder="Enter interview venue or online meeting link">
        </div>

        <div class="form-group">
            <label>Interview Status</label>
            <select name="status">
                <?php foreach ($interviewStatuses as $status): ?>
                    <option value="<?php echo $status; ?>"
                        <?php echo ($editInterview['status'] ?? 'scheduled') === $status ? 'selected' : ''; ?>>
                        <?php echo ucfirst($status); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">
            <?php echo $editInterview ? 'Update Interview' : 'Schedule Interview'; ?>
        </button>

        <?php if ($editInterview): ?>
            <a href="interviews.php" class="btn btn-secondary">Cancel</a>
        <?php endif; ?>

    </form>
</div>

<div class="content-card">

    <h3>Interview Schedule</h3>

    <div class="table-responsive">

        <table class="data-table">

            <thead>
                <tr>
                    <th>Interview ID</th>
                    <th>Applicant</th>
                    <th>Position</th>
                    <th>Department</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Type</th>
                    <th>Location</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

                <?php if ($interviews): ?>

                    <?php foreach ($interviews as $interview): ?>

                        <tr>
                            <td><?php echo $interview['interview_id']; ?></td>

                            <td><?php echo htmlspecialchars($interview['full_name']); ?></td>

                            <td><?php echo htmlspecialchars($interview['job_title']); ?></td>

                            <td><?php echo htmlspecialchars($interview['department']); ?></td>

                            <td><?php echo htmlspecialchars($interview['interview_date']); ?></td>

                            <td>
                                <?php echo date('h:i A', strtotime($interview['interview_time'])); ?>
                            </td>

                            <td><?php echo htmlspecialchars(ucfirst($interview['interview_type'])); ?></td>

                            <td><?php echo htmlspecialchars($interview['location'] ?? '-'); ?></td>

                            <td><?php echo htmlspecialchars(ucfirst($interview['status'])); ?></td>

                            <td>
                                <a href="interviews.php?edit=<?php echo $interview['interview_id']; ?>"
                                   class="btn btn-primary">
                                    Edit
                                </a>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="10">No interviews scheduled.</td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>
</div>

<?php include "../includes/footer.php"; ?>
