
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!function_exists('e')) {
    function e($value) {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }
}

$currentUser = $_SESSION['full_name'] ?? 'User';
$currentRole = $_SESSION['role'] ?? 'employee';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Internal Job Application Tracking System</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<div class="app-container">

    <header class="top-header">
        <div class="brand">
            <div class="brand-icon">IJ</div>
            <div>
                <h2>Internal Job Tracking</h2>
                <span>Application Management System</span>
            </div>
        </div>

        <div class="user-info">
            <div class="user-avatar">
                <?= strtoupper(substr($currentUser, 0, 1)) ?>
            </div>

            <div class="user-details">
                <strong><?= e($currentUser) ?></strong>
                <span><?= e(ucwords(str_replace('_', ' ', $currentRole))) ?></span>
            </div>

            <a href="logout.php" class="logout-link">Logout</a>
        </div>
    </header>

    <div class="main-layout">

        <?php include __DIR__ . '/sidebar.php'; ?>

        <main class="main-content">
