<?php
require __DIR__ . '/inc/bootstrap.php';
$page_id = 'about';
$page_title = 'About';
$services = $conn->query('SELECT * FROM services ORDER BY id');
$hasAboutPhoto = !empty($info['about_photo']);
include __DIR__ . '/inc/header.php';

page_head('About me', 'A little about who I am and what I can do.');
?>
<div class="about-grid <?= $hasAboutPhoto ? '' : 'solo' ?>">
    <?php if ($hasAboutPhoto): ?>
        <div class="about-photo"><img src="<?= e($info['about_photo']) ?>" alt="<?= e($name) ?>"></div>
    <?php endif; ?>
    <div>
        <?php if ($info && $info['about_me'] !== ''): ?>
            <p class="about-text"><?= e($info['about_me']) ?></p>
        <?php else: ?>
            <p class="empty">Nothing here yet.</p>
        <?php endif; ?>
        <?php if ($info): ?>
        <ul class="facts">
            <?php if ($info['address']): ?><li><i class="fa-solid fa-location-dot"></i><?= e($info['address']) ?></li><?php endif; ?>
            <?php if ($info['birthdate']): ?><li><i class="fa-solid fa-cake-candles"></i><?= e(date('F j, Y', strtotime($info['birthdate']))) ?></li><?php endif; ?>
            <li><i class="fa-solid fa-envelope"></i><?= e($info['email']) ?></li>
        </ul>
        <?php endif; ?>
    </div>
</div>

