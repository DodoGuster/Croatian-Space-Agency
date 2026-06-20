<?php
require 'connect.php';
require 'functions.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$stmt = mysqli_prepare($dbc, "SELECT * FROM vijesti WHERE id = ? AND arhiva = 0 LIMIT 1");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$article = mysqli_fetch_assoc($result);

app_header($article ? $article['naslov'] : 'Članak nije pronađen');
?>

<?php if ($article): ?>
    <article class="article-full">
        <div class="article-content article-intro">
            <span class="meta">
                <?php echo e(date('d.m.Y.', strtotime($article['datum']))); ?> ·
                <?php echo e(category_name($article['kategorija'])); ?>
            </span>

            <h1><?php echo e($article['naslov']); ?></h1>
            <p class="article-lead"><?php echo e($article['sazetak']); ?></p>
        </div>

        <div class="article-hero">
            <?php image_block($article['slika'], $article['naslov'], 'article-img'); ?>
        </div>

        <div class="article-content">
            <div class="article-text">
                <?php echo nl2br(e($article['tekst'])); ?>
            </div>
        </div>
    </article>
<?php else: ?>
    <section class="notice">
        <h1>Članak nije pronađen</h1>
        <p>Traženi članak ne postoji ili je spremljen u arhivu.</p>
        <a class="button" href="index.php">Povratak na naslovnicu</a>
    </section>
<?php endif; ?>

<?php
mysqli_stmt_close($stmt);
app_footer();
mysqli_close($dbc);
?>