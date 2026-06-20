<?php
require 'functions.php';

app_header('Unos vijesti');
?>

<section class="form-panel">
    <span class="kicker">Nova objava</span>
    <h1>Unos vijesti</h1>

    <form class="form-grid" name="unos_vijesti" action="skripta.php" method="POST" enctype="multipart/form-data">
        <div class="form-item">
            <label for="title">Naslov vijesti</label>
            <input type="text" id="title" name="title" required autofocus>
        </div>

        <div class="form-item">
            <label for="about">Kratki sažetak vijesti</label>
            <textarea id="about" name="about" required></textarea>
        </div>

        <div class="form-item">
            <label for="content">Tekst vijesti</label>
            <textarea id="content" name="content" required></textarea>
        </div>

        <div class="form-item">
            <label for="category">Kategorija</label>
            <select id="category" name="category" required>
                <?php foreach ($categories as $slug => $name): ?>
                    <option value="<?php echo e($slug); ?>">
                        <?php echo e($name); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-item">
            <label for="picture">Slika</label>
            <input type="file" id="picture" name="picture" accept="image/*">
        </div>

        <label class="checkbox-line">
            <input type="checkbox" name="archive" value="1">
            Spremi u arhivu
        </label>

        <div class="form-actions">
            <input type="submit" value="Pošalji vijest">
        </div>
    </form>
</section>

<?php
app_footer();
?>