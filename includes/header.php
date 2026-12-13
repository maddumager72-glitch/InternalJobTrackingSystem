
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Page title and subtitle
$pageTitle = $pageTitle ?? 'Dashboard';
$pageSubtitle = $pageSubtitle ?? 'Welcome to the Internal Job Tracking System';

// Project base URL
$appBaseUrl = '/InternalJobTrackingSystem';

// Logged-in user information
$userName = $_SESSION['full_name'] ?? 'Guest';

// Unread notification count
$unreadCount = 0;

if (isset($_SESSION['user_id'])) {

    require_once __DIR__ . '/../config/database.php';

    try {
        $stmt = $pdo->prepare("
            SELECT COUNT(*)
            FROM notifications
            WHERE user_id = :user_id
            AND is_read = 0
        ");

        $stmt->execute([
            'user_id' => $_SESSION['user_id']
        ]);

        $unreadCount = (int) $stmt->fetchColumn();

    } catch (PDOException $e) {
        error_log($e->getMessage());
        $unreadCount = 0;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        <?php echo htmlspecialchars($pageTitle); ?>
        | Internal Job Tracking System
    </title>

    <link rel="stylesheet"
          href="<?php echo $appBaseUrl; ?>/assets/css/style.css">

    <script src="<?php echo $appBaseUrl; ?>/assets/js/script.js"
            defer></script>
</head>

<body>

<div class="app-shell">

    <!-- TOP HEADER -->
    <header class="top-header">

        <div class="header-left">

            <button type="button"
                    class="menu-toggle"
                    id="menuToggle">
                ☰
            </button>

            <div class="logo-icon">JB</div>

            <div class="header-brand">
                <h2>Internal Job Tracking</h2>
                <p>Recruitment Management System</p>
            </div>

        </div>

        <div class="header-right">

            <!-- NOTIFICATION BELL -->
            <a href="<?php echo $appBaseUrl; ?>/notifications.php"
               class="notification-link"
               title="Notifications">

                <span class="notification-icon">🔔</span>

                <?php if ($unreadCount > 0): ?>
                    <span class="notification-count">
                        <?php echo $unreadCount; ?>
                    </span>
                <?php endif; ?>

            </a>

            <!-- USER INFORMATION -->
            <div class="header-user">

                <div class="user-avatar">
                    <?php
                    echo strtoupper(substr($userName, 0, 1));
                    ?>
                </div>

                <div class="user-details">
                    <strong>
                        <?php echo htmlspecialchars($userName); ?>
                    </strong>

                    <span>
                        <?php
                        echo htmlspecialchars(
                            ucfirst($_SESSION['role'] ?? 'Guest')
                        );
                        ?>
                    </span>
                </div>

            </div>

        </div>

    </header>

    <!-- APP BODY -->
    <div class="app-body">
</body>
</html>
