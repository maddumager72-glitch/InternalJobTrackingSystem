
<?php
session_start();

require_once '../config/database.php';

// Check applicant login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'applicant') {
    header('Location: ../login.php');
    exit;
}

$search = trim($_GET['search'] ?? '');
$department = trim($_GET['department'] ?? '');

// Get available departments from published vacancies
$departmentStmt = $pdo->query("
    SELECT DISTINCT department
    FROM vacancies
    WHERE status = 'published'
      AND opening_date <= CURDATE()
      AND closing_date >= CURDATE()
    ORDER BY department ASC
");

$departments = $departmentStmt->fetchAll(PDO::FETCH_COLUMN);

// Build vacancy search query
$sql = "
    SELECT
        vacancy_id,
        job_title,
        department,
        description,
        qualifications,
        requirements,
        number_of_positions,
        opening_date,
        closing_date
    FROM vacancies
    WHERE status = 'published'
      AND opening_date <= CURDATE()
      AND closing_date >= CURDATE()
";

$params = [];

// Search by title, department, description and qualifications
if ($search !== '') {
    $sql .= "
        AND (
            job_title LIKE :search1
            OR department LIKE :search2
            OR description LIKE :search3
            OR qualifications LIKE :search4
            OR requirements LIKE :search5
        )
    ";

    $keyword = '%' . $search . '%';

    $params['search1'] = $keyword;
    $params['search2'] = $keyword;
    $params['search3'] = $keyword;
    $params['search4'] = $keyword;
    $params['search5'] = $keyword;
}

// Department filter
if ($department !== '') {
    $sql .= " AND department = :department";
    $params['department'] = $department;
}

$sql .= " ORDER BY closing_date ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$vacancies = $stmt->fetchAll();

$pageTitle = 'Available Vacancies';
$pageSubtitle = 'Search and explore current job opportunities';

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<div class="dashboard-section">

    <!-- Search Section -->
    <div class="card">

        <div class="section-header">
            <div>
                <h3>Find Your Next Opportunity</h3>
                <p>Search for vacancies based on job title, department or keywords.</p>
            </div>
        </div>

        <form method="GET" action="vacancies.php">

            <div class="form-group">
                <label for="search">Search Vacancies</label>

                <input
                    type="text"
                    id="search"
                    name="search"
                    class="form-control"
                    placeholder="Enter job title, department or keyword..."
                    value="<?php echo htmlspecialchars($search); ?>"
                >
            </div>

          

            <div class="quick-actions">

                <button type="submit" class="btn btn-primary">
                    Search Vacancies
                </button>

                <a href="vacancies.php" class="btn btn-secondary">
                    Clear Search
                </a>

            </div>

        </form>

    </div>

    <!-- Vacancy Results -->
     
    <div class="card">

        <div class="section-header">
            <div>
                <h3>Available Job Opportunities</h3>
                <p>
                    <?php echo count($vacancies); ?>
                    vacancy/vacancies found.
                </p>
            </div>
        </div>

        <?php if (empty($vacancies)): ?>

            <div class="empty-notifications">
                <h3>No Vacancies Found</h3>

                <p>
                    No vacancies match your search.
                    Try another keyword or department.
                </p>

            </div>

        <?php else: ?>

            <div class="vacancy-list">

                <?php foreach ($vacancies as $vacancy): ?>

                    <div class="vacancy-card">

                        <div class="vacancy-card-header">

                            <div>
                                <h3>
                                    <?php echo htmlspecialchars(
                                        $vacancy['job_title']
                                    ); ?>
                                </h3>

                                <p>
                                    <?php echo htmlspecialchars(
                                        $vacancy['department']
                                    ); ?>
                                </p>
                            </div>

                            <span class="status-badge">
                                Published
                            </span>

                        </div>

                        <div class="vacancy-info">

                            <div>
                                <strong>Positions</strong>
                                <p>
                                    <?php echo (int)
                                        $vacancy['number_of_positions']; ?>
                                </p>
                            </div>

                            <div>
                                <strong>Opening Date</strong>
                                <p>
                                    <?php echo date(
                                        'd M Y',
                                        strtotime($vacancy['opening_date'])
                                    ); ?>
                                </p>
                            </div>

                            <div>
                                <strong>Closing Date</strong>
                                <p>
                                    <?php echo date(
                                        'd M Y',
                                        strtotime($vacancy['closing_date'])
                                    ); ?>
                                </p>
                            </div>

                        </div>

                        <div class="vacancy-actions">

                            <a
                                href="view_vacancy.php?id=<?php echo (int)
                                    $vacancy['vacancy_id']; ?>"
                                class="btn btn-secondary"
                            >
                                View Details
                            </a>

                            <a
                                href="apply_vacancy.php?id=<?php echo (int)
                                    $vacancy['vacancy_id']; ?>"
                                class="btn btn-primary"
                            >
                                Apply Now
                            </a>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </div>

</div>

<?php include '../includes/footer.php'; ?>
