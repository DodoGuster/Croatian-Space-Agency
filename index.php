<?php
require 'connect.php';
require 'functions.php';

app_header('Croatian Space Agency');

$featuredResult = mysqli_query($dbc, "SELECT * FROM vijesti WHERE arhiva = 0 ORDER BY datum DESC, id DESC LIMIT 1");
$featured = mysqli_fetch_assoc($featuredResult);
?>

<section class="hero">
    <div class="hero-copy">
        <span class="kicker">Hrvatski pogled prema orbiti</span>
        <h1>Croatian Space Agency</h1>
        <p>Portal donosi vijesti o misijama, tehnologiji, edukaciji i razvoju domaćih svemirskih projekata. Ideja stranice je prikazati agenciju kao moderno, istraživačko i javno dostupno središte svemirskih informacija.</p>
        <div class="hero-actions">
            <a class="button" href="unos.php">Unesi novu vijest</a>
            <a class="button secondary" href="kategorija.php?id=misije">Pogledaj misije</a>
        </div>
    </div>

    <?php if ($featured): ?>
        <article class="hero-feature">
            <a class="card-image" href="clanak.php?id=<?php echo (int) $featured['id']; ?>">
                <?php image_block($featured['slika'], $featured['naslov'], 'card-img'); ?>
            </a>
            <div class="card-body">
                <span class="meta">
                    <?php echo e(date('d.m.Y.', strtotime($featured['datum']))); ?> ·
                    <?php echo e(category_name($featured['kategorija'])); ?>
                </span>
                <h3>
                    <a href="clanak.php?id=<?php echo (int) $featured['id']; ?>">
                        <?php echo e($featured['naslov']); ?>
                    </a>
                </h3>
                <p><?php echo e($featured['sazetak']); ?></p>
            </div>
        </article>
    <?php endif; ?>
</section>

<?php foreach ($categories as $slug => $name): ?>
    <section class="section-block">
        <div class="section-title">
            <h2><?php echo e($name); ?></h2>
            <a href="kategorija.php?id=<?php echo e($slug); ?>">Sve vijesti</a>
        </div>

        <div class="news-grid">
            <?php
            $stmt = mysqli_prepare($dbc, "SELECT * FROM vijesti WHERE arhiva = 0 AND kategorija = ? ORDER BY datum DESC, id DESC LIMIT 3");
            mysqli_stmt_bind_param($stmt, 's', $slug);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);

            if (mysqli_num_rows($result) === 0) {
                echo '<div class="notice">Nema objavljenih vijesti u ovoj kategoriji.</div>';
            }

            while ($row = mysqli_fetch_assoc($result)) {
                article_card($row);
            }

            mysqli_stmt_close($stmt);
            ?>
        </div>
    </section>
<?php endforeach; ?>

<?php
app_footer();
mysqli_close($dbc);
?>