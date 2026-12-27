
<?php
session_start();

require_once '../config/database.php';

// Check login and role
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'management') {
    header("Location: ../login.php");
    exit();
}

$pageTitle = "Management Reports";

// Vacancy summary
$vacancySummary = $pdo->query("
    SELECT status, COUNT(*) AS total
    FROM vacancies
    GROUP BY status
")->fetchAll();

// Application summary
$applicationSummary = $pdo->query("
    SELECT status, COUNT(*) AS total
    FROM applications
    GROUP BY status
")->fetchAll();

// Interview summary
$interviewSummary = $pdo->query("
    SELECT status, COUNT(*) AS total
    FROM interviews
    GROUP BY status
")->fetchAll();

// Evaluation summary
$evaluationSummary = $pdo->query("
    SELECT recommendation, COUNT(*) AS total,
           ROUND(AVG(score), 2) AS average_score
    FROM interview_evaluations
    GROUP BY recommendation
")->fetchAll();

// Overall statistics
$totalVacancies = $pdo->query("
    SELECT COUNT(*) FROM vacancies
")->fetchColumn();

$totalApplications = $pdo->query("
    SELECT COUNT(*) FROM applications
")->fetchColumn();

$totalInterviews = $pdo->query("
    SELECT COUNT(*) FROM interviews
")->fetchColumn();

$totalEvaluations = $pdo->query("
    SELECT COUNT(*) FROM interview_evaluations
")->fetchColumn();

// Recent evaluation records
$recentEvaluations = $pdo->query("
    SELECT
        ie.evaluation_id,
        u.full_name,
        v.job_title,
        ie.score,
        ie.recommendation,
        ie.evaluated_at
    FROM interview_evaluations ie
    INNER JOIN applications a
        ON ie.application_id = a.application_id
    INNER JOIN users u
        ON a.applicant_id = u.user_id
    INNER JOIN vacancies v
        ON a.vacancy_id = v.vacancy_id
    ORDER BY ie.evaluated_at DESC
    LIMIT 10
")->fetchAll();

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<div class="dashboard-container">

    <h2>Management Reports</h2>

    <p>
        Review recruitment activities, application progress,
        interview results and interviewer evaluations.
    </p>

    <!-- Overall Statistics -->

    <div class="dashboard-cards">

        <div class="dashboard-card">
            <h3>Total Vacancies</h3>
            <p><?php echo $totalVacancies; ?></p>
        </div>

        <div class="dashboard-card">
            <h3>Total Applications</h3>
            <p><?php echo $totalApplications; ?></p>
        </div>

        <div class="dashboard-card">
            <h3>Total Interviews</h3>
            <p><?php echo $totalInterviews; ?></p>
        </div>

        <div class="dashboard-card">
            <h3>Total Evaluations</h3>
            <p><?php echo $totalEvaluations; ?></p>
        </div>

    </div>

    <!-- Vacancy Report -->

    <div class="dashboard-section">

        <h3>Vacancy Summary</h3>

        <table>
            <thead>
                <tr>
                    <th>Vacancy Status</th>
                    <th>Total Vacancies</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!empty($vacancySummary)): ?>

                    <?php foreach ($vacancySummary as $row): ?>
                        <tr>
                            <td>
                                <?php echo htmlspecialchars(ucfirst($row['status'])); ?>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($row['total']); ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                <?php else: ?>
                    <tr>
                        <td colspan="2">No vacancy records available.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

    </div>

    <!-- Application Report -->

    <div class="dashboard-section">

        <h3>Application Status Summary</h3>

        <table>
            <thead>
                <tr>
                    <th>Application Status</th>
                    <th>Total Applications</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!empty($applicationSummary)): ?>

                    <?php foreach ($applicationSummary as $row): ?>
                        <tr>
                            <td>
                                <?php echo htmlspecialchars(
                                    ucwords(str_replace('_', ' ', $row['status']))
                                ); ?>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($row['total']); ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                <?php else: ?>
                    <tr>
                        <td colspan="2">No application records available.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

    </div>

    <!-- Interview Report -->

    <div class="dashboard-section">

        <h3>Interview Status Summary</h3>

        <table>
            <thead>
                <tr>
                    <th>Interview Status</th>
                    <th>Total Interviews</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!empty($interviewSummary)): ?>

                    <?php foreach ($interviewSummary as $row): ?>
                        <tr>
                            <td>
                                <?php echo htmlspecialchars(ucfirst($row['status'])); ?>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($row['total']); ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                <?php else: ?>
                    <tr>
                        <td colspan="2">No interview records available.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

    </div>

    <!-- Evaluation Report -->

    <div class="dashboard-section">

        <h3>Interviewer Evaluation Summary</h3>

        <table>
            <thead>
                <tr>
                    <th>Recommendation</th>
                    <th>Total Evaluations</th>
                    <th>Average Score</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!empty($evaluationSummary)): ?>

                    <?php foreach ($evaluationSummary as $row): ?>
                        <tr>
                            <td>
                                <?php echo htmlspecialchars(
                                    ucwords(str_replace('_', ' ', $row['recommendation']))
                                ); ?>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($row['total']); ?>
                            </td>
                            <td>
                                <?php echo $row['average_score'] !== null
                                    ? htmlspecialchars($row['average_score'])
                                    : 'Not available'; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                <?php else: ?>
                    <tr>
                        <td colspan="3">No evaluation records available.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

    </div>

    <!-- Recent Evaluations -->

    <div class="dashboard-section">

        <h3>Recent Interview Evaluations</h3>

        <table>
            <thead>
                <tr>
                    <th>Evaluation ID</th>
                    <th>Applicant</th>
                    <th>Position</th>
                    <th>Score</th>
                    <th>Recommendation</th>
                    <th>Evaluated Date</th>
                </tr>
            </thead>

                ?/tbody>
                <?php if (!empty($recentEvaluations)): ?>

                    <?php foreach ($recentEvaluations as $evaluation): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($evaluation['evaluation_id']); ?></td>
                            <td><?php echo htmlspecialchars($evaluation['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($evaluation['job_title']); ?></td>
                            <td>
                                <?php echo $evaluation['score'] !== null
                                    ? htmlspecialchars($evaluation['score'])
                                    : 'N/A'; ?>
                            </td>
                            <td>
                                <?php echo htmlspecialchars(
                                    ucwords(str_replace('_', ' ', $evaluation['recommendation']))
                                ); ?>
                            </td>
                            <td><?php echo htmlspecialchars($evaluation['evaluated_at']); ?></td>
                        </tr>
                    <?php endforeach; ?>

                <?php else: ?>
                    <tr>
                        <td colspan="6">No evaluations available.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

    </div>

</div>

<?php include '../includes/footer.php'; ?>