<?php
// Icon for each tool in "What's in my bag" (matched by name)
function tool_icon($name) {
    $n = strtolower($name);
    $map = ['claude' => 'fa-solid fa-wand-magic-sparkles', 'deepseek' => 'fa-solid fa-brain', 'visual studio' => 'fa-solid fa-code', 'vs code' => 'fa-solid fa-code',
        'drive' => 'fa-brands fa-google-drive', 'docs' => 'fa-solid fa-file-lines', 'canva' => 'fa-solid fa-palette', 'pinterest' => 'fa-brands fa-pinterest',
        'capcut' => 'fa-solid fa-film', 'xampp' => 'fa-solid fa-server', 'phpmyadmin' => 'fa-solid fa-database', 'microsoft' => 'fa-brands fa-microsoft',
        'word' => 'fa-solid fa-file-word', 'chrome' => 'fa-brands fa-chrome', 'github' => 'fa-brands fa-github'];
    foreach ($map as $k => $v) { if (strpos($n, $k) !== false) return $v; }
    return 'fa-solid fa-screwdriver-wrench';
}
// Logos for "What's in my bag" (files in assets/logos, matched by tool name)
$bagPos = [[22,11],[8,23],[22,35],[8,47],[22,59],[8,71],[22,83],[78,11],[92,23],[78,35],[92,47],[78,59],[92,71],[78,83]];
function tool_logos($name) {
    $n = strtolower($name);
    $map = ['claude' => 'claude', 'deepseek' => 'deepseek', 'visual studio' => 'vscode', 'vs code' => 'vscode', 'vscode' => 'vscode',
        'drive' => 'gdrive', 'docs' => 'gdocs', 'canva' => 'canva', 'pinterest' => 'pinterest', 'capcut' => 'capcut', 'balsamiq' => 'balsamiq',
        'xampp' => 'xampp', 'phpmyadmin' => 'phpmyadmin', 'word' => 'word', 'powerpoint' => 'powerpoint', 'chrome' => 'chrome'];
    $files = [];
    foreach ($map as $k => $f) { if (strpos($n, $k) !== false && !in_array($f, $files, true)) $files[] = $f; }
    return array_values(array_filter($files, function ($f) { return is_file(__DIR__ . '/assets/logos/' . $f . '.svg'); }));
}
function bag_tile($it, $pos) {
    $logos = tool_logos($it['title']);
    $label = str_ireplace(['Microsoft ', ' and '], ['', ' & '], $it['title']);
    $style = $pos ? ' style="--x:' . (int)$pos[0] . '%;--y:' . (int)$pos[1] . '%;--d:' . (((int)$pos[0] + (int)$pos[1]) % 7) * 0.35 . 's"' : '';
    $h = '<div class="logo-tile' . ($pos ? '' : ' flow') . (count($logos) > 1 ? ' duo' : '') . '"' . $style . ' title="' . e($it['title'] . ($it['body'] ? ' - ' . $it['body'] : '')) . '">';
    $h .= '<span class="logo-box">';
    if ($logos) { foreach ($logos as $f) { $h .= '<img src="assets/logos/' . e($f) . '.svg" alt="' . e($it['title']) . '" loading="lazy">'; } }
    else { $h .= '<i class="' . e(tool_icon($it['title'])) . '"></i>'; }
    $h .= '</span><small>' . e($label) . '</small></div>';
    return $h;
}
$secs = about_sections(); unset($secs['achievement'], $secs['reference'], $secs['cert_showcase']);
// Display order: the three photo boxes first (hobbies, places, bag), then the text boxes (3 in a row).
$order = ['hobbies', 'travel', 'bag', 'food', 'dream', 'fun'];
$ordered = [];
foreach ($order as $k) { if (isset($secs[$k])) $ordered[$k] = $secs[$k]; }
foreach ($secs as $k => $v) { if (!isset($ordered[$k])) $ordered[$k] = $v; }
$secs = $ordered;
$byKey = [];
$res = $conn->query("SELECT * FROM profile_items WHERE section NOT IN ('achievement','reference','cert_showcase') ORDER BY sort_order, id");
while ($r = $res->fetch_assoc()) { $byKey[$r['section']][] = $r; }
$isAdmin = !empty($_SESSION['admin_id']);
$anyShown = false;
foreach ($secs as $k => $_) { if (!empty($byKey[$k]) || $isAdmin) { $anyShown = true; break; } }
?>
<?php
// ---------- More About Me (photo in the middle, arrows pointing to short blurbs) ----------
// Edit the blurbs below. Put *stars* around a word to make it bounce and get highlighted.
$moreBlurbs = [
    'l' => [
        '*Anime marathon* is my reward after every project.',
        'There&rsquo;s a *playlist* behind every line of code (even though I hate coding 😂).',
        '*Cookie*, my cat, is my official supervisor.',
    ],
    'r' => [
        'Fun fact: I *hate coding*, but I build websites anyway.',
        '*Eating* is a hobby, and I am very dedicated.',
        'Future me: *working abroad*, traveling, and spoiling my family.',
    ],
];
function more_wave($text) {
    $o = ''; $i = 0;
    foreach (preg_split('//u', $text, -1, PREG_SPLIT_NO_EMPTY) as $ch) {
        if ($ch === ' ') { $o .= '<span class="wv-sp"></span>'; continue; }
        $o .= '<span class="wv" style="--n:' . $i++ . '">' . e($ch) . '</span>';
    }
    return $o;
}
function more_blurb($raw, $d) {
    $k = 0;
    return preg_replace_callback('/\*(.+?)\*/u', function ($m) use ($d, &$k) {
        return '<mark class="mw" style="--d:' . round($d + 0.5 * $k++, 2) . 's">' . $m[1] . '</mark>';
    }, $raw);
}
// Three hand-drawn arrow shapes: top swoops down, middle waves, bottom swoops up.
$moreArrows = [
    ['M6 10 C34 4, 66 14, 90 40',               'M76.6 35.9 L90 40 L86.8 26.4'],
    ['M4 30 C26 12, 46 46, 70 28 C78 22, 86 24, 94 28', 'M81 28.8 L94 28 L86.8 17.1'],
    ['M6 46 C34 52, 66 42, 90 16',              'M76.6 20.1 L90 16 L86.8 29.6'],
];
function more_arrow($a, $k) {
    return '<svg class="marrow" style="--k:' . (int)$k . '" viewBox="0 0 100 56" aria-hidden="true" focusable="false">'
        . '<path class="ln" pathLength="1" d="' . $a[0] . '"/><path class="hd" d="' . $a[1] . '"/></svg>';
}
?>
<?php $anyShown = true; ?>
<?php if ($anyShown): ?>
<h2 class="sub-title">Get to know me</h2>
<div class="card-grid know-grid pop">
<?php $i = 0; foreach ($secs as $key => [$label, $icon]):
    $isPhoto = in_array($key, photo_sections(), true);
    $isWide  = $isPhoto || $key === 'bag'; ?>
    <?php if ($key === 'bag'): ?>
    <section class="info-card know-wide more-card" style="--i:<?= $i++ ?>" aria-labelledby="moreTitle">
        <svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
            <defs>
                <linearGradient id="mm-grad" x1="0" y1="0" x2="1" y2="1">
                    <stop offset="0" stop-color="#ffabca"/><stop offset="1" stop-color="#f0468a"/>
                </linearGradient>
            </defs>
        </svg>
        <h3 class="more-title" id="moreTitle" aria-label="More About Me"><span aria-hidden="true"><?= more_wave('More About Me') ?></span></h3>
        <div class="more-stage" data-inview>
            <div class="more-photo">
                <span class="star star-a"></span><span class="star star-b"></span>
                <img src="assets/more-about-me.jpg" alt="<?= e($name) ?>" loading="lazy">
            </div>
            <?php foreach (['l', 'r'] as $side): ?>
            <div class="more-col more-<?= $side ?>">
                <?php foreach ($moreBlurbs[$side] as $n => $raw): $k = $n + ($side === 'r' ? 3 : 0); ?>
                <div class="mblurb" style="--k:<?= $k ?>">
                    <p><?= more_blurb($raw, $k * 0.3) ?></p>
                    <?= more_arrow($moreArrows[$n], $k) ?>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>
    <?php if (!empty($byKey[$key])): ?>
    <div class="info-card know-card <?= $isWide ? 'know-wide' : '' ?> " style="--i:<?= $i++ ?>">
        <div class="know-head">
            <div class="mini-icon"><i class="fa-solid <?= $icon ?>"></i></div>
            <h3><?= e($label) ?></h3>
        </div>
        <?php if ($key === 'bag'): ?>
            <style>
            /* ---------- About: What's in my bag (sticker bag + logos around it) ---------- */
            .bag-stage { position: relative; height: 500px; }
            .bag-center { position: absolute; left: 50%; top: 50%; width: 230px; transform: translate(-50%, -50%) rotate(-3deg); }
            .bag-center img { display: block; width: 100%; height: auto; }
            .bag-text { position: absolute; left: 50%; top: 69.5%; transform: translate(-50%, -50%); text-align: center; font-family: 'Fraunces', serif; font-style: italic; font-size: 1.02rem; line-height: 1.15; color: #f6e6c8; text-shadow: 0 1px 1px rgba(60, 30, 10, .35); white-space: nowrap; }
            .logo-tile { position: absolute; left: var(--x); top: var(--y); transform: translate(-50%, -50%); display: flex; flex-direction: column; align-items: center; gap: 5px; width: 96px; text-align: center; animation: bagFloat 5s ease-in-out var(--d, 0s) infinite; }
            .logo-box { display: grid; grid-auto-flow: column; place-items: center; gap: 6px; width: 60px; height: 60px; background: #fff; border: 1px solid var(--line); border-radius: 18px; box-shadow: 0 8px 18px rgba(240, 70, 138, .14); transition: transform .3s var(--ease), box-shadow .3s; }
            .logo-tile:hover .logo-box { transform: scale(1.1) rotate(-3deg); box-shadow: 0 14px 28px rgba(240, 70, 138, .26); }
            .logo-box img { width: 33px; height: 33px; object-fit: contain; display: block; }
            .logo-box i { font-size: 1.5rem; color: var(--pink-600); }
            .logo-tile.duo .logo-box { width: 80px; padding: 0 8px; }
            .logo-tile.duo .logo-box img { width: 26px; height: 26px; }
            .logo-tile small { font: 600 .76rem/1.3 'DM Sans', sans-serif; color: var(--berry); }
            .bag-extra { display: flex; flex-wrap: wrap; justify-content: center; gap: 16px; margin-top: 8px; }
            .logo-tile.flow { position: static; transform: none; animation: none; }
            @keyframes bagFloat { 0%, 100% { transform: translate(-50%, -50%); } 50% { transform: translate(-50%, calc(-50% - 7px)); } }
            .logo-tile.flow { animation: none; }
            @media (max-width: 760px) {
              .bag-stage { height: auto; display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 18px 8px; justify-items: center; }
              .bag-center { position: relative; left: auto; top: auto; transform: rotate(-3deg); grid-column: 1 / -1; width: 200px; margin: 0 auto 8px; }
              .logo-tile { position: static; transform: none; animation: none; width: 100%; }
            }
            @media (prefers-reduced-motion: reduce) { .logo-tile { animation: none; } }
            </style>
            
            <?php $stageItems = array_slice($byKey[$key], 0, count($bagPos)); $extraItems = array_slice($byKey[$key], count($bagPos)); ?>
            <div class="bag-stage">
                <div class="bag-center">
                    <img src="assets/bag-sticker.png" alt="My bag" loading="lazy">
                    <span class="bag-text">What&rsquo;s in<br>my bag</span>
                </div>
                <?php foreach ($stageItems as $n => $it): echo bag_tile($it, $bagPos[$n]); endforeach; ?>
            </div>
            <?php if ($extraItems): ?><div class="bag-extra"><?php foreach ($extraItems as $it) echo bag_tile($it, null); ?></div><?php endif; ?>
        <?php elseif ($isPhoto): ?>
            <div class="photo-row">
            <?php foreach ($byKey[$key] as $it): ?>
                <figure class="pframe">
                    <?php if (!empty($it['photo'])): ?>
                        <a class="ptile has" href="<?= e($it['photo']) ?>" data-lightbox="<?= e($key) ?>" data-caption="<?= e($it['title']) ?>"><img src="<?= e($it['photo']) ?>" alt="<?= e($it['title']) ?>" loading="lazy"></a>
                    <?php elseif ($isAdmin): ?>
                        <a class="ptile" href="admin/about_item_form.php?id=<?= (int)$it['id'] ?>"><i class="fa-solid fa-camera"></i><small>Add photo</small></a>
                    <?php else: ?>
                        <div class="ptile"><i class="fa-regular fa-image"></i></div>
                    <?php endif; ?>
                    <?php if ($it['title'] !== '' || $it['body']): ?>
                        <figcaption><?php if ($it['title'] !== ''): ?><strong><?= e($it['title']) ?></strong><?php endif; ?><?php if ($it['body']): ?><span><?= e($it['body']) ?></span><?php endif; ?></figcaption>
                    <?php endif; ?>
                </figure>
            <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="know-list">
            <?php foreach ($byKey[$key] as $it): ?>
                <div class="know-item"><?php if ($it['title'] !== ''): ?><strong><?= e($it['title']) ?></strong><?php endif; ?><?php if ($it['body']): ?><p><?= e($it['body']) ?></p><?php endif; ?></div>
            <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    <?php elseif ($isAdmin): ?>
    <a class="info-card know-card know-empty <?= $isWide ? 'know-wide' : '' ?>" href="admin/about_item_form.php?section=<?= e($key) ?>" style="--i:<?= $i++ ?>">
        <div class="know-head">
            <div class="mini-icon"><i class="fa-solid <?= $icon ?>"></i></div>
            <h3><?= e($label) ?></h3>
        </div>
        <p>Only you can see this. Click to add your <?= e(strtolower($label)) ?>.</p>
    </a>
    <?php endif; ?>
<?php endforeach; ?>
</div>
<?php endif; ?>

<h2 class="sub-title">What I do</h2>
<?php if ($services->num_rows === 0): ?>
    <p class="empty">No services added yet.</p>
<?php else: ?>
    <div class="card-grid pop">
    <?php $i = 0; while ($s = $services->fetch_assoc()): ?>
        <div class="info-card" style="--i:<?= $i++ ?>">
            <div class="mini-icon"><i class="fa-solid fa-briefcase"></i></div>
            <h3><?= e($s['title']) ?></h3>
            <p><?= e($s['description']) ?></p>
        </div>
    <?php endwhile; ?>
    </div>
<?php endif; ?>
<?php include __DIR__ . '/inc/footer.php'; ?>
