
<?php
session_start();

require_once '../config/database.php';

// Check Administrator access
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

if (($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Get user ID from URL
$user_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$user_id) {
    die("Invalid user ID.");
}



// Get user details
$stmt = $pdo->prepare("
    SELECT
        user_id,
        full_name,
        employee_id,
        email,
        phone,
        department,
        job_title,
        role,
        requested_role,
        account_status,
        created_at,
        updated_at
    FROM users
    WHERE user_id = ?
");

$stmt->execute([$user_id]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("User not found.");
}

// Escape output
function h($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

// Check whether this is the logged-in administrator's own account
$isOwnAccount = ((int)$user['user_id'] === (int)$_SESSION['user_id']);

// Check whether account status can be managed
$canManageStatus = in_array(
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

    <title>View User Details</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f6fa;
            color: #263247;
            padding: 30px;
        }

        .container {
            max-width: 850px;
            margin: 30px auto;
        }

        .panel {
            background: #ffffff;
            padding: 35px;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.08);
        }

        h2 {
            color: #263b63;
            margin-bottom: 25px;
            font-size: 24px;
        }

        .details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .detail-item {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 15px;
            border-radius: 7px;
        }

        .detail-item strong {
            display: block;
            color: #64748b;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .detail-item span {
            color: #263247;
            font-size: 15px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px !important;
            font-weight: bold;
            text-transform: capitalize;
        }

        .status.active {
            background: #dcfce7;
            color: #166534;
        }

        .status.inactive {
            background: #fee2e2;
            color: #991b1b;
        }

        .status.pending {
            background: #fef3c7;
            color: #92400e;
        }

        .status.rejected {
            background: #e5e7eb;
            color: #374151;
        }

        /* Button container */

        .action-buttons {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 30px;
        }

        /* Common button styling */

        .action-buttons a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 20px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            border: none;
            cursor: pointer;
            transition: 0.2s;
        }

        /* Back button */

        .back-btn {
            background: #e5e7eb;
            color: #263247;
        }

        .back-btn:hover {
            background: #cbd5e1;
        }

        /* Edit button */

        .edit-btn {
            background: #263b63;
            color: #ffffff;
        }

        .edit-btn:hover {
            background: #1e3052;
        }

        /* Manage account status button */

        .status-btn {
            background: #15803d;
            color: #ffffff !important;
        }

        .status-btn:hover {
            background: #166534;
        }

        .notice {
            background: #dcfce7;
            color: #166534;
            padding: 12px 15px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        @media (max-width: 650px) {

            body {
                padding: 15px;
            }

            .panel {
                padding: 20px;
            }

            .details {
                grid-template-columns: 1fr;
            }

            .action-buttons {
                flex-direction: column;
                align-items: stretch;
            }

            .action-buttons a {
                width: 100%;
            }

        }

    </style>

</head>

<body>

<div class="container">

    <div class="panel">

        <h2>User Details</h2>

        <?php if (isset($_GET['status_updated'])): ?>

            <div class="notice">
                Account status updated successfully.
            </div>

        <?php endif; ?>

        <?php if (isset($_GET['updated'])): ?>

            <div class="notice">
                User details updated successfully.
            </div>

        <?php endif; ?>

        <div class="details">

            <div class="detail-item">
                <strong>User ID</strong>
                <span><?= h($user['user_id']) ?></span>
            </div>

            <div class="detail-item">
                <strong>Full Name</strong>
                <span><?= h($user['full_name']) ?></span>
            </div>

            <div class="detail-item">
                <strong>Employee ID</strong>
                <span><?= h($user['employee_id'] ?: 'Not provided') ?></span>
            </div>

            <div class="detail-item">
                <strong>Email Address</strong>
                <span><?= h($user['email']) ?></span>
            </div>

            <div class="detail-item">
                <strong>Phone Number</strong>
                <span><?= h($user['phone'] ?: 'Not provided') ?></span>
            </div>

            <div class="detail-item">
                <strong>Department</strong>
                <span><?= h($user['department'] ?: 'Not provided') ?></span>
            </div>

            <div class="detail-item">
                <strong>Job Title</strong>
                <span><?= h($user['job_title'] ?: 'Not provided') ?></span>
            </div>

            <div class="detail-item">
                <strong>Current Role</strong>
                <span><?= h(ucfirst($user['role'])) ?></span>
            </div>

            <div class="detail-item">
                <strong>Requested Role</strong>
                <span>
                    <?= h($user['requested_role'] ? ucfirst($user['requested_role']) : 'Not applicable') ?>
                </span>
            </div>

            <div class="detail-item">
                <strong>Account Status</strong>

                <span class="status <?= h($user['account_status']) ?>">
                    <?= h(ucfirst($user['account_status'])) ?>
                </span>
            </div>

            <div class="detail-item">
                <strong>Created Date</strong>
                <span><?= h($user['created_at']) ?></span>
            </div>

            <div class="detail-item">
                <strong>Last Updated</strong>
                <span><?= h($user['updated_at']) ?></span>
            </div>

        </div>

        <!-- Action Buttons -->

        <div class="action-buttons">

            <a href="manage_users.php" class="back-btn">
                &larr; Back to Manage Users
            </a>

            <a href="edit_user.php?id=<?= (int)$user['user_id'] ?>"
               class="edit-btn">
                Edit User
            </a>

            <?php if ($canManageStatus && !$isOwnAccount): ?>

                <a href="manage_user_status.php?id=<?= (int)$user['user_id'] ?>"
                   class="status-btn">
                    Manage Account Status
                </a>

            <?php endif; ?>

        </div>

    </div>

</div>

</body>
</html>
