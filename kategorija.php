<?php
require 'connect.php';
require 'functions.php';

$category = $_GET['id'] ?? 'misije';

if (!array_key_exists($category, $categories)) {
    $category = 'misije';
}

app_header(category_name($category));

$stmt = mysqli_prepare($dbc, "SELECT * FROM vijesti WHERE arhiva = 0 AND kategorija = ? ORDER BY datum DESC, id DESC");
mysqli_stmt_bind_param($stmt, 's', $category);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<section class="section-block">
    <div class="section-title">
        <h2><?php echo e(category_name($category)); ?></h2>
    </div>

    <div class="news-grid">
        <?php
        if (mysqli_num_rows($result) === 0) {
            echo '<div class="notice">U ovoj kategoriji trenutno nema objavljenih vijesti.</div>';
        }

        while ($row = mysqli_fetch_assoc($result)) {
            article_card($row);
        }
        ?>
    </div>
</section>

<?php
mysqli_stmt_close($stmt);
app_footer();
mysqli_close($dbc);
?>