
<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'recruitment') {
    header("Location: ../login.php");
    exit();
}

require_once "../config/database.php";

$pageTitle = "Assign Interview Panel";
$pageSubtitle = "Assign interviewers to scheduled interviews";

$success = "";
$error = "";

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Handle panel assignment
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        $error = "Invalid request. Please try again.";
    } else {

        $interviewId = (int)($_POST['interview_id'] ?? 0);
        $interviewerIds = $_POST['interviewer_ids'] ?? [];

        if ($interviewId <= 0) {
            $error = "Please select an interview.";
        } elseif (!is_array($interviewerIds) || empty($interviewerIds)) {
            $error = "Please select at least one interviewer.";
        } else {

            // Clean and validate selected user IDs
            $interviewerIds = array_values(array_unique(array_filter(
                array_map('intval', $interviewerIds),
                function ($id) {
                    return $id > 0;
                }
            )));

            try {

                $pdo->beginTransaction();

                // Check whether interview exists
                $interviewStmt = $pdo->prepare("
                    SELECT interview_id, status
                    FROM interviews
                    WHERE interview_id = ?
                    FOR UPDATE
                ");

                $interviewStmt->execute([$interviewId]);
                $interview = $interviewStmt->fetch();

                if (!$interview) {
                    throw new Exception("Selected interview does not exist.");
                }

                if (in_array($interview['status'], ['completed', 'cancelled'], true)) {
                    throw new Exception(
                        "You cannot assign interviewers to a completed or cancelled interview."
                    );
                }

                // Validate every selected user has interviewer role and active account
                $userCheck = $pdo->prepare("
                    SELECT user_id
                    FROM users
                    WHERE user_id = ?
                      AND role = 'interviewer'
                      AND account_status = 'active'
                ");

                foreach ($interviewerIds as $userId) {
                    $userCheck->execute([$userId]);

                    if (!$userCheck->fetch()) {
                        throw new Exception(
                            "One or more selected users are not active interviewers."
                        );
                    }
                }

                // Add assignments without creating duplicates
                $insertStmt = $pdo->prepare("
                    INSERT INTO interview_panel_members
                    (interview_id, panel_member_id)
                    SELECT ?, ?
                    WHERE NOT EXISTS (
                        SELECT 1
                        FROM interview_panel_members
                        WHERE interview_id = ?
                          AND panel_member_id = ?
                    )
                ");

                foreach ($interviewerIds as $userId) {
                    $insertStmt->execute([
                        $interviewId,
                        $userId,
                        $interviewId,
                        $userId
                    ]);
                }

                $pdo->commit();

                $_SESSION['panel_message'] =
                    "Interview panel members assigned successfully.";

                header("Location: assign_interview_panel.php");
                exit();

            } catch (Exception $e) {

                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }

                error_log($e->getMessage());
                $error = $e->getMessage();

            } catch (PDOException $e) {

                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }

                error_log($e->getMessage());
                $error = "Unable to assign interviewers. Please try again.";
            }
        }
    }
}

// Success message
if (isset($_SESSION['panel_message'])) {
    $success = $_SESSION['panel_message'];
    unset($_SESSION['panel_message']);
}

// Get interviews available for assignment
$stmt = $pdo->query("
    SELECT
        i.interview_id,
        i.interview_date,
        i.interview_time,
        i.status,
        u.full_name,
        v.job_title,
        v.department
    FROM interviews i
    INNER JOIN applications a ON i.application_id = a.application_id
    INNER JOIN users u ON a.applicant_id = u.user_id
    INNER JOIN vacancies v ON a.vacancy_id = v.vacancy_id
    WHERE i.status IN ('scheduled', 'rescheduled')
    ORDER BY i.interview_date ASC, i.interview_time ASC
");

$interviews = $stmt->fetchAll();

// Get active interviewers
$stmt = $pdo->query("
    SELECT user_id, full_name, email, department
    FROM users
    WHERE role = 'interviewer'
      AND account_status = 'active'
    ORDER BY full_name ASC
");

$interviewers = $stmt->fetchAll();

// Get existing panel assignments
$stmt = $pdo->query("
    SELECT
        ipm.interview_id,
        ipm.panel_member_id,
        u.full_name,
        u.email
    FROM interview_panel_members ipm
    INNER JOIN users u ON ipm.panel_member_id = u.user_id
    ORDER BY ipm.interview_id, u.full_name
");

$assignments = $stmt->fetchAll();

// Group assignments by interview
$assignedMembers = [];

foreach ($assignments as $assignment) {
    $assignedMembers[$assignment['interview_id']][] = $assignment;
}

include "../includes/header.php";
include "../includes/sidebar.php";
?>

<div class="content-card">

    <h3>Assign Interview Panel</h3>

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

    <?php if (empty($interviews)): ?>

        <p>No scheduled or rescheduled interviews are available for assignment.</p>

    <?php elseif (empty($interviewers)): ?>

        <p>No active interviewer accounts are available.</p>

    <?php else: ?>

        <form method="POST">

            <input type="hidden" name="csrf_token"
                   value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">

            <div class="form-group">

                <label>Select Interview *</label>

                <select name="interview_id" required>

                    <option value="">Select an interview</option>

                    <?php foreach ($interviews as $interview): ?>

                        <option value="<?php echo (int)$interview['interview_id']; ?>">

                            <?php
                            echo htmlspecialchars(
                                'Interview #' . $interview['interview_id'] .
                                ' - ' . $interview['full_name'] .
                                ' - ' . $interview['job_title'] .
                                ' - ' . $interview['interview_date']
                            );
                            ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <div class="form-group">

                <label>Select Interviewers *</label>

                <p>Select one or more interviewers for the panel.</p>

                <?php foreach ($interviewers as $interviewer): ?>

                    <div style="margin-bottom: 12px;">

                        <label>

                            <input
                                type="checkbox"
                                name="interviewer_ids[]"
                                value="<?php echo (int)$interviewer['user_id']; ?>"
                            >

                            <?php echo htmlspecialchars($interviewer['full_name']); ?>

                            (<?php echo htmlspecialchars($interviewer['email']); ?>)

                            <?php if (!empty($interviewer['department'])): ?>
                                - <?php echo htmlspecialchars($interviewer['department']); ?>
                            <?php endif; ?>

                        </label>

                    </div>

                <?php endforeach; ?>

            </div>

            <button type="submit" class="btn btn-primary">
                Assign Interviewers
            </button>

        </form>

    <?php endif; ?>

</div>

<div class="content-card">

    <h3>Existing Interview Panel Assignments</h3>

    <div class="table-responsive">

        <table class="data-table">

            <thead>
                <tr>
                    <th>Interview ID</th>
                    <th>Applicant</th>
                    <th>Position</th>
                    <th>Assigned Interviewers</th>
                </tr>
            </thead>

            <tbody>

                <?php if ($assignments): ?>

                    <?php
                    foreach ($interviews as $interview):
                        $interviewId = $interview['interview_id'];
                    ?>

                        <tr>

                            <td><?php echo (int)$interviewId; ?></td>

                            <td>
                                <?php echo htmlspecialchars($interview['full_name']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($interview['job_title']); ?>
                            </td>

                            <td>

                                <?php if (!empty($assignedMembers[$interviewId])): ?>

                                    <?php foreach ($assignedMembers[$interviewId] as $member): ?>

                                        <div>
                                            <?php echo htmlspecialchars($member['full_name']); ?>
                                        </div>

                                    <?php endforeach; ?>

                                <?php else: ?>

                                    Not assigned

                                <?php endif; ?>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="4">No panel assignments available.</td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<?php include "../includes/footer.php"; ?>
