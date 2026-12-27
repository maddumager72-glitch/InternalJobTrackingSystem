
<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'recruitment') {
    header("Location: ../login.php");
    exit();
}

require_once "../config/database.php";

$pageTitle = "Manage Vacancies";
$pageSubtitle = "Create and manage recruitment vacancies";

$success = "";
$error = "";

// CSRF protection
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Handle Add and Edit form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        $error = "Invalid request. Please try again.";

    } else {

        $action = $_POST['action'] ?? '';

        if ($action === 'save_vacancy') {

            $id = (int)($_POST['vacancy_id'] ?? 0);
            $jobTitle = trim($_POST['job_title'] ?? '');
            $department = trim($_POST['department'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $qualifications = trim($_POST['qualifications'] ?? '');
            $requirements = trim($_POST['requirements'] ?? '');
            $positions = (int)($_POST['number_of_positions'] ?? 1);
            $openingDate = $_POST['opening_date'] ?? '';
            $closingDate = $_POST['closing_date'] ?? '';
            $status = $_POST['status'] ?? 'draft';

            if (
                $jobTitle === '' ||
                $department === '' ||
                $description === '' ||
                $qualifications === '' ||
                $openingDate === '' ||
                $closingDate === ''
            ) {
                $error = "Please complete all required fields.";

            } elseif ($positions < 1) {
                $error = "Number of positions must be at least 1.";

            } elseif ($closingDate < $openingDate) {
                $error = "Closing date cannot be earlier than opening date.";

            } elseif (!in_array($status, ['draft', 'published', 'closed'], true)) {
                $error = "Invalid vacancy status.";

            } else {

                try {

                    if ($id > 0) {

                        // Check whether vacancy exists
                        $check = $pdo->prepare("
                            SELECT vacancy_id
                            FROM vacancies
                            WHERE vacancy_id = ?
                        ");
                        $check->execute([$id]);

                        if (!$check->fetch()) {
                            $error = "Vacancy not found.";

                        } else {

                            // Update vacancy
                            $stmt = $pdo->prepare("
                                UPDATE vacancies
                                SET job_title = ?,
                                    department = ?,
                                    description = ?,
                                    qualifications = ?,
                                    requirements = ?,
                                    number_of_positions = ?,
                                    opening_date = ?,
                                    closing_date = ?,
                                    status = ?
                                WHERE vacancy_id = ?
                            ");

                            $stmt->execute([
                                $jobTitle,
                                $department,
                                $description,
                                $qualifications,
                                $requirements ?: null,
                                $positions,
                                $openingDate,
                                $closingDate,
                                $status,
                                $id
                            ]);

                            $_SESSION['recruitment_message'] =
                                "Vacancy updated successfully.";

                            header("Location: vacancies.php");
                            exit();
                        }

                    } else {

                        // Add new vacancy
                        $stmt = $pdo->prepare("
                            INSERT INTO vacancies (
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
                            )
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                        ");

                        $stmt->execute([
                            $jobTitle,
                            $department,
                            $description,
                            $qualifications,
                            $requirements ?: null,
                            $positions,
                            $openingDate,
                            $closingDate,
                            $status,
                            $_SESSION['user_id']
                        ]);

                        $_SESSION['recruitment_message'] =
                            "Vacancy added successfully.";

                        header("Location: vacancies.php");
                        exit();
                    }

                } catch (PDOException $e) {
                    error_log($e->getMessage());
                    $error = "Unable to save vacancy. Please try again.";
                }
            }
        }
    }
}

// Display session message
if (isset($_SESSION['recruitment_message'])) {
    $success = $_SESSION['recruitment_message'];
    unset($_SESSION['recruitment_message']);
}

// Load vacancy for editing
$editVacancy = null;

if (isset($_GET['edit'])) {

    $editId = (int)$_GET['edit'];

    $stmt = $pdo->prepare("
        SELECT *
        FROM vacancies
        WHERE vacancy_id = ?
    ");

    $stmt->execute([$editId]);
    $editVacancy = $stmt->fetch();

    if (!$editVacancy) {
        $error = "Vacancy not found.";
    }
}

// Load vacancy for viewing
$viewVacancy = null;

if (isset($_GET['view'])) {

    $viewId = (int)$_GET['view'];

    $stmt = $pdo->prepare("
        SELECT *
        FROM vacancies
        WHERE vacancy_id = ?
    ");

    $stmt->execute([$viewId]);
    $viewVacancy = $stmt->fetch();

    if (!$viewVacancy) {
        $error = "Vacancy not found.";
    }
}

// Load all vacancies
$stmt = $pdo->query("
    SELECT *
    FROM vacancies
    ORDER BY created_at DESC
");

$vacancies = $stmt->fetchAll();

include "../includes/header.php";
include "../includes/sidebar.php";
?>

<!-- SUCCESS MESSAGE -->
<?php if ($success): ?>
    <div class="content-card">
        <div class="alert alert-success">
            <?php echo htmlspecialchars($success); ?>
        </div>
    </div>
<?php endif; ?>

<!-- ERROR MESSAGE -->
<?php if ($error): ?>
    <div class="content-card">
        <div class="alert alert-danger">
            <?php echo htmlspecialchars($error); ?>
        </div>
    </div>
<?php endif; ?>


<!-- VIEW VACANCY DETAILS -->
<?php if ($viewVacancy): ?>

    <div class="content-card">

        <h3>Vacancy Details</h3>

        <p>
            <strong>Vacancy ID:</strong>
            <?php echo $viewVacancy['vacancy_id']; ?>
        </p>

        <p>
            <strong>Job Title:</strong>
            <?php echo htmlspecialchars($viewVacancy['job_title']); ?>
        </p>

        <p>
            <strong>Department:</strong>
            <?php echo htmlspecialchars($viewVacancy['department']); ?>
        </p>

        <p>
            <strong>Job Description:</strong><br>
            <?php echo nl2br(htmlspecialchars($viewVacancy['description'])); ?>
        </p>

        <p>
            <strong>Qualifications:</strong><br>
            <?php echo nl2br(htmlspecialchars($viewVacancy['qualifications'])); ?>
        </p>

        <p>
            <strong>Additional Requirements:</strong><br>
            <?php
            echo nl2br(htmlspecialchars(
                $viewVacancy['requirements'] ?? 'Not specified'
            ));
            ?>
        </p>

        <p>
            <strong>Number of Positions:</strong>
            <?php echo $viewVacancy['number_of_positions']; ?>
        </p>

        <p>
            <strong>Opening Date:</strong>
            <?php echo htmlspecialchars($viewVacancy['opening_date']); ?>
        </p>

        <p>
            <strong>Closing Date:</strong>
            <?php echo htmlspecialchars($viewVacancy['closing_date']); ?>
        </p>

        <p>
            <strong>Status:</strong>
            <?php echo htmlspecialchars(ucfirst($viewVacancy['status'])); ?>
        </p>

        <a href="vacancies.php" class="btn btn-secondary">
            Back to Vacancies
        </a>

        <a href="vacancies.php?edit=<?php echo $viewVacancy['vacancy_id']; ?>"
           class="btn btn-primary">
            Edit Vacancy
        </a>

    </div>

<?php endif; ?>


<!-- ADD OR EDIT VACANCY FORM -->
<?php if (!$viewVacancy): ?>

    <div class="content-card">

        <h3>
            <?php echo $editVacancy ? 'Edit Vacancy' : 'Add New Vacancy'; ?>
        </h3>

        <form method="POST">

            <input type="hidden" name="csrf_token"
                   value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">

            <input type="hidden" name="action" value="save_vacancy">

            <input type="hidden" name="vacancy_id"
                   value="<?php echo htmlspecialchars($editVacancy['vacancy_id'] ?? ''); ?>">

            <div class="form-group">
                <label>Job Title *</label>
                <input type="text" name="job_title" maxlength="200"
                       value="<?php echo htmlspecialchars($editVacancy['job_title'] ?? ''); ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Department *</label>
                <input type="text" name="department" maxlength="150"
                       value="<?php echo htmlspecialchars($editVacancy['department'] ?? ''); ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Job Description *</label>
                <textarea name="description" rows="4" required><?php
                    echo htmlspecialchars($editVacancy['description'] ?? '');
                ?></textarea>
            </div>

            <div class="form-group">
                <label>Qualifications *</label>
                <textarea name="qualifications" rows="3" required><?php
                    echo htmlspecialchars($editVacancy['qualifications'] ?? '');
                ?></textarea>
            </div>

            <div class="form-group">
                <label>Additional Requirements</label>
                <textarea name="requirements" rows="3"><?php
                    echo htmlspecialchars($editVacancy['requirements'] ?? '');
                ?></textarea>
            </div>

            <div class="form-group">
                <label>Number of Positions *</label>
                <input type="number" name="number_of_positions" min="1"
                       value="<?php echo htmlspecialchars($editVacancy['number_of_positions'] ?? '1'); ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Opening Date *</label>
                <input type="date" name="opening_date"
                       value="<?php echo htmlspecialchars($editVacancy['opening_date'] ?? ''); ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Closing Date *</label>
                <input type="date" name="closing_date"
                       value="<?php echo htmlspecialchars($editVacancy['closing_date'] ?? ''); ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Vacancy Status *</label>

                <select name="status" required>

                    <?php
                    $currentStatus = $editVacancy['status'] ?? 'draft';

                    foreach (['draft', 'published', 'closed'] as $status):
                    ?>

                        <option value="<?php echo $status; ?>"
                            <?php echo $currentStatus === $status ? 'selected' : ''; ?>>
                            <?php echo ucfirst($status); ?>
                        </option>

                    <?php endforeach; ?>

                </select>
            </div>

            <button type="submit" class="btn btn-primary">
                <?php echo $editVacancy ? 'Save Changes' : 'Add Vacancy'; ?>
            </button>

            <?php if ($editVacancy): ?>

                <a href="vacancies.php" class="btn btn-secondary">
                    Cancel
                </a>

            <?php endif; ?>

        </form>

    </div>

<?php endif; ?>


<!-- ALL VACANCIES TABLE -->
<div class="content-card">

    <h3>All Vacancies</h3>

    <div class="table-responsive">

        <table class="data-table">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Job Title</th>
                    <th>Department</th>
                    <th>Positions</th>
                    <th>Opening Date</th>
                    <th>Closing Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php if ($vacancies): ?>

                    <?php foreach ($vacancies as $vacancy): ?>

                        <tr>

                            <td>
                                <?php echo $vacancy['vacancy_id']; ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($vacancy['job_title']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($vacancy['department']); ?>
                            </td>

                            <td>
                                <?php echo $vacancy['number_of_positions']; ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($vacancy['opening_date']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($vacancy['closing_date']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars(ucfirst($vacancy['status'])); ?>
                            </td>

                            <td>

                                <a href="vacancies.php?view=<?php echo $vacancy['vacancy_id']; ?>"
                                   class="btn btn-secondary">
                                    View
                                </a>

                                <a href="vacancies.php?edit=<?php echo $vacancy['vacancy_id']; ?>"
                                   class="btn btn-primary">
                                    Edit
                                </a>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="8">No vacancies found.</td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<?php include "../includes/footer.php"; ?>
