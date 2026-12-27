
<?php
require_once '../config/auth.php';
require_once '../config/database.php';

// Admin access control
if (
    !isset($_SESSION['user_id']) ||
    $_SESSION['role'] !== 'admin'
) {
    header('Location: ../login.php');
    exit;
}

// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Get vacancy ID
$vacancyId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$vacancyId) {
    header('Location: vacancies.php');
    exit;
}

// Load existing vacancy details
$stmt = $pdo->prepare(
    "SELECT * FROM vacancies WHERE vacancy_id = :id"
);
$stmt->execute([':id' => $vacancyId]);

$vacancy = $stmt->fetch();

if (!$vacancy) {
    header('Location: vacancies.php');
    exit;
}

// Initialize form values
$jobTitle = $vacancy['job_title'];
$department = $vacancy['department'];
$description = $vacancy['description'];
$qualifications = $vacancy['qualifications'];
$requirements = $vacancy['requirements'] ?? '';
$positions = $vacancy['number_of_positions'];
$openingDate = $vacancy['opening_date'];
$closingDate = $vacancy['closing_date'];
$status = $vacancy['status'];

$errors = [];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'], $token)) {
        $errors[] = 'Invalid request. Please try again.';
    } else {

        // Collect submitted values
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
        $status = $_POST['status'] ?? '';

        // Validate job title
        if ($jobTitle === '' || mb_strlen($jobTitle) > 200) {
            $errors[] = 'Enter a valid job title (maximum 200 characters).';
        }

        // Validate department
        if ($department === '' || mb_strlen($department) > 150) {
            $errors[] = 'Enter a valid department (maximum 150 characters).';
        }

        // Validate description
        if ($description === '') {
            $errors[] = 'Job description is required.';
        }

        // Validate qualifications
        if ($qualifications === '') {
            $errors[] = 'Qualifications are required.';
        }

        // Validate number of positions
        if ($positions === false || $positions < 1) {
            $errors[] = 'Number of positions must be at least 1.';
        }

        // Validate dates
        $validOpeningDate = DateTime::createFromFormat('!Y-m-d', $openingDate);
        $validClosingDate = DateTime::createFromFormat('!Y-m-d', $closingDate);

        if (
            !$validOpeningDate ||
            $validOpeningDate->format('Y-m-d') !== $openingDate
        ) {
            $errors[] = 'Enter a valid opening date.';
        }

        if (
            !$validClosingDate ||
            $validClosingDate->format('Y-m-d') !== $closingDate
        ) {
            $errors[] = 'Enter a valid closing date.';
        }

        if (
            $validOpeningDate &&
            $validClosingDate &&
            $validClosingDate < $validOpeningDate
        ) {
            $errors[] = 'Closing date cannot be earlier than opening date.';
        }

        // Validate status
        if (!in_array($status, ['draft', 'published', 'closed'], true)) {
            $errors[] = 'Select a valid vacancy status.';
        }

        // Update database
        if (empty($errors)) {

            $update = $pdo->prepare(
                "UPDATE vacancies SET
                    job_title = :job_title,
                    department = :department,
                    description = :description,
                    qualifications = :qualifications,
                    requirements = :requirements,
                    number_of_positions = :positions,
                    opening_date = :opening_date,
                    closing_date = :closing_date,
                    status = :status
                 WHERE vacancy_id = :id"
            );

            $update->execute([
                ':job_title' => $jobTitle,
                ':department' => $department,
                ':description' => $description,
                ':qualifications' => $qualifications,
                ':requirements' => $requirements !== '' ? $requirements : null,
                ':positions' => $positions,
                ':opening_date' => $openingDate,
                ':closing_date' => $closingDate,
                ':status' => $status,
                ':id' => $vacancyId
            ]);

            header('Location: vacancies.php?updated=1');
            exit;
        }
    }
}

$pageTitle = 'Edit Vacancy';
$pageSubtitle = 'Update existing job vacancy information';

require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<div class="dashboard-section">

    <div class="section-header">
        <div>
            <h2>Edit Vacancy Information</h2>
            <p>Modify the selected job vacancy details.</p>
        </div>

        <a href="vacancies.php" class="btn btn-secondary">
            Back to Vacancies
        </a>
    </div>

    <!-- Validation errors -->
    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?php echo htmlspecialchars($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <!-- Edit Vacancy Form -->
    <form method="POST" action="edit_vacancy.php?id=<?php echo (int)$vacancyId; ?>">

        <input
            type="hidden"
            name="csrf_token"
            value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>"
        >

        <div class="form-group">
            <label>Job Title *</label>
            <input type="text"
                   name="job_title"
                   maxlength="200"
                   value="<?php echo htmlspecialchars($jobTitle); ?>"
                   required>
        </div>

        <div class="form-group">
            <label>Department *</label>
            <input type="text"
                   name="department"
                   maxlength="150"
                   value="<?php echo htmlspecialchars($department); ?>"
                   required>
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
            <input type="number"
                   name="number_of_positions"
                   min="1"
                   value="<?php echo htmlspecialchars((string)$positions); ?>"
                   required>
        </div>

        <div class="form-group">
            <label>Opening Date *</label>
            <input type="date"
                   name="opening_date"
                   value="<?php echo htmlspecialchars($openingDate); ?>"
                   required>
        </div>

        <div class="form-group">
            <label>Closing Date *</label>
            <input type="date"
                   name="closing_date"
                   value="<?php echo htmlspecialchars($closingDate); ?>"
                   required>
        </div>

        <div class="form-group">
            <label>Vacancy Status *</label>

            <select name="status" required>
                <option value="draft"
                    <?php echo $status === 'draft' ? 'selected' : ''; ?>>
                    Draft
                </option>

                <option value="published"
                    <?php echo $status === 'published' ? 'selected' : ''; ?>>
                    Published
                </option>

                <option value="closed"
                    <?php echo $status === 'closed' ? 'selected' : ''; ?>>
                    Closed
                </option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">
            Update Vacancy
        </button>

        <a href="vacancies.php" class="btn btn-secondary">
            Cancel
        </a>

    </form>

</div>

<?php require_once '../includes/footer.php'; ?>
