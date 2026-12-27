
<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'interviewer') {
    header("Location: ../login.php");
    exit();
}

require_once "../config/database.php";

$pageTitle = "Assigned Interviews";
$pageSubtitle = "View interviews assigned to you";

$interviewerId = $_SESSION['user_id'];

// Search
$search = trim($_GET['search'] ?? '');

// Interview status filter
$statusFilter = $_GET['status'] ?? '';

$allowedStatuses = [
    'scheduled',
    'completed',
    'cancelled',
    'rescheduled'
];

$sql = "
    SELECT
        i.interview_id,
        i.application_id,
        i.interview_date,
        i.interview_time,
        i.location,
        i.interview_type,
        i.status,
        u.full_name AS applicant_name,
        u.email AS applicant_email,
        v.job_title,
        v.department
    FROM interview_panel_members ipm
    INNER JOIN interviews i
        ON ipm.interview_id = i.interview_id
    INNER JOIN applications a
        ON i.application_id = a.application_id
    INNER JOIN users u
        ON a.applicant_id = u.user_id
    INNER JOIN vacancies v
        ON a.vacancy_id = v.vacancy_id
    WHERE ipm.panel_member_id = ?
";

$params = [$interviewerId];

// Search condition
if ($search !== '') {
    $sql .= "
        AND (
            u.full_name LIKE ?
            OR u.email LIKE ?
            OR v.job_title LIKE ?
            OR v.department LIKE ?
        )
    ";

    $searchValue = "%$search%";

    $params[] = $searchValue;
    $params[] = $searchValue;
    $params[] = $searchValue;
    $params[] = $searchValue;
}

// Status condition
if (in_array($statusFilter, $allowedStatuses, true)) {
    $sql .= " AND i.status = ?";
    $params[] = $statusFilter;
}

$sql .= "
    ORDER BY i.interview_date DESC, i.interview_time DESC
";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$interviews = $stmt->fetchAll();

include "../includes/header.php";
include "../includes/sidebar.php";
?>

<div class="content-card">

    <h3>My Assigned Interviews</h3>

    <p>
        View the interviews assigned to you as an interview panel member.
    </p>

    <form method="GET">

        <div class="form-group">

            <label>Search Interviews</label>

            <input
                type="text"
                name="search"
                placeholder="Search applicant, email, job title or department"
                value="<?php echo htmlspecialchars($search); ?>"
            >

        </div>

        <div class="form-group">

            <label>Filter by Status</label>

            <select name="status">

                <option value="">All Statuses</option>

                <?php foreach ($allowedStatuses as $status): ?>

                    <option
                        value="<?php echo $status; ?>"
                        <?php echo $statusFilter === $status ? 'selected' : ''; ?>
                    >
                        <?php echo ucfirst($status); ?>
                    </option>

                <?php endforeach; ?>

            </select>

        </div>

        <button type="submit" class="btn btn-primary">
            Search
        </button>

        <a href="assigned_interviews.php" class="btn btn-secondary">
            Reset
        </a>

    </form>

</div>


<div class="content-card">

    <h3>Assigned Interview List</h3>

    <div class="table-responsive">

        <table class="data-table">

            <thead>

                <tr>
                    <th>Interview ID</th>
                    <th>Applicant</th>
                    <th>Job Title</th>
                    <th>Department</th>
                    <th>Interview Date</th>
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

                            <td>
                                <?php echo $interview['interview_id']; ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($interview['applicant_name']); ?>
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
                                <?php echo date(
                                    'h:i A',
                                    strtotime($interview['interview_time'])
                                ); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars(ucfirst($interview['interview_type'])); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($interview['location'] ?? 'Not specified'); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars(ucfirst($interview['status'])); ?>
                            </td>

                            <td>

                                <a
                                    href="applicants.php?application_id=<?php echo $interview['application_id']; ?>"
                                    class="btn btn-secondary"
                                >
                                    View
                                </a>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="10">
                            No assigned interviews found.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<?php include "../includes/footer.php"; ?>
