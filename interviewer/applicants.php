
<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'interviewer') {
    header("Location: ../login.php");
    exit();
}

require_once "../config/database.php";

$pageTitle = "Applicant Details";
$pageSubtitle = "View applicants assigned to your interviews";

$interviewerId = $_SESSION['user_id'];

$application = null;
$interviews = [];
$error = "";

// Check whether a particular application was selected
if (isset($_GET['application_id'])) {

    $applicationId = (int) $_GET['application_id'];

    // Retrieve applicant and application details
    // Only allow access if the interviewer is assigned to the interview
    $stmt = $pdo->prepare("
        SELECT DISTINCT
            a.application_id,
            a.application_date,
            a.status AS application_status,
            a.cover_letter,
            a.remarks,
            u.user_id,
            u.full_name,
            u.employee_id,
            u.email,
            u.phone,
            u.department AS applicant_department,
            u.job_title AS applicant_job_title,
            v.job_title AS vacancy_title,
            v.department AS vacancy_department
        FROM applications a
        INNER JOIN users u
            ON a.applicant_id = u.user_id
        INNER JOIN vacancies v
            ON a.vacancy_id = v.vacancy_id
        INNER JOIN interviews i
            ON i.application_id = a.application_id
        INNER JOIN interview_panel_members ipm
            ON ipm.interview_id = i.interview_id
        WHERE a.application_id = ?
          AND ipm.panel_member_id = ?
        LIMIT 1
    ");

    $stmt->execute([$applicationId, $interviewerId]);
    $application = $stmt->fetch();

    if ($application) {

        // Retrieve interviews assigned to this interviewer
        $stmt = $pdo->prepare("
            SELECT
                i.interview_id,
                i.interview_date,
                i.interview_time,
                i.location,
                i.interview_type,
                i.status
            FROM interviews i
            INNER JOIN interview_panel_members ipm
                ON ipm.interview_id = i.interview_id
            WHERE i.application_id = ?
              AND ipm.panel_member_id = ?
            ORDER BY i.interview_date DESC, i.interview_time DESC
        ");

        $stmt->execute([$applicationId, $interviewerId]);
        $interviews = $stmt->fetchAll();

    } else {
        $error = "Applicant details not found or you are not assigned to this interview.";
    }
}

// Retrieve the list of applicants assigned to this interviewer
$stmt = $pdo->prepare("
    SELECT DISTINCT
        a.application_id,
        u.full_name,
        u.email,
        v.job_title,
        v.department,
        a.application_date,
        a.status AS application_status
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
    ORDER BY a.application_date DESC
");

$stmt->execute([$interviewerId]);
$applicants = $stmt->fetchAll();

include "../includes/header.php";
include "../includes/sidebar.php";
?>

<?php if ($error): ?>

    <div class="content-card">
        <div class="alert alert-danger">
            <?php echo htmlspecialchars($error); ?>
        </div>

        <a href="applicants.php" class="btn btn-secondary">
            Back to Applicants
        </a>
    </div>

<?php endif; ?>


<?php if ($application): ?>

    <!-- APPLICANT PERSONAL DETAILS -->

    <div class="content-card">

        <h3>Applicant Personal Details</h3>

        <table class="data-table">

            <tbody>

                <tr>
                    <th>Applicant ID</th>
                    <td><?php echo $application['user_id']; ?></td>
                </tr>

                <tr>
                    <th>Full Name</th>
                    <td>
                        <?php echo htmlspecialchars($application['full_name']); ?>
                    </td>
                </tr>

                <tr>
                    <th>Employee ID</th>
                    <td>
                        <?php echo htmlspecialchars($application['employee_id'] ?? 'Not provided'); ?>
                    </td>
                </tr>

                <tr>
                    <th>Email</th>
                    <td>
                        <?php echo htmlspecialchars($application['email']); ?>
                    </td>
                </tr>

                <tr>
                    <th>Phone</th>
                    <td>
                        <?php echo htmlspecialchars($application['phone'] ?? 'Not provided'); ?>
                    </td>
                </tr>

                <tr>
                    <th>Department</th>
                    <td>
                        <?php echo htmlspecialchars($application['applicant_department'] ?? 'Not provided'); ?>
                    </td>
                </tr>

                <tr>
                    <th>Current Job Title</th>
                    <td>
                        <?php echo htmlspecialchars($application['applicant_job_title'] ?? 'Not provided'); ?>
                    </td>
                </tr>

            </tbody>

        </table>

    </div>


    <!-- APPLICATION DETAILS -->

    <div class="content-card">

        <h3>Application Details</h3>

        <table class="data-table">

            <tbody>

                <tr>
                    <th>Application ID</th>
                    <td><?php echo $application['application_id']; ?></td>
                </tr>

                <tr>
                    <th>Applied Vacancy</th>
                    <td>
                        <?php echo htmlspecialchars($application['vacancy_title']); ?>
                    </td>
                </tr>

                <tr>
                    <th>Vacancy Department</th>
                    <td>
                        <?php echo htmlspecialchars($application['vacancy_department']); ?>
                    </td>
                </tr>

                <tr>
                    <th>Application Date</th>
                    <td>
                        <?php echo htmlspecialchars($application['application_date']); ?>
                    </td>
                </tr>

                <tr>
                    <th>Application Status</th>
                    <td>
                        <?php echo htmlspecialchars(ucwords(str_replace('_', ' ', $application['application_status']))); ?>
                    </td>
                </tr>

                <tr>
                    <th>Cover Letter</th>
                    <td>
                        <?php
                        echo $application['cover_letter']
                            ? nl2br(htmlspecialchars($application['cover_letter']))
                            : 'No cover letter provided.';
                        ?>
                    </td>
                </tr>

                <tr>
                    <th>Recruitment Remarks</th>
                    <td>
                        <?php
                        echo $application['remarks']
                            ? nl2br(htmlspecialchars($application['remarks']))
                            : 'No remarks available.';
                        ?>
                    </td>
                </tr>

            </tbody>

        </table>

    </div>


    <!-- INTERVIEW DETAILS -->

    <div class="content-card">

        <h3>Interview Details</h3>

        <div class="table-responsive">

            <table class="data-table">

                <thead>
                    <tr>
                        <th>Interview ID</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Type</th>
                        <th>Location</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($interviews as $interview): ?>

                        <tr>

                            <td><?php echo $interview['interview_id']; ?></td>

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

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </div>

    <a href="assigned_interviews.php" class="btn btn-secondary">
        Back to Assigned Interviews
    </a>

<?php endif; ?>


<!-- APPLICANT LIST -->

<div class="content-card">

    <h3>Applicants Assigned to Me</h3>

    <div class="table-responsive">

        <table class="data-table">

            <thead>

                <tr>
                    <th>Application ID</th>
                    <th>Applicant Name</th>
                    <th>Email</th>
                    <th>Vacancy</th>
                    <th>Department</th>
                    <th>Application Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>

            </thead>

            <tbody>

                <?php if ($applicants): ?>

                    <?php foreach ($applicants as $applicant): ?>

                        <tr>

                            <td>
                                <?php echo $applicant['application_id']; ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($applicant['full_name']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($applicant['email']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($applicant['job_title']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($applicant['department']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($applicant['application_date']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars(
                                    ucwords(str_replace('_', ' ', $applicant['application_status']))
                                ); ?>
                            </td>

                            <td>

                                <a
                                    href="applicants.php?application_id=<?php echo $applicant['application_id']; ?>"
                                    class="btn btn-primary"
                                >
                                    View
                                </a>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="8">
                            No applicants assigned to you yet.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<?php include "../includes/footer.php"; ?>
