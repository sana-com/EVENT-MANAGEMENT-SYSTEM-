<?php
// dashboard.php
require_once 'db.php';
include_once 'header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$userId = $_SESSION['user_id'];
$status = $_GET['status'] ?? '';

try {
    // Fetch user registrations joined with event details
    $stmt = $pdo->prepare("
        SELECT e.*, r.registered_at, r.payment_status, r.transaction_id 
        FROM registrations r 
        JOIN events e ON r.event_id = e.id 
        WHERE r.user_id = ? 
        ORDER BY e.event_date ASC
    ");
    $stmt->execute([$userId]);
    $myRegistrations = $stmt->fetchAll();
} catch (PDOException $e) {
    $myRegistrations = [];
    $error = "Could not load your registrations.";
}
?>

<div style="margin-bottom: 2.5rem;">
    <h1 style="font-size: 2.5rem; color: var(--primary-dark); margin-bottom: 0.5rem;">My Registered Events</h1>
    <p style="color: #666; font-size: 1.05rem;">Manage your upcoming participation and view admission details for Arora Events.</p>
</div>

<?php if ($status === 'success'): ?>
    <div style="background-color: #D4EDDA; color: #155724; padding: 1rem; border-radius: 4px; margin-bottom: 2rem;">
        ✓ Registration successful! Your seat has been secured.
    </div>
<?php elseif ($status === 'already_registered'): ?>
    <div style="background-color: #FFF3CD; color: #856404; padding: 1rem; border-radius: 4px; margin-bottom: 2rem;">
        Notice: You are already registered for this event.
    </div>
<?php endif; ?>

<?php if (isset($error)): ?>
    <div style="background-color: #F8D7DA; color: #721C24; padding: 1rem; border-radius: 4px; margin-bottom: 2rem;">
        <?php echo htmlspecialchars($error); ?>
    </div>
<?php endif; ?>

<?php if (empty($myRegistrations)): ?>
    <div style="text-align: center; padding: 4rem 0; border: 1px dashed var(--warm-sand); border-radius: 6px; background: #FAF8F5;">
        <h3 style="color: var(--primary-dark); margin-bottom: 0.5rem;">You haven't registered for any events yet.</h3>
        <p style="color: #666; margin-bottom: 1.5rem;">Explore our current lineup and secure your spot today.</p>
        <a href="index.php" class="btn-luxury">Browse Events Catalog</a>
    </div>
<?php else: ?>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 2rem;">
        <?php foreach ($myRegistrations as $reg): ?>
            <div style="border: 1px solid var(--warm-sand); border-radius: 6px; background-color: var(--bg-white); padding: 2rem; display: flex; flex-direction: column; justify-content: space-between;">
                <div>
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                        <span style="font-size: 0.85rem; background-color: <?php echo ($reg['payment_status'] === 'Paid') ? '#D4EDDA' : '#F4EFEA'; ?>; color: <?php echo ($reg['payment_status'] === 'Paid') ? '#155724' : 'var(--primary-dark)'; ?>; padding: 0.3rem 0.8rem; border-radius: 20px; font-weight: bold;">
                            Status: <?php echo htmlspecialchars($reg['payment_status']); ?>
                        </span>
                        <span style="font-size: 0.9rem; color: #666;">
                            📅 <?php echo date('M d, Y', strtotime($reg['event_date'])); ?>
                        </span>
                    </div>

                    <h3 style="font-size: 1.4rem; margin-bottom: 0.8rem; color: var(--primary-dark);">
                        <?php echo htmlspecialchars($reg['title']); ?>
                    </h3>

                    <p style="color: #555; font-size: 0.95rem; margin-bottom: 1.5rem;">
                        <?php echo htmlspecialchars(substr($reg['description'], 0, 120)); ?>...
                    </p>
                </div>

                <div style="border-top: 1px solid var(--border-color); padding-top: 1.2rem; font-size: 0.9rem; color: #555;">
                    <p style="margin-bottom: 0.3rem;">📍 <strong>Venue:</strong> <?php echo htmlspecialchars($reg['location']); ?></p>
                    <p style="margin-bottom: 0.3rem;">⏰ <strong>Time:</strong> <?php echo date('h:i A', strtotime($reg['event_time'])); ?></p>
                    <?php if (!empty($reg['transaction_id'])): ?>
                        <p style="margin-bottom: 0; font-size: 0.8rem; color: #888;">Txn ID: <?php echo htmlspecialchars($reg['transaction_id']); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php include_once 'footer.php'; ?>