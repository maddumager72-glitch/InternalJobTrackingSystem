
<?php
session_start();

require_once 'config/database.php';

// Check whether user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$userId = $_SESSION['user_id'];
$message = '';

// Mark notification as read
if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['mark_read'])) {

    $notificationId = (int) $_POST['notification_id'];

    $stmt = $pdo->prepare("
        UPDATE notifications
        SET is_read = 1
        WHERE notification_id = :notification_id
        AND user_id = :user_id
    ");

    $stmt->execute([
        'notification_id' => $notificationId,
        'user_id' => $userId
    ]);

    $message = 'Notification marked as read.';
}

// Mark all notifications as read
if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['mark_all_read'])) {

    $stmt = $pdo->prepare("
        UPDATE notifications
        SET is_read = 1
        WHERE user_id = :user_id
    ");

    $stmt->execute(['user_id' => $userId]);

    $message = 'All notifications marked as read.';
}

// Get notifications for current user
$stmt = $pdo->prepare("
    SELECT *
    FROM notifications
    WHERE user_id = :user_id
    ORDER BY created_at DESC
");

$stmt->execute(['user_id' => $userId]);

$notifications = $stmt->fetchAll();

$pageTitle = 'Notifications';
$pageSubtitle = 'View your system notifications';

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="card">

    <div class="notification-page-header">

        <div>
            <h3>My Notifications</h3>
            <p>Stay updated with your recruitment activities.</p>
        </div>

        <?php if (!empty($notifications)): ?>
            <form method="POST">
                <button type="submit"
                        name="mark_all_read"
                        class="btn btn-secondary">
                    Mark All as Read
                </button>
            </form>
        <?php endif; ?>

    </div>

    <?php if ($message !== ''): ?>
        <div class="alert alert-success">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <?php if (empty($notifications)): ?>

        <div class="empty-notifications">
            <div class="empty-icon">🔔</div>
            <h3>No Notifications</h3>
            <p>You don't have any notifications yet.</p>
        </div>

    <?php else: ?>

        <div class="notification-list">

            <?php foreach ($notifications as $notification): ?>

                <div class="notification-item
                    <?php echo $notification['is_read'] == 0
                        ? 'unread' : 'read'; ?>">

                    <div class="notification-item-icon">
                        🔔
                    </div>

                    <div class="notification-item-content">

                        <h4>
                            <?php echo htmlspecialchars(
                                $notification['title']
                            ); ?>
                        </h4>

                        <p>
                            <?php echo nl2br(htmlspecialchars(
                                $notification['message']
                            )); ?>
                        </p>

                        <span class="notification-date">
                            <?php echo date(
                                'd M Y, h:i A',
                                strtotime($notification['created_at'])
                            ); ?>
                        </span>

                        <?php if ($notification['is_read'] == 0): ?>
                            <span class="badge badge-warning">
                                Unread
                            </span>
                        <?php else: ?>
                            <span class="badge badge-success">
                                Read
                            </span>
                        <?php endif; ?>

                    </div>

                    <?php if ($notification['is_read'] == 0): ?>

                        <form method="POST">

                            <input type="hidden"
                                   name="notification_id"
                                   value="<?php echo (int)
                                       $notification['notification_id']; ?>">

                            <button type="submit"
                                    name="mark_read"
                                    class="btn btn-primary btn-sm">
                                Mark as Read
                            </button>

                        </form>

                    <?php endif; ?>

                </div>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</div>

<?php include 'includes/footer.php'; ?>
