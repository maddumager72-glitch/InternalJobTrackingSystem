
<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'interviewer') {
    header("Location: ../login.php");
    exit();
}

require_once "../config/database.php";

$pageTitle = "Interview Evaluations";
$pageSubtitle = "Evaluate applicants assigned to you";

$interviewerId = (int)$_SESSION['user_id'];

$success = "";
$error = "";

$recommendations = [
    'selected',
    'rejected',
    'further_review'
];

$selectedMode = '';
$selectedInterviewId = 0;
$selectedInterview = null;

if (isset($_GET['view'])) {
    $selectedMode = 'view';
    $selectedInterviewId = (int)$_GET['view'];
} elseif (isset($_GET['edit'])) {
    $selectedMode = 'edit';
    $selectedInterviewId = (int)$_GET['edit'];
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Handle evaluation submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $selectedMode = 'edit';
    $selectedInterviewId = (int)($_POST['interview_id'] ?? 0);

    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        $error = "Invalid request. Please try again.";
    } else {

        $interviewId = $selectedInterviewId;
        $scoreInput = trim($_POST['score'] ?? '');
        $comments = trim($_POST['comments'] ?? '');
        $recommendation = $_POST['recommendation'] ?? '';

        if ($interviewId <= 0 || $scoreInput === '') {
            $error = "Please enter a valid evaluation score.";
        } elseif (
            !is_numeric($scoreInput) ||
            (float)$scoreInput < 0 ||
            (float)$scoreInput > 100
        ) {
            $error = "Score must be between 0 and 100.";
        } elseif (!in_array($recommendation, $recommendations, true)) {
            $error = "Please select a valid recommendation.";
        } else {

            try {

                // Verify that this interview is assigned to this interviewer
                $checkStmt = $pdo->prepare("
                    SELECT
                        i.interview_id,
                        i.application_id,
                        i.status
                    FROM interview_panel_members ipm
                    INNER JOIN interviews i
                        ON ipm.interview_id = i.interview_id
                    WHERE ipm.panel_member_id = ?
                      AND i.interview_id = ?
                    LIMIT 1
                ");

                $checkStmt->execute([
                    $interviewerId,
                    $interviewId
                ]);

                $assignedInterview = $checkStmt->fetch();

                if (!$assignedInterview) {

                    $error = "You are not assigned to this interview.";

                } elseif ($assignedInterview['status'] !== 'completed') {

                    $error = "You can only evaluate completed interviews.";

                } else {

                    $pdo->beginTransaction();

                    // Check whether an evaluation already exists
                    $existingStmt = $pdo->prepare("
                        SELECT evaluation_id
                        FROM interview_evaluations
                        WHERE interview_id = ?
                          AND panel_member_id = ?
                        LIMIT 1
                        FOR UPDATE
                    ");

                    $existingStmt->execute([
                        $interviewId,
                        $interviewerId
                    ]);

                    $existingEvaluation = $existingStmt->fetch();

                    if ($existingEvaluation) {

                        // Update existing evaluation
                        $updateStmt = $pdo->prepare("
                            UPDATE interview_evaluations
                            SET score = ?,
                                comments = ?,
                                recommendation = ?,
                                evaluated_at = CURRENT_TIMESTAMP
                            WHERE evaluation_id = ?
                        ");

                        $updateStmt->execute([
                            (float)$scoreInput,
                            $comments !== '' ? $comments : null,
                            $recommendation,
                            $existingEvaluation['evaluation_id']
                        ]);

                        $message = "Evaluation updated successfully.";

                    } else {

                        // Insert new evaluation
                        $insertStmt = $pdo->prepare("
                            INSERT INTO interview_evaluations
                            (
                                interview_id,
                                panel_member_id,
                                application_id,
                                score,
                                comments,
                                recommendation
                            )
                            VALUES (?, ?, ?, ?, ?, ?)
                        ");

                        $insertStmt->execute([
                            $interviewId,
                            $interviewerId,
                            $assignedInterview['application_id'],
                            (float)$scoreInput,
                            $comments !== '' ? $comments : null,
                            $recommendation
                        ]);

                        $message = "Applicant evaluation submitted successfully.";
                    }

                    $pdo->commit();

                    $_SESSION['evaluation_message'] = $message;

                    header("Location: evaluations.php");
                    exit();
                }

            } catch (PDOException $e) {

                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }

                error_log($e->getMessage());
                $error = "Unable to save evaluation. Please try again.";

            } catch (Exception $e) {

                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }

                error_log($e->getMessage());
                $error = "An unexpected error occurred.";
            }
        }
    }
}

// Success message
if (isset($_SESSION['evaluation_message'])) {
    $success = $_SESSION['evaluation_message'];
    unset($_SESSION['evaluation_message']);
}

// Get selected interview details for View or Edit
if ($selectedInterviewId > 0) {

    $selectedStmt = $pdo->prepare("
        SELECT
            i.interview_id,
            i.application_id,
            i.interview_date,
            i.interview_time,
            i.interview_type,
            i.location,
            i.status,
            u.full_name,
            u.email,
            v.job_title,
            v.department,
            ie.evaluation_id,
            ie.score,
            ie.comments,
            ie.recommendation,
            ie.evaluated_at
        FROM interview_panel_members ipm
        INNER JOIN interviews i
            ON ipm.interview_id = i.interview_id
        INNER JOIN applications a
            ON i.application_id = a.application_id
        INNER JOIN users u
            ON a.applicant_id = u.user_id
        INNER JOIN vacancies v
            ON a.vacancy_id = v.vacancy_id
        LEFT JOIN interview_evaluations ie
            ON ie.interview_id = i.interview_id
           AND ie.panel_member_id = ipm.panel_member_id
        WHERE ipm.panel_member_id = ?
          AND i.interview_id = ?
        LIMIT 1
    ");

    $selectedStmt->execute([
        $interviewerId,
        $selectedInterviewId
    ]);

    $selectedInterview = $selectedStmt->fetch();

    if (!$selectedInterview) {

        $error = "Interview not found or you are not assigned to it.";
        $selectedMode = '';

    } elseif ($selectedMode === 'view' && !$selectedInterview['evaluation_id']) {

        $error = "No evaluation has been submitted for this interview.";
        $selectedMode = '';

    } elseif ($selectedMode === 'edit' && $selectedInterview['status'] !== 'completed') {

        $error = "Only completed interviews can be evaluated.";
        $selectedMode = '';
    }
}

// Get all interviews assigned to this interviewer
$listStmt = $pdo->prepare("
    SELECT
        i.interview_id,
        i.application_id,
        i.interview_date,
        i.interview_time,
        i.status,
        u.full_name,
        v.job_title,
        v.department,
        ie.evaluation_id,
        ie.score,
        ie.recommendation
    FROM interview_panel_members ipm
    INNER JOIN interviews i
        ON ipm.interview_id = i.interview_id
    INNER JOIN applications a
        ON i.application_id = a.application_id
    INNER JOIN users u
        ON a.applicant_id = u.user_id
    INNER JOIN vacancies v
        ON a.vacancy_id = v.vacancy_id
    LEFT JOIN interview_evaluations ie
        ON ie.interview_id = i.interview_id
       AND ie.panel_member_id = ipm.panel_member_id
    WHERE ipm.panel_member_id = ?
    ORDER BY i.interview_date DESC, i.interview_time DESC
");

$listStmt->execute([$interviewerId]);
$interviews = $listStmt->fetchAll();

include "../includes/header.php";
include "../includes/sidebar.php";
?>

<div class="content-card">

    <h3>Interview Evaluations</h3>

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

    <div class="table-responsive">

        <table class="data-table">

            <thead>
                <tr>
                    <th>Interview ID</th>
                    <th>Applicant</th>
                    <th>Position</th>
                    <th>Department</th>
                    <th>Interview Date</th>
                    <th>Interview Status</th>
                    <th>Evaluation Status</th>
                    <th>Score</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

                <?php if ($interviews): ?>

                    <?php foreach ($interviews as $interview): ?>

                        <tr>

                            <td>
                                <?php echo (int)$interview['interview_id']; ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($interview['full_name']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($interview['job_title']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($interview['department']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($interview['interview_date']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars(ucfirst($interview['status'])); ?>
                            </td>

                            <td>
                                <?php if ($interview['evaluation_id']): ?>
                                    Submitted
                                <?php elseif ($interview['status'] === 'completed'): ?>
                                    Pending
                                <?php else: ?>
                                    Not Available
                                <?php endif; ?>
                            </td>

                            <td>
                                <?php
                                echo $interview['score'] !== null
                                    ? htmlspecialchars($interview['score'])
                                    : '-';
                                ?>
                            </td>

                            <td>

                                <?php if ($interview['status'] === 'completed'): ?>

                                    <?php if ($interview['evaluation_id']): ?>

                                        <a href="evaluations.php?view=<?php echo $interview['interview_id']; ?>"
                                           class="btn btn-secondary">
                                            View
                                        </a>

                                        <a href="evaluations.php?edit=<?php echo $interview['interview_id']; ?>"
                                           class="btn btn-primary">
                                            Edit
                                        </a>

                                    <?php else: ?>

                                        <a href="evaluations.php?edit=<?php echo $interview['interview_id']; ?>"
                                           class="btn btn-primary">
                                            Evaluate
                                        </a>

                                    <?php endif; ?>

                                <?php else: ?>

                                    <span>Awaiting completion</span>

                                <?php endif; ?>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="9">
                            No interviews have been assigned to you.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>
</div>

<?php if ($selectedInterview && $selectedMode === 'view'): ?>

    <div class="content-card">

        <h3>Evaluation Details</h3>

        <p>
            <strong>Applicant:</strong>
            <?php echo htmlspecialchars($selectedInterview['full_name']); ?>
        </p>

        <p>
            <strong>Email:</strong>
            <?php echo htmlspecialchars($selectedInterview['email']); ?>
        </p>

        <p>
            <strong>Position:</strong>
            <?php echo htmlspecialchars($selectedInterview['job_title']); ?>
        </p>

        <p>
            <strong>Department:</strong>
            <?php echo htmlspecialchars($selectedInterview['department']); ?>
        </p>

        <p>
            <strong>Interview Date:</strong>
            <?php echo htmlspecialchars($selectedInterview['interview_date']); ?>
        </p>

        <p>
            <strong>Score:</strong>
            <?php echo htmlspecialchars($selectedInterview['score']); ?> / 100
        </p>

        <p>
            <strong>Recommendation:</strong>
            <?php echo htmlspecialchars(
                ucwords(str_replace('_', ' ', $selectedInterview['recommendation']))
            ); ?>
        </p>

        <p>
            <strong>Comments:</strong>
            <?php echo nl2br(htmlspecialchars($selectedInterview['comments'] ?? 'No comments')); ?>
        </p>

        <p>
            <strong>Evaluated At:</strong>
            <?php echo htmlspecialchars($selectedInterview['evaluated_at']); ?>
        </p>

        <a href="evaluations.php?edit=<?php echo $selectedInterview['interview_id']; ?>"
           class="btn btn-primary">
            Edit Evaluation
        </a>

        <a href="evaluations.php" class="btn btn-secondary">
            Back
        </a>

    </div>

<?php elseif ($selectedInterview && $selectedMode === 'edit'): ?>

    <div class="content-card">

        <h3>
            <?php echo $selectedInterview['evaluation_id']
                ? 'Edit Applicant Evaluation'
                : 'Submit Applicant Evaluation'; ?>
        </h3>

        <p>
            <strong>Applicant:</strong>
            <?php echo htmlspecialchars($selectedInterview['full_name']); ?>
        </p>

        <p>
            <strong>Position:</strong>
            <?php echo htmlspecialchars($selectedInterview['job_title']); ?>
        </p>

        <p>
            <strong>Department:</strong>
            <?php echo htmlspecialchars($selectedInterview['department']); ?>
        </p>

        <p>
            <strong>Interview Date:</strong>
            <?php echo htmlspecialchars($selectedInterview['interview_date']); ?>
        </p>

        <form method="POST">

            <input type="hidden" name="csrf_token"
                   value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">

            <input type="hidden" name="interview_id"
                   value="<?php echo (int)$selectedInterview['interview_id']; ?>">

            <div class="form-group">

                <label>Evaluation Score (0–100) *</label>

                <input
                    type="number"
                    name="score"
                    min="0"
                    max="100"
                    step="0.01"
                    required
                    value="<?php
                        echo htmlspecialchars(
                            $selectedInterview['score'] ?? ''
                        );
                    ?>"
                    placeholder="Enter score"
                >

            </div>

            <div class="form-group">

                <label>Comments</label>

                <textarea
                    name="comments"
                    rows="5"
                    placeholder="Enter interview evaluation comments"
                ><?php echo htmlspecialchars($selectedInterview['comments'] ?? ''); ?></textarea>

            </div>

            <div class="form-group">

                <label>Recommendation *</label>

                <select name="recommendation" required>

                    <option value="">Select recommendation</option>

                    <option value="selected"
                        <?php echo ($selectedInterview['recommendation'] ?? '') === 'selected' ? 'selected' : ''; ?>>
                        Selected
                    </option>

                    <option value="rejected"
                        <?php echo ($selectedInterview['recommendation'] ?? '') === 'rejected' ? 'selected' : ''; ?>>
                        Rejected
                    </option>

                    <option value="further_review"
                        <?php echo ($selectedInterview['recommendation'] ?? 'further_review') === 'further_review' ? 'selected' : ''; ?>>
                        Further Review
                    </option>

                </select>

            </div>

            <button type="submit" class="btn btn-primary">
                <?php echo $selectedInterview['evaluation_id']
                    ? 'Update Evaluation'
                    : 'Submit Evaluation'; ?>
            </button>

            <a href="evaluations.php" class="btn btn-secondary">
                Cancel
            </a>

        </form>

    </div>

<?php endif; ?>

<?php include "../includes/footer.php"; ?>
