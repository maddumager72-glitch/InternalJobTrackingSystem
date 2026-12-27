
<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'interviewer') {
    header("Location: ../login.php");
    exit();
}

require_once "../config/database.php";

$pageTitle = "Interviewer Dashboard";
$pageSubtitle = "Overview of your interview activities";

$interviewerId = $_SESSION['user_id'];

// Total assigned interviews
$stmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM interview_panel_members ipm
    INNER JOIN interviews i
        ON ipm.interview_id = i.interview_id
    WHERE ipm.panel_member_id = ?
");
$stmt->execute([$interviewerId]);
$totalInterviews = $stmt->fetchColumn();

// Upcoming interviews
$stmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM interview_panel_members ipm
    INNER JOIN interviews i
        ON ipm.interview_id = i.interview_id
    WHERE ipm.panel_member_id = ?
      AND i.interview_date >= CURDATE()
      AND i.status IN ('scheduled', 'rescheduled')
");
$stmt->execute([$interviewerId]);
$upcomingInterviews = $stmt->fetchColumn();

// Completed interviews
$stmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM interview_panel_members ipm
    INNER JOIN interviews i
        ON ipm.interview_id = i.interview_id
    WHERE ipm.panel_member_id = ?
      AND i.status = 'completed'
");
$stmt->execute([$interviewerId]);
$completedInterviews = $stmt->fetchColumn();

// Pending evaluations
$stmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM interview_panel_members ipm
    INNER JOIN interviews i
        ON ipm.interview_id = i.interview_id
    LEFT JOIN interview_evaluations ie
        ON ie.interview_id = i.interview_id
       AND ie.panel_member_id = ipm.panel_member_id
    WHERE ipm.panel_member_id = ?
      AND i.status = 'completed'
      AND ie.evaluation_id IS NULL
");

$stmt->execute([$interviewerId]);
$pendingEvaluations = $stmt->fetchColumn();

include "../includes/header.php";
include "../includes/sidebar.php";
?>

<div class="content-card">

    <h3>Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?></h3>

    <p>
        Welcome to the Interviewer Dashboard.
        Here you can manage your assigned interviews and applicant evaluations.
    </p>

</div>

<div class="dashboard-stats">

    <div class="stat-card">
        <h4>Total Assigned Interviews</h4>
        <h2><?php echo $totalInterviews; ?></h2>
    </div>

    <div class="stat-card">
        <h4>Upcoming Interviews</h4>
        <h2><?php echo $upcomingInterviews; ?></h2>
    </div>

    <div class="stat-card">
        <h4>Completed Interviews</h4>
        <h2><?php echo $completedInterviews; ?></h2>
    </div>

    <div class="stat-card">
        <h4>Pending Evaluations</h4>
        <h2><?php echo $pendingEvaluations; ?></h2>
    </div>

</div>

<div class="content-card">

    <h3>Quick Access</h3>

    <p>
        <a href="assigned_interviews.php" class="btn btn-primary">
            View Assigned Interviews
        </a>
    </p>

    <p>
        <a href="applicants.php" class="btn btn-secondary">
            View Applicant Details
        </a>
    </p>

    <p>
        <a href="evaluations.php" class="btn btn-secondary">
            Manage Evaluations
        </a>
    </p>

</div>

<?php include "../includes/footer.php"; ?>
