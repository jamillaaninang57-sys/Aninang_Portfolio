<?php
require __DIR__ . '/inc/bootstrap.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $conn->prepare('SELECT * FROM projects WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$p = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$p) { header('Location: projects.php'); exit; }

$stmt = $conn->prepare('SELECT * FROM project_files WHERE project_id = ? ORDER BY id');
$stmt->bind_param('i', $id);
$stmt->execute();
$files = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
// A cover image uploaded the old way still shows up as the first file.
if (!empty($p['image'])) array_unshift($files, ['original_name' => 'Cover image', 'file_path' => $p['image']]);

$page_id = 'projects';
$page_title = $p['title'];
include __DIR__ . '/inc/header.php';
?>
<nav class="crumbs" aria-label="Folder path">
    <i class="fa-solid fa-folder-open"></i>
    <a href="projects.php">Projects</a>
    <i class="fa-solid fa-chevron-right"></i>
    <span><?= e($p['title']) ?></span>
</nav>
<?php page_head($p['title'], $p['project_date'] ? date('F Y', strtotime($p['project_date'])) : ''); ?>
<?php if ($p['tech_used']): ?>
    <div class="tags" style="margin: -20px 0 30px">
        <?php foreach (explode(',', $p['tech_used']) as $t): if (trim($t) !== ''): ?><span><?= e(trim($t)) ?></span><?php endif; endforeach; ?>
    </div>
<?php endif; ?>

<div class="detail-grid pop">
    <div class="note problem" style="--i:0">
        <h3><i class="fa-solid fa-circle-question"></i> The problem</h3>
        <p><?= $p['problem'] ? e($p['problem']) : 'No problem statement added yet.' ?></p>
    </div>
    <div class="note" style="--i:1">
        <h3><i class="fa-solid fa-lightbulb"></i> What I did</h3>
        <p><?= e($p['description']) ?></p>
        <?php if ($p['project_link']): ?>
            <a class="proj-link" href="<?= e($p['project_link']) ?>" target="_blank" rel="noopener">View project <i class="fa-solid fa-arrow-up-right-from-square"></i></a>
        <?php endif; ?>
    </div>
</div>

<h2 class="sub-title" style="margin-top: 10px">Files in this folder</h2>
<?php if (!$files): ?>
    <p class="empty">This folder is empty for now.</p>
<?php else: ?>
    <div class="file-grid pop">
    <?php foreach ($files as $i => $f): $kind = file_kind($f['file_path']); ?>
        <?php if ($kind === 'image'): ?>
            <a class="file-card" style="--i:<?= $i ?>" href="<?= e($f['file_path']) ?>" data-lightbox="folder" data-caption="<?= e($f['original_name']) ?>">
                <img class="thumb" src="<?= e($f['file_path']) ?>" alt="<?= e($f['original_name']) ?>" loading="lazy">
                <div class="cap"><strong><?= e($f['original_name']) ?></strong><small>Image</small></div>
            </a>
        <?php else: ?>
            <a class="file-card" style="--i:<?= $i ?>" href="<?= e($f['file_path']) ?>" <?= $kind === 'pdf' ? 'target="_blank" rel="noopener"' : 'download="' . e($f['original_name']) . '"' ?>>
                <div class="thumb icon"><i class="fa-solid <?= file_icon($f['file_path']) ?>"></i></div>
                <div class="cap"><strong><?= e($f['original_name']) ?></strong><small><?= $kind === 'pdf' ? 'Open PDF' : 'Download' ?> · <?= e(file_size_label($f['file_path'])) ?></small></div>
            </a>
        <?php endif; ?>
    <?php endforeach; ?>
    </div>
<?php endif; ?>
<?php include __DIR__ . '/inc/footer.php'; ?>
