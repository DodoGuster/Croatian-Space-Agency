<?php
require 'connect.php';
require 'functions.php';

$title = trim($_POST['title'] ?? '');
$about = trim($_POST['about'] ?? '');
$content = trim($_POST['content'] ?? '');
$category = $_POST['category'] ?? '';
$archive = isset($_POST['archive']) ? 1 : 0;
$date = date('Y-m-d');
$errors = [];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $errors[] = 'Obrazac nije poslan ispravnom metodom.';
}

if ($title === '') {
    $errors[] = 'Naslov je obavezan.';
}

if ($about === '') {
    $errors[] = 'Sažetak je obavezan.';
}

if ($content === '') {
    $errors[] = 'Tekst vijesti je obavezan.';
}

if (!array_key_exists($category, $categories)) {
    $errors[] = 'Kategorija nije ispravna.';
}

$picture = save_uploaded_image('picture');

if (!$errors) {
    $stmt = mysqli_prepare($dbc, "INSERT INTO vijesti (datum, naslov, sazetak, tekst, slika, kategorija, arhiva) VALUES (?, ?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, 'ssssssi', $date, $title, $about, $content, $picture, $category, $archive);
    mysqli_stmt_execute($stmt);
    $insertId = mysqli_insert_id($dbc);
    mysqli_stmt_close($stmt);
}

app_header('Pregled unesene vijesti');
?>

<?php if ($errors): ?>
    <section class="notice">
        <h1>Unos nije spremljen</h1>

        <?php foreach ($errors as $error): ?>
            <p class="error"><?php echo e($error); ?></p>
        <?php endforeach; ?>

        <a class="button" href="unos.php">Povratak na unos</a>
    </section>
<?php else: ?>
    <article class="article-full">
        <div class="article-hero">
            <?php image_block($picture, $title, 'article-img'); ?>
        </div>

        <div class="article-content">
            <span class="meta">
                <?php echo e(date('d.m.Y.', strtotime($date))); ?> ·
                <?php echo e(category_name($category)); ?>
            </span>

            <h1><?php echo e($title); ?></h1>
            <p class="article-lead"><?php echo e($about); ?></p>

            <div class="article-text">
                <?php echo nl2br(e($content)); ?>
            </div>

            <div class="form-actions">
                <?php if ($archive === 0): ?>
                    <a class="button" href="clanak.php?id=<?php echo (int) $insertId; ?>">Otvori članak</a>
                <?php endif; ?>

                <a class="button secondary" href="index.php">Naslovnica</a>
            </div>
        </div>
    </article>
<?php endif; ?>

<?php
app_footer();
mysqli_close($dbc);
?>