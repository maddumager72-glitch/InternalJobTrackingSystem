
<?php
require_once '../config/auth.php';
require_once '../config/database.php';

// Admin access only
if (
    !isset($_SESSION['user_id']) ||
    $_SESSION['role'] !== 'admin'
) {
    header('Location: ../login.php');
    exit;
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$errors = [];

$jobTitle = '';
$department = '';
$description = '';
$qualifications = '';
$requirements = '';
$positions = 1;
$openingDate = '';
$closingDate = '';
$status = 'draft';

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'], $token)) {
        $errors[] = 'Invalid request. Please try again.';
    } else {

        $jobTitle = trim($_POST['job_title'] ?? '');
        $department = trim($_POST['department'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $qualifications = trim($_POST['qualifications'] ?? '');
        $requirements = trim($_POST['requirements'] ?? '');
        $positions = filter_var(
            $_POST['number_of_positions'] ?? '',
            FILTER_VALIDATE_INT
        );
        $openingDate = $_POST['opening_date'] ?? '';
        $closingDate = $_POST['closing_date'] ?? '';
        $status = $_POST['status'] ?? 'draft';

        // Validation
        if ($jobTitle === '' || mb_strlen($jobTitle) > 200) {
            $errors[] = 'Enter a job title (maximum 200 characters).';
        }

        if ($department === '' || mb_strlen($department) > 150) {
            $errors[] = 'Enter a department (maximum 150 characters).';
        }

        if ($description === '') {
            $errors[] = 'Enter the vacancy description.';
        }

        if ($qualifications === '') {
            $errors[] = 'Enter the required qualifications.';
        }

        if ($positions === false || $positions < 1) {
            $errors[] = 'Number of positions must be at least 1.';
        }

        $validOpeningDate = DateTime::createFromFormat('Y-m-d', $openingDate);
        $validClosingDate = DateTime::createFromFormat('Y-m-d', $closingDate);

        if (!$validOpeningDate || $validOpeningDate->format('Y-m-d') !== $openingDate) {
            $errors[] = 'Enter a valid opening date.';
        }

        if (!$validClosingDate || $validClosingDate->format('Y-m-d') !== $closingDate) {
            $errors[] = 'Enter a valid closing date.';
        }

        if (
            $validOpeningDate &&
            $validClosingDate &&
            $validClosingDate < $validOpeningDate
        ) {
            $errors[] = 'Closing date cannot be earlier than opening date.';
        }

        if (!in_array($status, ['draft', 'published'], true)) {
            $errors[] = 'Select a valid vacancy status.';
        }

        // Save vacancy
        if (empty($errors)) {

            $stmt = $pdo->prepare(
                "INSERT INTO vacancies (
                    job_title,
                    department,
                    description,
                    qualifications,
                    requirements,
                    number_of_positions,
                    opening_date,
                    closing_date,
                    status,
                    created_by
                ) VALUES (
                    :job_title,
                    :department,
                    :description,
                    :qualifications,
                    :requirements,
                    :positions,
                    :opening_date,
                    :closing_date,
                    :status,
                    :created_by
                )"
            );

            $stmt->execute([
                ':job_title' => $jobTitle,
                ':department' => $department,
                ':description' => $description,
                ':qualifications' => $qualifications,
                ':requirements' => $requirements !== '' ? $requirements : null,
                ':positions' => $positions,
                ':opening_date' => $openingDate,
                ':closing_date' => $closingDate,
                ':status' => $status,
                ':created_by' => $_SESSION['user_id']
            ]);

            header('Location: vacancies.php?created=1');
            exit;
        }
    }
}

$pageTitle = 'Create New Vacancy';
$pageSubtitle = 'Add a new job vacancy to the recruitment system';

require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<div class="dashboard-section">

    <div class="section-header">
        <div>
            <h2>Vacancy Information</h2>
            <p>Enter the details of the new job vacancy.</p>
        </div>

        <a href="vacancies.php" class="btn btn-secondary">
            Back to Vacancies
        </a>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?php echo htmlspecialchars($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="add_vacancy.php">

        <input type="hidden" name="csrf_token"
               value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">

        <div class="form-group">
            <label>Job Title *</label>
            <input type="text" name="job_title" maxlength="200"
                   value="<?php echo htmlspecialchars($jobTitle); ?>" required>
        </div>

        <div class="form-group">
            <label>Department *</label>
            <input type="text" name="department" maxlength="150"
                   value="<?php echo htmlspecialchars($department); ?>" required>
        </div>

        <div class="form-group">
            <label>Job Description *</label>
            <textarea name="description" rows="5" required><?php echo htmlspecialchars($description); ?></textarea>
        </div>

        <div class="form-group">
            <label>Required Qualifications *</label>
            <textarea name="qualifications" rows="5" required><?php echo htmlspecialchars($qualifications); ?></textarea>
        </div>

        <div class="form-group">
            <label>Additional Requirements</label>
            <textarea name="requirements" rows="4"><?php echo htmlspecialchars($requirements); ?></textarea>
        </div>

        <div class="form-group">
            <label>Number of Positions *</label>
            <input type="number" name="number_of_positions"
                   min="1" value="<?php echo htmlspecialchars((string)$positions); ?>" required>
        </div>

        <div class="form-group">
            <label>Opening Date *</label>
            <input type="date" name="opening_date"
                   value="<?php echo htmlspecialchars($openingDate); ?>" required>
        </div>

        <div class="form-group">
            <label>Closing Date *</label>
            <input type="date" name="closing_date"
                   value="<?php echo htmlspecialchars($closingDate); ?>" required>
        </div>

        <div class="form-group">
            <label>Vacancy Status *</label>
            <select name="status" required>
                <option value="draft" <?php echo $status === 'draft' ? 'selected' : ''; ?>>
                    Draft
                </option>

                <option value="published" <?php echo $status === 'published' ? 'selected' : ''; ?>>
                    Published
                </option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">
            Save Vacancy
        </button>

        <a href="vacancies.php" class="btn btn-secondary">
            Cancel
        </a>

    </form>

</div>

<?php require_once '../includes/footer.php'; ?>
