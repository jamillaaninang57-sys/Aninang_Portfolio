<?php
require __DIR__ . '/inc/bootstrap.php';
$page_id = 'resume';
$page_title = 'Resume';

$work   = $conn->query("SELECT * FROM experience WHERE entry_type='Work' ORDER BY start_date DESC");
$edu    = $conn->query("SELECT * FROM experience WHERE entry_type='Education' ORDER BY start_date ASC");
$ach    = $conn->query("SELECT * FROM profile_items WHERE section='achievement' ORDER BY sort_order, id");
$refs   = $conn->query("SELECT * FROM profile_items WHERE section='reference' ORDER BY sort_order, id");
$nAwards = count_rows($conn, 'certifications');
$skills = $conn->query('SELECT * FROM skills ORDER BY proficiency DESC, skill_name');
$certs  = $conn->query("SELECT title, issuer, date_issued FROM certifications WHERE issuer LIKE 'TESDA%' ORDER BY date_issued DESC");
include __DIR__ . '/inc/header.php';

page_head('Resume', 'Everything in one page. Download it or print it.');
?>
<div class="resume-actions">
    <?php if ($resume): ?>
        <a class="btn btn-primary" href="<?= e($resume['file_path']) ?>" target="_blank" rel="noopener"><i class="fa-solid fa-download"></i> Download PDF</a>
    <?php endif; ?>
    <button class="btn btn-ghost" type="button" onclick="window.print()"><i class="fa-solid fa-print"></i> Print</button>
</div>

<article class="paper">
    <aside>
        <?php $rp = !empty($info['resume_photo']) ? $info['resume_photo'] : 'assets/formal.jpg'; ?>
        <?php if (is_file(__DIR__ . '/' . $rp)): ?><img class="r-photo" src="<?= e($rp) ?>" alt="<?= e($name) ?>"><?php endif; ?>
        <h2><?= e($name) ?></h2>
        <?php if (!empty($info['job_title'])): ?><p class="r-role"><?= e($info['job_title']) ?></p><?php endif; ?>

        <?php if ($info): ?>
        <h3>Contact</h3>
        <ul class="r-contact">
            <li><i class="fa-solid fa-envelope"></i><span><?= e($info['email']) ?></span></li>
            <?php if ($info['phone']): ?><li><i class="fa-solid fa-phone"></i><span><?= e($info['phone']) ?></span></li><?php endif; ?>
            <?php if ($info['address']): ?><li><i class="fa-solid fa-location-dot"></i><span><?= e($info['address']) ?></span></li><?php endif; ?>
            <?php if ($info['birthdate']): ?><li><i class="fa-solid fa-cake-candles"></i><span><?= e(date('F j, Y', strtotime($info['birthdate']))) ?></span></li><?php endif; ?>
        </ul>
        <?php endif; ?>

        <?php if ($skills->num_rows): ?>
        <h3>Skills</h3>
        <div data-inview>
        <?php while ($s = $skills->fetch_assoc()): ?>
            <div class="r-skill"><?= e($s['skill_name']) ?><div class="bar"><span style="--w: <?= (int)$s['proficiency'] ?>%"></span></div></div>
        <?php endwhile; ?>
        </div>
        <?php endif; ?>
    </aside>

    <div class="paper-main">
        <?php $summary = trim((string)($info['resume_summary'] ?? '')); if ($summary === '') $summary = trim(preg_split('/\R\R/', (string)($info['about_me'] ?? ''))[0]); ?>
        <?php if ($summary !== ''): ?>
        <section>
            <h3 class="sec">Professional summary</h3>
            <p class="r-summary"><?= e($summary) ?></p>
        </section>
        <?php endif; ?>

        <?php foreach ([['Educational background', $edu, 'No education added yet.'], ['Work experience', $work, 'No work experience added yet.']] as [$label, $res, $emptyMsg]): ?>
        <section>
            <h3 class="sec"><?= $label ?></h3>
            <?php if ($res->num_rows === 0): ?>
                <p class="empty"><?= $emptyMsg ?></p>
            <?php else: while ($r = $res->fetch_assoc()): ?>
                <div class="r-item">
                    <h4><?= e($r['title']) ?></h4>
                    <div class="org"><?= e($r['organization']) ?></div>
                    <div class="when"><?= e(period($r)) ?></div>
                    <?php if ($r['description'] !== ''): ?><p><?= e($r['description']) ?></p><?php endif; ?>
                </div>
            <?php endwhile; endif; ?>
        </section>
        <?php endforeach; ?>

        <?php if ($certs->num_rows): ?>
        <section>
            <h3 class="sec">Training and certifications</h3>
            <ul class="r-list">
            <?php while ($c = $certs->fetch_assoc()): ?>
                <li><span><strong><?= e($c['title']) ?></strong> · <?= e($c['issuer']) ?></span><small><?= e(cert_date($c['date_issued'])) ?></small></li>
            <?php endwhile; ?>
            </ul>
        </section>
        <?php endif; ?>

        <?php if ($ach->num_rows || $nAwards): ?>
        <section>
            <h3 class="sec">Achievements</h3>
            <ul class="r-list">
            <?php while ($a = $ach->fetch_assoc()): ?>
                <li><span><strong><?= e($a['title']) ?></strong><?= $a['body'] ? ' · ' . e($a['body']) : '' ?></span></li>
            <?php endwhile; ?>
            <?php if ($nAwards): ?><li><span>See all my awards and certificates on the <a href="certificates.php" style="color: var(--pink-600); font-weight: 600">Certificates page</a></span></li><?php endif; ?>
            </ul>
        </section>
        <?php endif; ?>

        <?php if ($refs->num_rows): ?>
        <section>
            <h3 class="sec">References</h3>
            <?php while ($rf = $refs->fetch_assoc()): ?>
                <div class="r-item">
                    <h4><?= e($rf['title']) ?></h4>
                    <?php if ($rf['body']): ?><div class="org" style="font-weight: 500"><?= e($rf['body']) ?></div><?php endif; ?>
                </div>
            <?php endwhile; ?>
        </section>
        <?php endif; ?>
    </div>
</article>
<?php include __DIR__ . '/inc/footer.php'; ?>
