<?php
// event_details.php
require_once 'db.php';
include_once 'header.php';

$eventId = $_GET['id'] ?? null;
if (!$eventId) {
    header("Location: index.php");
    exit();
}

try {
    $stmt = $pdo->prepare("SELECT * FROM events WHERE id = ?");
    $stmt->execute([$eventId]);
    $event = $stmt->fetch();

    if (!$event) {
        echo "<div class='container'><h2>Event not found.</h2></div>";
        include_once 'footer.php';
        exit();
    }

    // Check if user is already registered
    $isRegistered = false;
    if (isset($_SESSION['user_id'])) {
        $regStmt = $pdo->prepare("SELECT * FROM registrations WHERE user_id = ? AND event_id = ?");
        $regStmt->execute([$_SESSION['user_id'], $eventId]);
        $isRegistered = ($regStmt->rowCount() > 0);
    }
} catch (PDOException $e) {
    die("Error loading event details.");
}
?>

<div style="max-width: 800px; margin: 0 auto; background: var(--bg-white); border: 1px solid var(--warm-sand); border-radius: 8px; padding: 3rem;">
    <div style="margin-bottom: 1.5rem;">
        <a href="index.php" style="color: var(--primary-dark); text-decoration: none; font-size: 0.95rem;">← Back to All Events</a>
    </div>

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
        <span style="font-size: 1rem; background-color: #F4EFEA; color: var(--accent-red); padding: 0.4rem 1rem; border-radius: 20px; font-weight: bold;">
            <?php echo ($event['price'] > 0) ? 'Price: ₹' . number_format($event['price'], 2) : 'Complimentary Admission'; ?>
        </span>
        <span style="color: #666; font-size: 1rem;">
            📅 <?php echo date('F d, Y', strtotime($event['event_date'])); ?> at <?php echo date('h:i A', strtotime($event['event_time'])); ?>
        </span>
    </div>

    <h1 style="font-size: 2.5rem; margin-bottom: 1rem; color: var(--primary-dark);"><?php echo htmlspecialchars($event['title']); ?></h1>
    
    <p style="font-size: 1.05rem; color: #555; margin-bottom: 2rem; line-height: 1.8;">
        <?php echo nl2br(htmlspecialchars($event['description'])); ?>
    </p>

    <div style="background-color: #FAF8F5; padding: 1.5rem; border-radius: 6px; margin-bottom: 2rem; border-left: 4px solid var(--primary-dark);">
        <p style="margin-bottom: 0.5rem;"><strong>Venue Location:</strong> <?php echo htmlspecialchars($event['location']); ?></p>
        <p style="margin-bottom: 0;"><strong>Maximum Capacity:</strong> <?php echo $event['capacity']; ?> seats</p>
    </div>

    <?php if (!isset($_SESSION['user_id'])): ?>
        <div style="text-align: center; padding: 1.5rem; background-color: #F4EFEA; border-radius: 6px;">
            <p style="margin-bottom: 1rem; color: var(--primary-dark);">Please sign in to register your seat for this event.</p>
            <a href="login.php" class="btn-luxury">Sign In to Register</a>
        </div>
    <?php elseif ($isRegistered): ?>
        <div style="text-align: center; padding: 1.5rem; background-color: #D4EDDA; color: #155724; border-radius: 6px; font-weight: bold;">
            ✓ You are successfully registered for this event! View your status in <a href="dashboard.php" style="color: #155724; text-decoration: underline;">My Registrations</a>.
        </div>
    <?php else: ?>
        <?php if ($event['price'] > 0): ?>
            <!-- Razorpay Paid Integration Button -->
            <div style="text-align: right;">
                <button id="rzp-button" class="btn-luxury" style="padding: 0.9rem 2rem; font-size: 1.1rem;">Proceed to Pay & Register (₹<?php echo $event['price']; ?>)</button>
            </div>
            
            <!-- Include Razorpay Checkout Script -->
            <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
            <script>
            document.getElementById('rzp-button').onclick = function(e){
                // For a college project, you can plug in your test key here: rzp_test_xxxxxx
                var options = {
                    "key": "rzp_test_mockkey12345", 
                    "amount": "<?php echo intval($event['price'] * 100); ?>", // Amount in paise
                    "currency": "INR",
                    "name": "Arora Events",
                    "description": "Registration for <?php echo addslashes($event['title']); ?>",
                    "handler": function (response){
                        // Redirect to verification / success action script
                        window.location.href = "register_action.php?event_id=<?php echo $event['id']; ?>&payment_id=" + response.razorpay_payment_id;
                    },
                    "prefill": {
                        "name": "<?php echo addslashes($_SESSION['name'] ?? ''); ?>",
                        "email": "<?php echo addslashes($_SESSION['email'] ?? ''); ?>"
                    },
                    "theme": {
                        "color": "#45462A"
                    }
                };
                var rzp1 = new Razorpay(options);
                rzp1.open();
                e.preventDefault();
            }
            </script>
        <?php else: ?>
            <!-- Free Event Direct Registration -->
            <form action="register_action.php" method="POST" style="text-align: right;">
                <input type="hidden" name="event_id" value="<?php echo $event['id']; ?>">
                <button type="submit" class="btn-luxury" style="padding: 0.9rem 2rem; font-size: 1.1rem;">Confirm Free Registration</button>
            </form>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php include_once 'footer.php'; ?>