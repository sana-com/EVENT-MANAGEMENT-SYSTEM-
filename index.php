<?php
// index.php
require_once 'db.php';
include_once 'header.php';

try {
    // Fetch all events ordered by date
    $stmt = $pdo->query("SELECT * FROM events ORDER BY event_date ASC, event_time ASC");
    $events = $stmt->fetchAll();
} catch (PDOException $e) {
    $events = [];
    $error = "Could not retrieve events at this time.";
}
?>

<div style="text-align: center; margin-bottom: 3rem;">
    <h1 style="font-size: 2.8rem; margin-bottom: 0.5rem; color: var(--primary-dark);">Current Symposia & Lineup</h1>
    <p style="color: #666; font-size: 1.1rem; max-width: 600px; margin: 0 auto;">
        Explore our curated collection of upcoming hackathons, technical conferences, and masterclass workshops hosted by Arora Events.
    </p>
</div>

<?php if (isset($error)): ?>
    <div style="background-color: #F8D7DA; color: #721C24; padding: 1rem; border-radius: 4px; text-align: center; margin-bottom: 2rem;">
        <?php echo htmlspecialchars($error); ?>
    </div>
<?php endif; ?>

<?php if (empty($events)): ?>
    <div style="text-align: center; padding: 4rem 0; border: 1px dashed var(--warm-sand); border-radius: 6px;">
        <h3 style="color: var(--primary-dark); margin-bottom: 0.5rem;">No Upcoming Events Scheduled</h3>
        <p style="color: #666;">Please check back soon for our next wave of announcements.</p>
    </div>
<?php else: ?>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(340px, 1fr)); gap: 2rem;">
        <?php foreach ($events as $event): ?>
            <div style="border: 1px solid var(--warm-sand); border-radius: 6px; background-color: var(--bg-white); padding: 2rem; display: flex; flex-direction: column; justify-content: space-between; transition: box-shadow 0.3s ease;" onmouseover="this.style.boxShadow='0 8px 20px rgba(69, 70, 42, 0.08)'" onmouseout="this.style.boxShadow='none'">
                <div>
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">
                        <span style="font-size: 0.85rem; background-color: #F4EFEA; color: var(--primary-dark); padding: 0.3rem 0.8rem; border-radius: 20px; font-weight: bold; letter-spacing: 0.5px;">
                            <?php echo ($event['price'] > 0) ? '₹' . number_format($event['price'], 2) : 'Complimentary'; ?>
                        </span>
                        <span style="font-size: 0.9rem; color: #666;">
                            <?php echo date('M d, Y', strtotime($event['event_date'])); ?>
                        </span>
                    </div>

                    <h3 style="font-size: 1.5rem; margin-bottom: 0.8rem; color: var(--primary-dark);">
                        <?php echo htmlspecialchars($event['title']); ?>
                    </h3>

                    <p style="color: #555; font-size: 0.95rem; margin-bottom: 1.5rem; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                        <?php echo htmlspecialchars($event['description']); ?>
                    </p>
                </div>

                <div style="border-top: 1px solid var(--border-color); padding-top: 1.2rem; display: flex; justify-content: space-between; align-items: center;">
                    <div style="font-size: 0.85rem; color: #666;">
                        📍 <?php echo htmlspecialchars($event['location']); ?><br>
                        ⏰ <?php echo date('h:i A', strtotime($event['event_time'])); ?>
                    </div>
                    <a href="event_details.php?id=<?php echo $event['id']; ?>" class="btn-luxury" style="padding: 0.5rem 1.2rem; font-size: 0.9rem;">
                        View & Register
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php include_once 'footer.php'; ?>