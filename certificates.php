<?php
require __DIR__ . '/inc/bootstrap.php';
$page_id = 'certificates';
$page_title = 'Certificates';
$certs = $conn->query('SELECT * FROM certifications ORDER BY date_issued DESC');
include __DIR__ . '/inc/header.php';

page_head('Certificates', 'My awards, trainings and certificates. Click a certificate to see it bigger.');

// Showcase: 1 big picture (change them in Dashboard > About details > Certificates showcase)
$isAdmin = !empty($_SESSION['admin_id']);
$slots = [];
$sr = $conn->query("SELECT * FROM profile_items WHERE section='cert_showcase' ORDER BY sort_order, id LIMIT 1");
while ($r = $sr->fetch_assoc()) { $slots[] = $r; }

function showcase_slot($sl, $isAdmin) {
    if ($sl && !empty($sl['photo'])) {
        $cap = $sl['title'] !== '' ? '<figcaption><strong>' . e($sl['title']) . '</strong>' . ($sl['body'] ? '<span>' . e($sl['body']) . '</span>' : '') . '</figcaption>' : '';
        return '<figure class="pframe"><a class="ptile has" href="' . e($sl['photo']) . '" data-lightbox="showcase" data-caption="' . e($sl['title']) . '"><img src="' . e($sl['photo']) . '" alt="' . e($sl['title']) . '" loading="lazy"></a>' . $cap . '</figure>';
    }
    if ($isAdmin) {
        $href = $sl ? 'admin/about_item_form.php?id=' . (int)$sl['id'] : 'admin/about_item_form.php?section=cert_showcase';
        return '<figure class="pframe"><a class="ptile" href="' . $href . '"><i class="fa-solid fa-camera"></i><small>Add photo</small></a></figure>';
    }
    return '<figure class="pframe"><div class="ptile"><i class="fa-regular fa-image"></i></div></figure>';
}
?>
<section class="cert-showcase pop">
    <div class="showcase-big"><?= showcase_slot($slots[0] ?? null, $isAdmin) ?></div>
</section>
<h2 class="sub-title">All certificates</h2>
<?php if ($certs->num_rows === 0): ?>
    <p class="empty">No certificates added yet.</p>
<?php else: ?>
    <div class="cert-grid pop">
    <?php $i = 0; while ($c = $certs->fetch_assoc()): $kind = $c['file_path'] ? file_kind($c['file_path']) : 'none'; ?>
        <div class="cert" data-tilt style="--i:<?= $i++ ?>">
            <?php if ($kind === 'image'): ?>
                <a class="cert-img" href="<?= e($c['file_path']) ?>" data-lightbox="certs" data-caption="<?= e($c['title']) ?>"><img src="<?= e($c['file_path']) ?>" alt="<?= e($c['title']) ?>" loading="lazy"></a>
            <?php elseif ($kind === 'pdf'): ?>
                <a class="cert-img" href="<?= e($c['file_path']) ?>" target="_blank" rel="noopener"><div class="big-icon"><i class="fa-solid fa-file-pdf"></i></div></a>
            <?php else: ?>
                <div class="cert-img"><div class="big-icon"><i class="fa-solid fa-award"></i></div></div>
            <?php endif; ?>
            <div class="cert-body">
                <h3><?= e($c['title']) ?></h3>
                <div class="issuer"><?= e($c['issuer']) ?><?= $c['date_issued'] ? ' · ' . e(cert_date($c['date_issued'])) : '' ?></div>
                <?php if ($kind === 'pdf' || $c['credential_url']): ?>
                <div class="cert-links">
                    <?php if ($kind === 'pdf'): ?><a href="<?= e($c['file_path']) ?>" target="_blank" rel="noopener"><i class="fa-solid fa-file-pdf"></i> Open PDF</a><?php endif; ?>
                    <?php if ($c['credential_url']): ?><a href="<?= e($c['credential_url']) ?>" target="_blank" rel="noopener"><i class="fa-solid fa-arrow-up-right-from-square"></i> View credential</a><?php endif; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    <?php endwhile; ?>
    </div>
<?php endif; ?>
<?php include __DIR__ . '/inc/footer.php'; ?>
