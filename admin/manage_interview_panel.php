
<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$interviewId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$interviewId) {
    header("Location: interviews.php");
    exit();
}

// Fetch interview information
$stmt = $pdo->prepare("
    SELECT i.interview_id, i.interview_date, i.interview_time,
           i.status, u.full_name, v.job_title
    FROM interviews i
    INNER JOIN applications a ON i.application_id = a.application_id
    INNER JOIN users u ON a.applicant_id = u.user_id
    INNER JOIN vacancies v ON a.vacancy_id = v.vacancy_id
    WHERE i.interview_id = :interview_id
");
$stmt->execute(['interview_id' => $interviewId]);
$interview = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$interview) {
    header("Location: interviews.php");
    exit();
}

$message = '';
$error = '';

// Assign interviewer
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['assign'])) {

    $panelMemberId = filter_input(INPUT_POST, 'panel_member_id', FILTER_VALIDATE_INT);

    if (!$panelMemberId) {
        $error = "Please select an interviewer.";
    } else {
        // Confirm the selected user is an active interviewer
        $check = $pdo->prepare("
            SELECT user_id
            FROM users
            WHERE user_id = :user_id
              AND role = 'interviewer'
              AND account_status = 'active'
        ");
        $check->execute(['user_id' => $panelMemberId]);

        if (!$check->fetch()) {
            $error = "Selected user is not an active interviewer.";
        } else {
            // Check for an existing assignment
            $check = $pdo->prepare("
                SELECT panel_assignment_id
                FROM interview_panel_members
                WHERE interview_id = :interview_id
                  AND panel_member_id = :panel_member_id
            ");
            $check->execute([
                'interview_id' => $interviewId,
                'panel_member_id' => $panelMemberId
            ]);

            if ($check->fetch()) {
                $error = "This interviewer is already assigned.";
            } else {
                $insert = $pdo->prepare("
                    INSERT INTO interview_panel_members
                        (interview_id, panel_member_id)
                    VALUES
                        (:interview_id, :panel_member_id)
                ");
                $insert->execute([
                    'interview_id' => $interviewId,
                    'panel_member_id' => $panelMemberId
                ]);

                header("Location: manage_interview_panel.php?id=" . $interviewId . "&message=assigned");
                exit();
            }
        }
    }
}

// Remove interviewer
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove'])) {

    $assignmentId = filter_input(INPUT_POST, 'assignment_id', FILTER_VALIDATE_INT);

    if ($assignmentId) {
        $delete = $pdo->prepare("
            DELETE FROM interview_panel_members
            WHERE panel_assignment_id = :assignment_id
              AND interview_id = :interview_id
        ");
        $delete->execute([
            'assignment_id' => $assignmentId,
            'interview_id' => $interviewId
        ]);

        header("Location: manage_interview_panel.php?id=" . $interviewId . "&message=removed");
        exit();
    }
}

// Display messages
if (isset($_GET['message'])) {
    if ($_GET['message'] === 'assigned') {
        $message = "Interviewer assigned successfully.";
    } elseif ($_GET['message'] === 'removed') {
        $message = "Interviewer removed successfully.";
    }
}

// Get active interviewers
$stmt = $pdo->prepare("
    SELECT user_id, full_name, employee_id, email, department
    FROM users
    WHERE role = 'interviewer'
      AND account_status = 'active'
    ORDER BY full_name ASC
");
$stmt->execute();
$interviewers = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get assigned panel members
$stmt = $pdo->prepare("
    SELECT ipm.panel_assignment_id, ipm.assigned_at,
           u.full_name, u.employee_id, u.email, u.department
    FROM interview_panel_members ipm
    INNER JOIN users u ON ipm.panel_member_id = u.user_id
    WHERE ipm.interview_id = :interview_id
    ORDER BY u.full_name ASC
");
$stmt->execute(['interview_id' => $interviewId]);
$assignedMembers = $stmt->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = "Interview Panel Management";
$pageSubtitle = "Assign and manage interview panel members";

require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<div class="dashboard-section">

    <div class="section-header">
        <div>
            <h2>Interview Panel Management</h2>
            <p>Manage interview panel members for this interview.</p>
        </div>
    </div>

    <div class="form-container">
        <h3>Interview Information</h3>

        <p><strong>Interview ID:</strong>
            <?php echo htmlspecialchars($interview['interview_id']); ?>
        </p>

        <p><strong>Applicant:</strong>
            <?php echo htmlspecialchars($interview['full_name']); ?>
        </p>

        <p><strong>Position:</strong>
            <?php echo htmlspecialchars($interview['job_title']); ?>
        </p>

        <p><strong>Date:</strong>
            <?php echo htmlspecialchars($interview['interview_date']); ?>
        </p>

        <p><strong>Time:</strong>
            <?php echo htmlspecialchars($interview['interview_time']); ?>
        </p>

        <p><strong>Status:</strong>
            <?php echo htmlspecialchars(ucfirst($interview['status'])); ?>
        </p>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-success">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <div class="form-container">
        <h3>Assign Interviewer</h3>

        <form method="POST">

            <div class="form-group">
                <label for="panel_member_id">Select Interviewer</label>

                <select name="panel_member_id" id="panel_member_id" required>
                    <option value="">-- Select Interviewer --</option>

                    <?php foreach ($interviewers as $person): ?>
                        <option value="<?php echo $person['user_id']; ?>">
                            <?php
                            echo htmlspecialchars(
                                $person['full_name'] .
                                ' (' . $person['employee_id'] . ')'
                            );
                            ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" name="assign" class="btn btn-primary">
                Assign Interviewer
            </button>

        </form>
    </div>

    <div class="dashboard-section">
        <h3>Assigned Panel Members</h3>

        <table class="data-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Employee ID</th>
                    <th>Email</th>
                    <th>Department</th>
                    <th>Assigned Date</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                <?php if (count($assignedMembers) > 0): ?>

                    <?php foreach ($assignedMembers as $member): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($member['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($member['employee_id'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($member['email']); ?></td>
                            <td><?php echo htmlspecialchars($member['department'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($member['assigned_at']); ?></td>

                            <td>
                                <form method="POST"
                                      onsubmit="return confirm('Remove this interviewer from the panel?');">

                                    <input type="hidden"
                                           name="assignment_id"
                                           value="<?php echo $member['panel_assignment_id']; ?>">

                                    <button type="submit"
                                            name="remove"
                                            class="btn btn-danger">
                                        Remove
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="6">No panel members assigned yet.</td>
                    </tr>

                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="form-actions">
        <a href="interviews.php" class="btn btn-secondary">
            Back to Interviews
        </a>
    </div>

</div>

<?php require_once '../includes/footer.php'; ?>
