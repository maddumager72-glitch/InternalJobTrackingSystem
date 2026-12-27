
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

// Fetch existing interview
$stmt = $pdo->prepare("
    SELECT *
    FROM interviews
    WHERE interview_id = :interview_id
");
$stmt->execute(['interview_id' => $interviewId]);
$interview = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$interview) {
    header("Location: interviews.php");
    exit();
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $interviewDate = $_POST['interview_date'] ?? '';
    $interviewTime = $_POST['interview_time'] ?? '';
    $location = trim($_POST['location'] ?? '');
    $interviewType = $_POST['interview_type'] ?? '';
    $status = $_POST['status'] ?? '';

    if (empty($interviewDate)) {
        $errors[] = "Please select an interview date.";
    }

    if (empty($interviewTime)) {
        $errors[] = "Please select an interview time.";
    }

    if (!in_array($interviewType, ['physical', 'online'], true)) {
        $errors[] = "Invalid interview type.";
    }

    if (!in_array($status, ['scheduled', 'completed', 'cancelled', 'rescheduled'], true)) {
        $errors[] = "Invalid interview status.";
    }

    if (empty($location)) {
        $errors[] = "Please enter the interview location or meeting link.";
    }

    if (empty($errors)) {
        $update = $pdo->prepare("
            UPDATE interviews
            SET interview_date = :interview_date,
                interview_time = :interview_time,
                location = :location,
                interview_type = :interview_type,
                status = :status
            WHERE interview_id = :interview_id
        ");

        $update->execute([
            'interview_date' => $interviewDate,
            'interview_time' => $interviewTime,
            'location' => $location,
            'interview_type' => $interviewType,
            'status' => $status,
            'interview_id' => $interviewId
        ]);

        header("Location: interviews.php");
        exit();
    }
}

$pageTitle = "Edit Interview";
$pageSubtitle = "Update interview information";

require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<div class="dashboard-section">

    <div class="section-header">
        <div>
            <h2>Edit Interview</h2>
            <p>Update the interview details and status.</p>
        </div>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $error): ?>
                <p><?php echo htmlspecialchars($error); ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="form-container">

        <form method="POST">

            <div class="form-group">
                <label>Interview ID</label>
                <input type="text"
                       value="<?php echo htmlspecialchars($interview['interview_id']); ?>"
                       disabled>
            </div>

            <div class="form-group">
                <label for="interview_date">Interview Date</label>
                <input type="date"
                       id="interview_date"
                       name="interview_date"
                       value="<?php echo htmlspecialchars($_POST['interview_date'] ?? $interview['interview_date']); ?>"
                       required>
            </div>

            <div class="form-group">
                <label for="interview_time">Interview Time</label>
                <input type="time"
                       id="interview_time"
                       name="interview_time"
                       value="<?php echo htmlspecialchars($_POST['interview_time'] ?? $interview['interview_time']); ?>"
                       required>
            </div>

            <div class="form-group">
                <label for="interview_type">Interview Type</label>
                <select name="interview_type" id="interview_type" required>
                    <option value="physical"
                        <?php echo (($_POST['interview_type'] ?? $interview['interview_type']) === 'physical') ? 'selected' : ''; ?>>
                        Physical
                    </option>
                    <option value="online"
                        <?php echo (($_POST['interview_type'] ?? $interview['interview_type']) === 'online') ? 'selected' : ''; ?>>
                        Online
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label for="location">Location / Meeting Link</label>
                <input type="text"
                       id="location"
                       name="location"
                       value="<?php echo htmlspecialchars($_POST['location'] ?? $interview['location'] ?? ''); ?>"
                       required>
            </div>

            <div class="form-group">
                <label for="status">Interview Status</label>
                <select name="status" id="status" required>
                    <?php
                    $statuses = [
                        'scheduled' => 'Scheduled',
                        'completed' => 'Completed',
                        'cancelled' => 'Cancelled',
                        'rescheduled' => 'Rescheduled'
                    ];

                    $selectedStatus = $_POST['status'] ?? $interview['status'];

                    foreach ($statuses as $value => $label):
                    ?>
                        <option value="<?php echo $value; ?>"
                            <?php echo ($selectedStatus === $value) ? 'selected' : ''; ?>>
                            <?php echo $label; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    Save Changes
                </button>

                <a href="interviews.php" class="btn btn-secondary">
                    Cancel
                </a>
            </div>

        </form>

    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
