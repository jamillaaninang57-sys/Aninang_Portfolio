<?php
require __DIR__ . '/inc/bootstrap.php';
$page_id = 'home';
$page_title = 'Home';

$nProjects = count_rows($conn, 'projects');
$nCerts    = count_rows($conn, 'certifications');
$nSkills   = count_rows($conn, 'skills');

// Home description: its own text (Dashboard > About > Home description).
// Falls back to the first paragraph of "About me" if it is empty.
$intro = '';
if (!empty($info['home_intro'])) {
    $intro = trim($info['home_intro']);
} elseif (!empty($info['about_me'])) {
    $intro = trim(preg_split('/\R\R/', $info['about_me'])[0]);
}
if (mb_strlen($intro) > 520) $intro = rtrim(mb_substr($intro, 0, 517)) . '…';
$words = array_values(array_filter([
    $info['job_title'] ?? '',
    !empty($info['address']) ? 'Based in ' . short_location($info['address']) : '',
]));
include __DIR__ . '/inc/header.php';
?>
<section class="hero">
    <div class="hero-text">
        <span class="hello"><span class="wave">👋</span> Welcome to my portfolio</span>
        <h1><?= $info ? e($info['full_name']) : 'My Portfolio' ?></h1>
        <?php if ($words): ?>
            <p class="role"><span class="typed" id="typed" data-words="<?= e(json_encode($words)) ?>"><?= e($words[0]) ?></span></p>
        <?php endif; ?>
        <?php if ($intro !== ''): ?>
            <p class="hero-desc"><?= e($intro) ?> <a class="more-link" href="about.php">Read more</a></p>
        <?php elseif (!$info): ?>
            <p class="hero-desc">Personal information has not been added yet. Log in as admin to add it.</p>
        <?php endif; ?>
        <?php if ($info): ?>
        <ul class="chips">
            <li><i class="fa-solid fa-envelope"></i><?= e($info['email']) ?></li>
            <?php if ($info['phone']): ?><li><i class="fa-solid fa-phone"></i><?= e($info['phone']) ?></li><?php endif; ?>
        </ul>
        <?php endif; ?>
        <div class="hero-actions">
            <a href="about.php" class="btn btn-primary btn-know">Let&rsquo;s Get to Know Me <i class="fa-solid fa-arrow-right"></i>
                <svg class="ticks" viewBox="0 0 28 28" aria-hidden="true"><path d="M3 17l6 2M6 8l5 4M16 2l1 6"/></svg>
            </a>
        </div>
    </div>
    <div class="hero-photo">
        <div class="arch-back"></div>
        <div class="ring"></div>
        <?php if (!empty($info['photo'])): ?>
            <img class="photo" src="<?= e($info['photo']) ?>" alt="<?= e($name) ?>">
        <?php else: ?>
            <div class="photo no-photo"><i class="fa-solid fa-user"></i></div>
        <?php endif; ?>
        <span class="badge k1"><i class="fa-solid fa-code"></i></span>
        <span class="badge k2"><i class="fa-solid fa-heart"></i></span>
        <span class="badge k3"><i class="fa-solid fa-star"></i></span>
        <?php if (!empty($info['address'])): ?>
            <span class="loc-chip"><i class="fa-solid fa-location-dot"></i><?= e(short_location($info['address'])) ?></span>
        <?php endif; ?>
    </div>
</section>

<div class="quick pop">
    <a href="projects.php" style="--i:0"><div class="ico"><i class="fa-solid fa-folder-open"></i></div><strong>Projects</strong><small><?= $nProjects ?> activity folder<?= $nProjects === 1 ? '' : 's' ?></small></a>
    <a href="resume.php" style="--i:1"><div class="ico"><i class="fa-solid fa-file-lines"></i></div><strong>Resume</strong><small>Education, experience &amp; more</small></a>
    <a href="certificates.php" style="--i:2"><div class="ico"><i class="fa-solid fa-award"></i></div><strong>Certificates</strong><small><?= $nCerts ?> earned</small></a>
    <a href="skills.php" style="--i:3"><div class="ico"><i class="fa-solid fa-wand-magic-sparkles"></i></div><strong>Skills</strong><small><?= $nSkills ?> skill<?= $nSkills === 1 ? '' : 's' ?></small></a>
</div>
<?php include __DIR__ . '/inc/footer.php'; ?>
