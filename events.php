<?php
require_once 'includes/functions.php';
$page_title = 'Explore events';
$base_path = '';
$search = trim($_GET['q'] ?? '');
$sql = "SELECT e.*, (e.capacity - COUNT(r.registration_id)) AS seats_left
        FROM events e LEFT JOIN registrations r ON e.event_id = r.event_id
        WHERE e.status = 'published' AND e.event_date >= CURDATE()";
$params = [];
if ($search !== '') {
    $sql .= " AND (e.event_name LIKE ? OR e.category LIKE ? OR e.location LIKE ?)";
    $like = '%' . $search . '%';
    $params = [$like, $like, $like];
}
$sql .= " GROUP BY e.event_id ORDER BY e.event_date, e.event_time";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$events = $stmt->fetchAll();
require 'includes/header.php';
?>
<section class="page-heading"><span class="eyebrow">FIND YOUR NEXT EXPERIENCE</span><h1>Explore campus events</h1><p>Find something you love, meet new people and be part of campus life.</p></section>
<form class="search-bar" method="get" action="events.php">
    <span>⌕</span><input type="search" name="q" value="<?= e($search) ?>" placeholder="Search by event, category or location">
    <button class="btn btn-primary" type="submit">Search</button>
    <?php if ($search !== ''): ?><a class="clear-search" href="events.php">Clear</a><?php endif; ?>
</form>
<?php if ($events): ?>
<div class="event-grid">
<?php foreach ($events as $event): ?>
    <article class="event-card">
        <div class="event-banner"><span class="event-symbol"><?= e(event_icon($event['category'])) ?></span><span class="category-pill"><?= e($event['category']) ?></span></div>
        <div class="event-content">
            <div class="event-date"><?= date('D, M j, Y', strtotime($event['event_date'])) ?> · <?= date('g:i A', strtotime($event['event_time'])) ?></div>
            <h3><?= e($event['event_name']) ?></h3><p><?= e(mb_strimwidth($event['description'], 0, 120, '…')) ?></p>
            <div class="event-meta"><span>⌖ <?= e($event['location']) ?></span><span><?= max(0, (int)$event['seats_left']) ?> / <?= (int)$event['capacity'] ?> seats</span></div>
            <a class="card-link" href="event.php?id=<?= (int)$event['event_id'] ?>">View details <span>→</span></a>
        </div>
    </article>
<?php endforeach; ?>
</div>
<?php else: ?>
<div class="empty-state"><div class="empty-icon">⌕</div><h3>No events found</h3><p>Try another search term or come back later for new events.</p><a class="btn btn-primary" href="events.php">See all events</a></div>
<?php endif; ?>
<?php require 'includes/footer.php'; ?>
