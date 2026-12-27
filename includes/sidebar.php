
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$role = $_SESSION['role'] ?? '';
$currentPage = basename($_SERVER['PHP_SELF']);

$appBaseUrl = '/InternalJobTrackingSystem';

$menuItems = [];

if ($role === 'admin') {
    $menuItems = [
        ['title' => 'Dashboard', 'icon' => '▦', 'url' => '/admin/dashboard.php'],
        ['title' => 'User Management', 'icon' => '♙', 'url' => '/admin/manage_users.php'],
        ['title' => 'Account Approvals', 'icon' => '✓', 'url' => '/admin/role_requests.php'],
        ['title' => 'Vacancies', 'icon' => '▤', 'url' => '/admin/vacancies.php'],
        ['title' => 'Applications', 'icon' => '▣', 'url' => '/admin/applications.php'],
        ['title' => 'Interviews', 'icon' => '◷', 'url' => '/admin/interviews.php'],
        ['title' => 'Reports', 'icon' => '▥', 'url' => '/admin/reports.php']
    ];
}

elseif ($role === 'recruitment') {
    $menuItems = [
        ['title' => 'Dashboard', 'icon' => '▦', 'url' => '/recruitment/dashboard.php'],
        ['title' => 'Manage Vacancies', 'icon' => '▤', 'url' => '/recruitment/vacancies.php'],
        ['title' => 'Applicants', 'icon' => '♙', 'url' => '/recruitment/applicants.php'],
        ['title' => 'Applications', 'icon' => '▣', 'url' => '/recruitment/applications.php'],
        ['title' => 'Schedule Interviews', 'icon' => '◷', 'url' => '/recruitment/interviews.php'],
        ['title' => 'Assign Interview Panel', 'icon' => '☷', 'url' => '/recruitment/assign_interview_panel.php']

    ];
}

elseif ($role === 'interviewer') {
    $menuItems = [
        ['title' => 'Dashboard', 'icon' => '▦', 'url' => '/interviewer/dashboard.php'],
        ['title' => 'Assigned Interviews', 'icon' => '◷', 'url' => '/interviewer/assigned_interviews.php'],
        ['title' => 'Applicant Details', 'icon' => '♙', 'url' => '/interviewer/applicants.php'],
        ['title' => 'Evaluations', 'icon' => '✓', 'url' => '/interviewer/evaluations.php']
    ];
}

elseif ($role === 'management') {
    $menuItems = [
        ['title' => 'Dashboard', 'icon' => '▦', 'url' => '/management/dashboard.php'],
        ['title' => 'Reports', 'icon' => '▥', 'url' => '/management/reports.php'],
        ['title' => 'Interview Results', 'icon' => '✓', 'url' => '/management/interview_results.php'],
        ['title' => 'Selection Overview', 'icon' => '▣', 'url' => '/management/election_overview.php']
    ];
}

elseif ($role === 'applicant') {
    $menuItems = [
        ['title' => 'Dashboard', 'icon' => '▦', 'url' => '/applicant/dashboard.php'],
        ['title' => 'Available Vacancies', 'icon' => '▤', 'url' => '/applicant/vacancies.php'],
        ['title' => 'My Applications', 'icon' => '▣', 'url' => '/applicant/my_applications.php'],
        ['title' => 'Interview Schedule', 'icon' => '◷', 'url' => '/applicant/interviews.php'],
        ['title' => 'My Profile', 'icon' => '♙', 'url' => '/applicant/profile.php']
    ];
}
?>

<aside class="sidebar" id="sidebar">

    <div class="sidebar-heading">
        <span class="sidebar-section-title">MAIN MENU</span>
    </div>

    <nav class="sidebar-navigation">

        <?php foreach ($menuItems as $item): ?>

            <a href="<?php echo $appBaseUrl . $item['url']; ?>"
               class="sidebar-link <?php echo ($currentPage === basename($item['url'])) ? 'active' : ''; ?>">

                <span class="sidebar-icon">
                    <?php echo $item['icon']; ?>
                </span>

                <span class="sidebar-text">
                    <?php echo htmlspecialchars($item['title']); ?>
                </span>

            </a>

        <?php endforeach; ?>

    </nav>

    <div class="sidebar-bottom">

        <a href="<?php echo $appBaseUrl; ?>/logout.php"
           class="sidebar-link logout-link">

            <span class="sidebar-icon">↪</span>
            <span class="sidebar-text">Logout</span>

        </a>

    </div>

</aside>

<main class="main-content">

    <div class="page-heading">
        <div>
            <h1><?php echo htmlspecialchars($pageTitle ?? 'Dashboard'); ?></h1>
            <p><?php echo htmlspecialchars($pageSubtitle ?? 'Welcome to the Internal Job Tracking System'); ?></p>
        </div>
    </div>

    <div class="page-content">
