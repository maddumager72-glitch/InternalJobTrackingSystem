
<?php
session_start();

require_once '../config/database.php';

// Check login and management role
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'management') {
    header("Location: ../login.php");
    exit();
}

$pageTitle = "Interview Results";

// Get interview results
$sql = "
    SELECT
        ie.evaluation_id,
        ie.interview_id,
        ie.application_id,
        ie.score,
        ie.comments,
        ie.recommendation,
        ie.evaluated_at,

        u.full_name AS applicant_name,
        u.email AS applicant_email,

        v.job_title,
        v.department,

        i.interview_date,
        i.interview_time,
        i.interview_type,
        i.location,

        interviewer.full_name AS interviewer_name

    FROM interview_evaluations ie

    INNER JOIN applications a
        ON ie.application_id = a.application_id

    INNER JOIN users u
        ON a.applicant_id = u.user_id

    INNER JOIN vacancies v
        ON a.vacancy_id = v.vacancy_id

    INNER JOIN interviews i
        ON ie.interview_id = i.interview_id

    INNER JOIN users interviewer
        ON ie.panel_member_id = interviewer.user_id

    ORDER BY i.interview_date DESC, ie.evaluated_at DESC
";

$stmt = $pdo->prepare($sql);
$stmt->execute();
$results = $stmt->fetchAll();

// Summary statistics
$totalEvaluations = count($results);

$selectedCount = 0;
$rejectedCount = 0;
$furtherReviewCount = 0;

foreach ($results as $result) {
    if ($result['recommendation'] === 'selected') {
        $selectedCount++;
    } elseif ($result['recommendation'] === 'rejected') {
        $rejectedCount++;
    } elseif ($result['recommendation'] === 'further_review') {
        $furtherReviewCount++;
    }
}

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<div class="dashboard-container">

    <h2>Interview Results</h2>

    <p>
        Review interview scores, interviewer comments and recommendations.
    </p>

    <!-- Summary Cards -->

    <div class="dashboard-cards">

        <div class="dashboard-card">
            <h3>Total Evaluations</h3>
            <p><?php echo $totalEvaluations; ?></p>
        </div>

        <div class="dashboard-card">
            <h3>Recommended Selected</h3>
            <p><?php echo $selectedCount; ?></p>
        </div>

        <div class="dashboard-card">
            <h3>Recommended Rejected</h3>
            <p><?php echo $rejectedCount; ?></p>
        </div>

        <div class="dashboard-card">
            <h3>Further Review</h3>
            <p><?php echo $furtherReviewCount; ?></p>
        </div>

    </div>

    <!-- Results Table -->

    <div class="dashboard-section">

        <h3>Interview Evaluation Records</h3>

        <table>
            <thead>
                <tr>
                    <th>Evaluation ID</th>
                    <th>Applicant</th>
                    <th>Position</th>
                    <th>Interview Date</th>
                    <th>Interviewer</th>
                    <th>Score</th>
                    <th>Recommendation</th>
                    <th>Evaluated Date</th>
                    <th>Details</th>
                </tr>
            </thead>

            <tbody>

                <?php if (!empty($results)): ?>

                    <?php foreach ($results as $result): ?>

                        <tr>
                            <td><?php echo htmlspecialchars($result['evaluation_id']); ?></td>

                            <td><?php echo htmlspecialchars($result['applicant_name']); ?></td>

                            <td><?php echo htmlspecialchars($result['job_title']); ?></td>

                            <td><?php echo htmlspecialchars($result['interview_date']); ?></td>

                            <td><?php echo htmlspecialchars($result['interviewer_name']); ?></td>

                            <td>
                                <?php
                                echo $result['score'] !== null
                                    ? htmlspecialchars($result['score']) . ' / 100'
                                    : 'N/A';
                                ?>
                            </td>

                            <td>
                                <?php
                                echo htmlspecialchars(
                                    ucwords(str_replace('_', ' ', $result['recommendation']))
                                );
                                ?>
                            </td>

                            <td><?php echo htmlspecialchars($result['evaluated_at']); ?></td>

                            <td>
                                <button
                                    type="button"
                                    class="btn-view"
                                    onclick="alert(<?php
                                        echo htmlspecialchars(
                                            json_encode(
                                                "Applicant: " . $result['applicant_name'] .
                                                "\nEmail: " . $result['applicant_email'] .
                                                "\nPosition: " . $result['job_title'] .
                                                "\nDepartment: " . $result['department'] .
                                                "\nInterview Date: " . $result['interview_date'] .
                                                "\nInterview Time: " . $result['interview_time'] .
                                                "\nInterview Type: " . $result['interview_type'] .
                                                "\nLocation: " . ($result['location'] ?? 'Not specified') .
                                                "\nInterviewer: " . $result['interviewer_name'] .
                                                "\nScore: " . ($result['score'] ?? 'N/A') .
                                                "\nRecommendation: " . $result['recommendation'] .
                                                "\nComments: " . ($result['comments'] ?? 'No comments')
                                            ),
                                            ENT_QUOTES,
                                            'UTF-8'
                                        );
                                    ?>)"
                                >
                                    View
                                </button>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="9">No interview evaluation results available.</td>
                    </tr>

                <?php endif; ?>

            </tbody>
        </table>

    </div>

</div>

<?php include '../includes/footer.php'; ?>
