
<?php
session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

// Allow administrators only
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

// Validate user ID
$userId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$userId) {
    die('Invalid user ID.');
}

// Get the selected user's details
$stmt = $pdo->prepare("
    SELECT user_id, full_name, employee_id, email, role, account_status
    FROM users
    WHERE user_id = ?
");
$stmt->execute([$userId]);

$user = $stmt->fetch();

if (!$user) {
    die('User not found.');
}

$error = '';

// Handle account status change
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    $newStatus = $_POST['new_status'] ?? '';

    // Only active and inactive statuses can be changed here
    if (!in_array($newStatus, ['active', 'inactive'], true)) {
        $error = 'Invalid account status selected.';
    }

    // Prevent an administrator from deactivating their own account
    elseif (
        $newStatus === 'inactive' &&
        (int)$userId === (int)$_SESSION['user_id']
    ) {
        $error = 'You cannot deactivate your own account.';
    }

    // Pending and rejected accounts are handled through Account Approvals
    elseif (!in_array($user['account_status'], ['active', 'inactive'], true)) {
        $error = 'Pending or rejected accounts cannot be changed here.';
    }

    elseif ($newStatus === $user['account_status']) {
        $error = 'The account already has this status.';
    }

    else {
        try {
            $update = $pdo->prepare("
                UPDATE users
                SET account_status = ?
                WHERE user_id = ?
                AND account_status = ?
            ");

            $update->execute([
                $newStatus,
                $userId,
                $user['account_status']
            ]);

            if ($update->rowCount() > 0) {
                header('Location: view_user.php?id=' . $userId . '&status_updated=1');
                exit;
            } else {
                $error = 'The account status could not be changed. Please refresh and try again.';
            }

        } catch (PDOException $e) {
            error_log($e->getMessage());
            $error = 'A database error occurred. Please try again.';
        }
    }

    // Refresh user details after an unsuccessful update
    $stmt = $pdo->prepare("
        SELECT user_id, full_name, employee_id, email, role, account_status
        FROM users
        WHERE user_id = ?
    ");
    $stmt->execute([$userId]);
    $user = $stmt->fetch();
}

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$canChangeStatus = in_array(
    $user['account_status'],
    ['active', 'inactive'],
    true
);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Account Status</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px;
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f6fa;
            color: #263247;
        }

        .container {
            max-width: 750px;
            margin: 30px auto;
        }

        .panel {
            background: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.07);
        }

        h2 {
            margin-top: 0;
            color: #263b63;
        }

        .description {
            color: #667085;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        .details {
            border: 1px solid #e1e6ef;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 25px;
        }

        .detail-item {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            padding: 12px 0;
            border-bottom: 1px solid #edf0f5;
        }

        .detail-item:last-child {
            border-bottom: none;
        }

        .detail-item strong {
            color: #475467;
        }

        .status {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
            text-transform: capitalize;
        }

        .active {
            background: #dcfce7;
            color: #166534;
        }

        .inactive {
            background: #fee2e2;
            color: #991b1b;
        }

        .pending {
            background: #fef3c7;
            color: #92400e;
        }

        .rejected {
            background: #e5e7eb;
            color: #374151;
        }

        .message {
            padding: 12px 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            background: #fee2e2;
            color: #991b1b;
        }

        .warning {
            background: #fff7ed;
            color: #9a3412;
            padding: 15px;
            border-radius: 6px;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .action-buttons {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 25px;
        }

        .btn {
            display: inline-block;
            padding: 11px 20px;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
        }

        .back-btn {
            background: #e5e7eb;
            color: #263247;
        }

        .activate-btn {
            background: #15803d;
            color: #ffffff;
        }

        .deactivate-btn {
            background: #dc2626;
            color: #ffffff;
        }

        .btn:hover {
            opacity: 0.88;
        }

        @media (max-width: 600px) {
            body {
                padding: 15px;
            }

            .panel {
                padding: 20px;
            }

            .detail-item {
                flex-direction: column;
                gap: 5px;
            }
        }
    </style>

</head>

<body>

<div class="container">

    <div class="panel">

        <h2>Manage Account Status</h2>

        <p class="description">
            Review the user's account information and change their
            account status when necessary.
        </p>

        <?php if ($error): ?>
            <div class="message">
                <?= h($error) ?>
            </div>
        <?php endif; ?>

        <div class="details">

            <div class="detail-item">
                <strong>Full Name</strong>
                <span><?= h($user['full_name']) ?></span>
            </div>

            <div class="detail-item">
                <strong>Employee ID</strong>
                <span><?= h($user['employee_id'] ?: 'Not provided') ?></span>
            </div>

            <div class="detail-item">
                <strong>Email</strong>
                <span><?= h($user['email']) ?></span>
            </div>

            <div class="detail-item">
                <strong>Role</strong>
                <span><?= h(ucfirst($user['role'])) ?></span>
            </div>

            <div class="detail-item">
                <strong>Current Account Status</strong>

                <span class="status <?= h($user['account_status']) ?>">
                    <?= h(ucfirst($user['account_status'])) ?>
                </span>
            </div>

        </div>

        <?php if ($canChangeStatus): ?>

            <?php if ($user['account_status'] === 'active'): ?>

                <div class="warning">
                    Deactivating this account will prevent the user
                    from logging into the system.
                </div>

                <form method="POST"
                      onsubmit="return confirm('Are you sure you want to deactivate this user account?');">

                    <input type="hidden"
                           name="csrf_token"
                           value="<?= h(csrf_token()) ?>">

                    <input type="hidden"
                           name="new_status"
                           value="inactive">

                    <div class="action-buttons">

                        <a href="view_user.php?id=<?= (int)$userId ?>"
                           class="btn back-btn">
                            Cancel
                        </a>

                        <button type="submit" class="btn deactivate-btn">
                            Deactivate Account
                        </button>

                    </div>

                </form>

            <?php else: ?>

                <div class="warning">
                    This account is currently inactive.
                    Activating it will allow the user to log in again.
                </div>

                <form method="POST"
                      onsubmit="return confirm('Are you sure you want to activate this user account?');">

                    <input type="hidden"
                           name="csrf_token"
                           value="<?= h(csrf_token()) ?>">

                    <input type="hidden"
                           name="new_status"
                           value="active">

                    <div class="action-buttons">

                        <a href="view_user.php?id=<?= (int)$userId ?>"
                           class="btn back-btn">
                            Cancel
                        </a>

                        <button type="submit" class="btn activate-btn">
                            Activate Account
                        </button>

                    </div>

                </form>

            <?php endif; ?>

        <?php else: ?>

            <div class="warning">
                This account has a
                <strong><?= h($user['account_status']) ?></strong>
                status. Please manage this account through the
                Account Approvals section.
            </div>

            <a href="view_user.php?id=<?= (int)$userId ?>"
               class="btn back-btn">
                Back to User Details
            </a>

        <?php endif; ?>

    </div>

</div>

</body>
</html>
