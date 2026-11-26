<?php
require_once 'includes/functions.php';
$page_title = 'Find your next campus experience';
$base_path = '';
$stmt = $pdo->query("SELECT e.*, (e.capacity - COUNT(r.registration_id)) AS seats_left
    FROM events e LEFT JOIN registrations r ON e.event_id = r.event_id
    WHERE e.event_date >= CURDATE() AND e.status = 'published'
    GROUP BY e.event_id ORDER BY e.event_date, e.event_time LIMIT 3");
$featured_events = $stmt->fetchAll();
require 'includes/header.php';
?>
<section class="hero">
    <div class="hero-copy">
        <span class="eyebrow">YOUR CAMPUS, YOUR COMMUNITY</span>
        <h1>Your campus. Your events. <span>Your moment!</span></h1>
        <p>From sports matches to cultural nights, discover the events that bring your campus to life. Find your favourite and save your seat.</p>
        <div class="hero-actions">
            <a class="btn btn-primary" href="events.php">Explore upcoming events <span>→</span></a>
            <?php if (!is_logged_in()): ?><a class="btn btn-ghost" href="register.php">Join CampusConnect</a><?php endif; ?>
        </div>
        <div class="hero-note"><span class="pulse-dot"></span> One place for campus opportunities</div>
    </div>
    <div class="hero-art" aria-label="Campus event illustration">
        <div class="art-orbit orbit-one"></div><div class="art-orbit orbit-two"></div>
        <div class="art-card art-card-main"><div class="art-icon">🎉</div><p class="art-small">CAMPUS EVENTS</p><h3>Make memories.<br>Join the fun!</h3><div class="art-lines"><i></i><i></i><i></i></div></div>
        <div class="floating-tag tag-top">🎭 Culture & creativity</div>
        <div class="floating-tag tag-bottom">🏆 Play. Cheer. Celebrate.</div>
    </div>
</section>
<section class="section">
    <div class="section-heading"><div><span class="eyebrow">WHAT'S HAPPENING</span><h2>Featured upcoming events</h2></div><a class="text-link" href="events.php">View all events →</a></div>
    <?php if ($featured_events): ?>
    <div class="event-grid">
        <?php foreach ($featured_events as $event): ?>
        <article class="event-card">
            <div class="event-banner"><span class="event-symbol"><?= e(event_icon($event['category'])) ?></span><span class="category-pill"><?= e($event['category']) ?></span></div>
            <div class="event-content">
                <div class="event-date"><?= date('D, M j, Y', strtotime($event['event_date'])) ?> · <?= date('g:i A', strtotime($event['event_time'])) ?></div>
                <h3><?= e($event['event_name']) ?></h3><p><?= e(mb_strimwidth($event['description'], 0, 105, '…')) ?></p>
                <div class="event-meta"><span>⌖ <?= e($event['location']) ?></span><span><?= max(0, (int)$event['seats_left']) ?> seats left</span></div>
                <a class="card-link" href="event.php?id=<?= (int)$event['event_id'] ?>">View details <span>→</span></a>
            </div>
        </article>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
        <div class="empty-state"><div class="empty-icon">🎈</div><h3>New events are on the way</h3><p>There are no published upcoming events right now. Please check again soon.</p></div>
    <?php endif; ?>
</section>
<section class="feature-strip">
    <div><span class="feature-number">01</span><h3>Discover</h3><p>Browse all upcoming university events in one organized place.</p></div>
    <div><span class="feature-number">02</span><h3>Register</h3><p>Reserve your place with a simple, secure registration.</p></div>
    <div><span class="feature-number">03</span><h3>Participate</h3><p>Keep track of your registrations and manage your plans.</p></div>
</section>
<?php require 'includes/footer.php'; ?>
