<?php
require __DIR__ . '/inc/bootstrap.php';
$page_id = 'projects';
$page_title = 'Projects';
$rows = $conn->query('SELECT p.*, (SELECT COUNT(*) FROM project_files f WHERE f.project_id = p.id) AS file_count
                      FROM projects p ORDER BY p.project_date DESC, p.id DESC');
include __DIR__ . '/inc/header.php';

page_head('Projects', 'One folder for every activity. Open a folder to see the problem and my work.');
?>
<?php if ($rows->num_rows === 0): ?>
    <p class="empty">No project folders yet.</p>
<?php else: ?>
    <div class="folder-grid pop">
    <?php $i = 0; while ($p = $rows->fetch_assoc()): ?>
        <a class="folder" href="project.php?id=<?= (int)$p['id'] ?>" style="--i:<?= $i++ ?>" aria-label="Open folder: <?= e($p['title']) ?>">
            <div class="folder-back"></div>
            <div class="paper-sheet p2"></div>
            <div class="paper-sheet p1"></div>
            <div class="folder-front">
                <h3><?= e($p['title']) ?></h3>
                <div class="folder-meta">
                    <span><i class="fa-regular fa-file"></i> <?= (int)$p['file_count'] ?> file<?= (int)$p['file_count'] === 1 ? '' : 's' ?></span>
                    <?= $p['project_date'] ? e(date('M Y', strtotime($p['project_date']))) : '' ?>
                </div>
            </div>
        </a>
    <?php endwhile; ?>
    </div>
<?php endif; ?>
<?php include __DIR__ . '/inc/footer.php'; ?>
