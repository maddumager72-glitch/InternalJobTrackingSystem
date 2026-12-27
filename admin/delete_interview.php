
<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$interviewId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$interviewId) {
    header("Location: interviews.php");
    exit();
}

// Check whether the interview exists
$stmt = $pdo->prepare("
    SELECT interview_id
    FROM interviews
    WHERE interview_id = :interview_id
");
$stmt->execute(['interview_id' => $interviewId]);

if (!$stmt->fetch()) {
    header("Location: interviews.php");
    exit();
}

try {
    $pdo->beginTransaction();

    // Delete related panel evaluations
    $stmt = $pdo->prepare("
        DELETE FROM interview_evaluations
        WHERE interview_id = :interview_id
    ");
    $stmt->execute(['interview_id' => $interviewId]);

    // Delete assigned panel members
    $stmt = $pdo->prepare("
        DELETE FROM interview_panel_members
        WHERE interview_id = :interview_id
    ");
    $stmt->execute(['interview_id' => $interviewId]);

    // Delete the interview
    $stmt = $pdo->prepare("
        DELETE FROM interviews
        WHERE interview_id = :interview_id
    ");
    $stmt->execute(['interview_id' => $interviewId]);

    $pdo->commit();

    header("Location: interviews.php?message=deleted");
    exit();

} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    header("Location: interviews.php?error=delete_failed");
    exit();
}
