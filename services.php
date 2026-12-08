<?php
require __DIR__ . '/inc/bootstrap.php';
$page_id = 'services';
$page_title = 'Services';
$services = $conn->query('SELECT * FROM services ORDER BY id');
$icons = ['fa-laptop-code', 'fa-id-card', 'fa-pen-to-square', 'fa-palette', 'fa-briefcase'];
include __DIR__ . '/inc/header.php';

page_head('Services', 'Need a simple website? I can build it for you.');
?>
<?php if ($services->num_rows === 0): ?>
    <p class="empty">No services added yet.</p>
<?php else: ?>
    <div class="card-grid pop">
    <?php $i = 0; while ($s = $services->fetch_assoc()): ?>
        <div class="info-card" style="--i:<?= $i ?>">
            <div class="mini-icon"><i class="fa-solid <?= $icons[$i % count($icons)] ?>"></i></div>
            <h3><?= e($s['title']) ?></h3>
            <p><?= e($s['description']) ?></p>
        </div>
    <?php $i++; endwhile; ?>
    </div>
<?php endif; ?>

<?php if ($info): ?>
<div class="note pop" style="margin-top: 36px; text-align: center; --i: 4">
    <h3 style="justify-content: center"><i class="fa-solid fa-comments"></i> Want a website?</h3>
    <p style="white-space: normal; margin-bottom: 18px">Send me a message and tell me what kind of website you need. I will get back to you.</p>
    <div class="hero-actions" style="justify-content: center">
        <a class="btn btn-primary" href="mailto:<?= e($info['email']) ?>"><i class="fa-solid fa-envelope"></i> Email me</a>
        <?php if ($info['phone']): ?><a class="btn btn-ghost" href="tel:<?= e(preg_replace('/\s+/', '', $info['phone'])) ?>"><i class="fa-solid fa-phone"></i> <?= e($info['phone']) ?></a><?php endif; ?>
    </div>
</div>
<?php endif; ?>
<?php include __DIR__ . '/inc/footer.php'; ?>
