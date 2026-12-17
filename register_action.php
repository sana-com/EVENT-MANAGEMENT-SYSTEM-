<?php
// register_action.php
require_once 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$userId = $_SESSION['user_id'];
$eventId = null;
$paymentId = null;
$paymentStatus = 'Free';

// Check if request is coming from Free Event (POST) or Paid Razorpay (GET)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $eventId = $_POST['event_id'] ?? null;
} elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $eventId = $_GET['event_id'] ?? null;
    $paymentId = $_GET['payment_id'] ?? null;
    if ($paymentId) {
        $paymentStatus = 'Paid';
    }
}

if (!$eventId) {
    header("Location: index.php");
    exit();
}

try {
    // 1. Verify event exists and check price/capacity
    $eventStmt = $pdo->prepare("SELECT * FROM events WHERE id = ?");
    $eventStmt->execute([$eventId]);
    $event = $eventStmt->fetch();

    if (!$event) {
        die("Event not found.");
    }

    if ($event['price'] > 0 && $paymentStatus === 'Free') {
        die("Invalid payment status for a paid event.");
    }

    // 2. Check if already registered
    $checkStmt = $pdo->prepare("SELECT id FROM registrations WHERE user_id = ? AND event_id = ?");
    $checkStmt->execute([$userId, $eventId]);
    if ($checkStmt->rowCount() > 0) {
        header("Location: dashboard.php?status=already_registered");
        exit();
    }

    // 3. Insert registration into database
    $insertStmt = $pdo->prepare("INSERT INTO registrations (user_id, event_id, payment_status, transaction_id) VALUES (?, ?, ?, ?)");
    $insertStmt->execute([$userId, $eventId, $paymentStatus, $paymentId]);

    header("Location: dashboard.php?status=success");
    exit();

} catch (PDOException $e) {
    die("Registration Error: " . $e->getMessage());
}
?>