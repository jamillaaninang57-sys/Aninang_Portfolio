<?php
// Database connection (edit if your MySQL has a password)
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'portfolio_db';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $ex) {
    die('Database connection failed. Check config.php and make sure portfolio_db is imported.');
}

// Escape output to prevent XSS
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// image | pdf | file  (decided by the file extension)
function file_kind($path) {
    $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
    if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true)) return 'image';
    if ($ext === 'pdf') return 'pdf';
    return 'file';
}

function file_icon($path) {
    $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
    $map = ['pdf' => 'fa-file-pdf', 'zip' => 'fa-file-zipper', 'docx' => 'fa-file-word', 'pptx' => 'fa-file-powerpoint',
            'xlsx' => 'fa-file-excel', 'sql' => 'fa-database', 'txt' => 'fa-file-lines'];
    return $map[$ext] ?? 'fa-file';
}

// Certificate date is optional. Returns '' when there is none.
function cert_date($d, $fmt = 'M Y') {
    return $d ? date($fmt, strtotime($d)) : '';
}

// Sections for the extra "About me" details (and the resume's Achievements / References).
function about_sections() {
    return [
        'hobbies'     => ['Hobbies',            'fa-heart'],
        'travel'      => ['Places I want to visit', 'fa-plane-departure'],
        'bag'         => ["What's in my bag",  'fa-bag-shopping'],
        'food'        => ['Favorite food',      'fa-utensils'],
        'dream'       => ['Dreams and goals',   'fa-bullseye'],
        'fun'         => ['Fun facts',          'fa-face-smile'],
        'cert_showcase' => ['Certificates showcase', 'fa-award'],
        'achievement' => ['Achievements (resume)', 'fa-trophy'],
        'reference'   => ['References (resume)',   'fa-address-book'],
    ];
}

// Sections that show photo frames instead of a text list.
function photo_sections() { return ['hobbies', 'travel', 'cert_showcase']; }

// Short place for the Home page: "Zone 1, Guilid2x, Palsong, Bula, Camarines Sur" -> "Palsong, Bula".
// (drops the street/zone at the front and the province at the end)
function short_location($address) {
    $parts = array_values(array_filter(array_map('trim', explode(',', (string)$address)), 'strlen'));
    $n = count($parts);
    if ($n >= 4) return $parts[$n - 3] . ', ' . $parts[$n - 2];
    if ($n === 3) return $parts[0] . ', ' . $parts[1];
    return implode(', ', $parts);
}
