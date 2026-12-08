<?php
require __DIR__ . '/inc/bootstrap.php';
$page_id = 'skills';
$page_title = 'Skills';
$skills = $conn->query('SELECT * FROM skills ORDER BY category, proficiency DESC');
$groups = [];
while ($s = $skills->fetch_assoc()) { $groups[$s['category']][] = $s; }
$catIcons = ['Computer' => 'fa-laptop-code', 'Soft Skills' => 'fa-people-group', 'Technical' => 'fa-gears', 'Language' => 'fa-language'];
include __DIR__ . '/inc/header.php';

page_head('Skills', 'The tools and technologies I work with.');
?>
<?php if (!$groups): ?>
    <p class="empty">No skills added yet.</p>
<?php else: ?>
    <div class="skill-groups pop">
    <?php $i = 0; foreach ($groups as $cat => $list): ?>
        <div class="skill-box" data-inview style="--i:<?= $i++ ?>">
            <h3><i class="fa-solid <?= e($catIcons[$cat] ?? 'fa-star') ?>"></i><?= e($cat) ?></h3>
            <?php foreach ($list as $s): ?>
                <div class="skill">
                    <div class="skill-top"><span><?= e($s['skill_name']) ?></span><span><?= (int)$s['proficiency'] ?>%</span></div>
                    <div class="bar"><span style="--w: <?= (int)$s['proficiency'] ?>%"></span></div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endforeach; ?>
    </div>
<?php endif; ?>
<?php include __DIR__ . '/inc/footer.php'; ?>
