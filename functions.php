<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('UPLPATH', 'img/');

$categories = [
    'misije' => 'Misije',
    'tehnologija' => 'Tehnologija',
    'edukacija' => 'Edukacija'
];

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function category_name($slug) {
    global $categories;
    return $categories[$slug] ?? 'Nepoznata kategorija';
}

function is_admin() {
    return isset($_SESSION['user']) && (int) $_SESSION['user']['razina'] === 1;
}

function app_header($title = 'Croatian Space Agency') {
    global $categories;
    $activeUser = $_SESSION['user']['korisnicko_ime'] ?? '';
    ?>
    <!DOCTYPE html>
    <html lang="hr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo e($title); ?></title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
    <header class="site-header">
        <div class="topbar">
            <a class="brand" href="index.php">
                <span class="brand-mark">CSA</span>
                <span>
                    <strong>Croatian Space Agency</strong>
                    <small>Hrvatska svemirska inicijativa</small>
                </span>
            </a>
            <div class="user-status">
                <?php if ($activeUser): ?>
                    <span><?php echo e($activeUser); ?></span>
                    <a href="odjava.php">Odjava</a>
                <?php else: ?>
                    <a href="administrator.php">Prijava</a>
                <?php endif; ?>
            </div>
        </div>

        <nav class="main-nav" aria-label="Glavna navigacija">
            <ul>
                <li><a href="index.php">Naslovnica</a></li>
                <?php foreach ($categories as $slug => $name): ?>
                    <li><a href="kategorija.php?id=<?php echo e($slug); ?>"><?php echo e($name); ?></a></li>
                <?php endforeach; ?>
                <li><a href="unos.php">Unos</a></li>
                <li><a href="administrator.php">Administracija</a></li>
                <li><a href="registracija.php">Registracija</a></li>
            </ul>
        </nav>
    </header>

    <main class="page">
    <?php
}

function app_footer() {
    ?>
    </main>

    <footer class="site-footer">
        <p>Dominik Cvijanović · dcvijanov@tvz.hr · 2026.</p>
    </footer>
    </body>
    </html>
    <?php
}

function fallback_image_for_title($title) {
    $title = (string) $title;
    $lower = function_exists('mb_strtolower') ? mb_strtolower($title, 'UTF-8') : strtolower($title);

    $fallbacks = [
        'perun-i' => 'perun-i-priprema.png',
        'balonsk' => 'balonska-misija-lika.png',
        'satelitske podatke' => 'centar-satelitskih-podataka.png',
        'svemirskog vremena' => 'svemirsko-vrijeme.png',
        'svemirsko vrijeme' => 'svemirsko-vrijeme.png',
        'rover' => 'lunarni-rover-ucenici.png',
        'učenici' => 'lunarni-rover-ucenici.png',
        'ucenici' => 'lunarni-rover-ucenici.png',
        'anten' => 'antena-za-satelit.png',
        'arhivirana' => 'interna-obavijest.png',
        'testnom unosu' => 'interna-obavijest.png'
    ];

    foreach ($fallbacks as $needle => $filename) {
        if (strpos($lower, $needle) !== false && file_exists(UPLPATH . $filename)) {
            return $filename;
        }
    }

    return file_exists(UPLPATH . 'default-space-agency.png') ? 'default-space-agency.png' : '';
}

function image_block($image, $alt, $class = '') {
    $image = basename((string) $image);
    $path = UPLPATH . $image;

    if ($image === '' || !file_exists($path)) {
        $image = fallback_image_for_title($alt);
        $path = UPLPATH . $image;
    }

    if ($image !== '' && file_exists($path)) {
        echo '<img class="' . e($class) . '" src="' . e($path) . '" alt="' . e($alt) . '">';
    } else {
        echo '<div class="image-placeholder ' . e($class) . '"><span>CSA</span></div>';
    }
}

function save_uploaded_image($field, $existing = '') {
    if (!isset($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) {
        return $existing;
    }

    if ($_FILES[$field]['error'] !== UPLOAD_ERR_OK) {
        return $existing;
    }

    if (!is_dir(UPLPATH)) {
        mkdir(UPLPATH, 0755, true);
    }

    $tmp = $_FILES[$field]['tmp_name'];
    $mime = mime_content_type($tmp);

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif'
    ];

    if (!isset($allowed[$mime])) {
        return $existing;
    }

    $filename = uniqid('csa_', true) . '.' . $allowed[$mime];
    $target = UPLPATH . $filename;

    if (move_uploaded_file($tmp, $target)) {
        return $filename;
    }

    return $existing;
}

function article_card($row) {
    ?>
    <article class="news-card">
        <a class="card-image" href="clanak.php?id=<?php echo (int) $row['id']; ?>">
            <?php image_block($row['slika'], $row['naslov'], 'card-img'); ?>
        </a>
        <div class="card-body">
            <span class="meta"><?php echo e(date('d.m.Y.', strtotime($row['datum']))); ?> · <?php echo e(category_name($row['kategorija'])); ?></span>
            <h3><a href="clanak.php?id=<?php echo (int) $row['id']; ?>"><?php echo e($row['naslov']); ?></a></h3>
            <p><?php echo e($row['sazetak']); ?></p>
        </div>
    </article>
    <?php
}
?>