<?php
require 'connect.php';
require 'functions.php';

$loginError = '';
$message = '';

if (isset($_POST['prijava'])) {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['lozinka'] ?? '';

    $stmt = mysqli_prepare($dbc, "SELECT id, ime, prezime, korisnicko_ime, lozinka, razina FROM korisnik WHERE korisnicko_ime = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, 's', $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if ($user && password_verify($password, $user['lozinka'])) {
        $_SESSION['user'] = [
            'id' => (int) $user['id'],
            'ime' => $user['ime'],
            'prezime' => $user['prezime'],
            'korisnicko_ime' => $user['korisnicko_ime'],
            'razina' => (int) $user['razina']
        ];
    } else {
        $loginError = 'Korisnik nije pronađen ili lozinka nije ispravna. Morate se prvo registrirati.';
    }
}

if (is_admin() && isset($_POST['obrisi'])) {
    $id = (int) ($_POST['id'] ?? 0);

    $stmt = mysqli_prepare($dbc, "DELETE FROM vijesti WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    $message = 'Članak je obrisan.';
}

if (is_admin() && isset($_POST['spremi'])) {
    $id = (int) ($_POST['id'] ?? 0);
    $title = trim($_POST['title'] ?? '');
    $about = trim($_POST['about'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $category = $_POST['category'] ?? 'misije';
    $archive = isset($_POST['archive']) ? 1 : 0;
    $currentPicture = basename($_POST['current_picture'] ?? '');
    $picture = save_uploaded_image('picture', $currentPicture);

    if ($title !== '' && $about !== '' && $content !== '' && array_key_exists($category, $categories)) {
        $stmt = mysqli_prepare($dbc, "UPDATE vijesti SET naslov = ?, sazetak = ?, tekst = ?, slika = ?, kategorija = ?, arhiva = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, 'sssssii', $title, $about, $content, $picture, $category, $archive, $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        $message = 'Promjene su spremljene.';
    } else {
        $message = 'Sva tekstualna polja i ispravna kategorija su obavezni.';
    }
}

app_header('Administracija');
?>

<section class="admin-panel">
    <span class="kicker">Zaštićeni dio stranice</span>
    <h1>Administracija</h1>

    <?php if ($message): ?>
        <p class="success"><?php echo e($message); ?></p>
    <?php endif; ?>

    <?php if (!isset($_SESSION['user'])): ?>
        <form class="form-grid login-box" action="administrator.php" method="POST">
            <?php if ($loginError): ?>
                <p class="error">
                    <?php echo e($loginError); ?>
                    <a href="registracija.php">Registracija</a>
                </p>
            <?php endif; ?>

            <div class="form-item">
                <label for="username">Korisničko ime</label>
                <input type="text" id="username" name="username" required>
            </div>

            <div class="form-item">
                <label for="lozinka">Lozinka</label>
                <input type="password" id="lozinka" name="lozinka" required>
            </div>

            <div class="form-actions">
                <button type="submit" name="prijava">Prijava</button>
                <a class="button secondary" href="registracija.php">Registracija</a>
            </div>
        </form>
    <?php elseif (!is_admin()): ?>
        <div class="notice">
            <p class="error">
                <?php echo e($_SESSION['user']['korisnicko_ime']); ?>, nemate dovoljna prava za pristup ovoj stranici.
            </p>
            <a class="button secondary" href="odjava.php">Odjava</a>
        </div>
    <?php else: ?>
        <?php
        $result = mysqli_query($dbc, "SELECT * FROM vijesti ORDER BY datum DESC, id DESC");

        if (mysqli_num_rows($result) === 0) {
            echo '<p>Nema zapisa u bazi.</p>';
        }

        while ($row = mysqli_fetch_assoc($result)):
            ?>
            <form class="admin-card" action="administrator.php" method="POST" enctype="multipart/form-data">
                <div class="admin-thumb">
                    <?php image_block($row['slika'], $row['naslov'], 'card-img'); ?>
                </div>

                <div class="admin-fields">
                    <input type="hidden" name="id" value="<?php echo (int) $row['id']; ?>">
                    <input type="hidden" name="current_picture" value="<?php echo e($row['slika']); ?>">

                    <div class="form-item">
                        <label for="title_<?php echo (int) $row['id']; ?>">Naslov</label>
                        <input type="text" id="title_<?php echo (int) $row['id']; ?>" name="title" value="<?php echo e($row['naslov']); ?>" required>
                    </div>

                    <div class="form-item">
                        <label for="about_<?php echo (int) $row['id']; ?>">Sažetak</label>
                        <textarea id="about_<?php echo (int) $row['id']; ?>" name="about" required><?php echo e($row['sazetak']); ?></textarea>
                    </div>

                    <div class="form-item">
                        <label for="content_<?php echo (int) $row['id']; ?>">Tekst</label>
                        <textarea id="content_<?php echo (int) $row['id']; ?>" name="content" required><?php echo e($row['tekst']); ?></textarea>
                    </div>

                    <div class="form-item">
                        <label for="category_<?php echo (int) $row['id']; ?>">Kategorija</label>
                        <select id="category_<?php echo (int) $row['id']; ?>" name="category">
                            <?php foreach ($categories as $slug => $name): ?>
                                <option value="<?php echo e($slug); ?>" <?php echo $row['kategorija'] === $slug ? 'selected' : ''; ?>>
                                    <?php echo e($name); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-item">
                        <label for="picture_<?php echo (int) $row['id']; ?>">Nova slika</label>
                        <input type="file" id="picture_<?php echo (int) $row['id']; ?>" name="picture" accept="image/*">
                    </div>

                    <label class="checkbox-line">
                        <input type="checkbox" name="archive" value="1" <?php echo (int) $row['arhiva'] === 1 ? 'checked' : ''; ?>>
                        Arhiva
                    </label>

                    <div class="admin-actions">
                        <button type="submit" name="spremi">Spremi promjene</button>
                        <button class="delete-button" type="submit" name="obrisi" onclick="return confirm('Želite obrisati ovaj članak?')">Obriši</button>
                        <a class="button secondary" href="clanak.php?id=<?php echo (int) $row['id']; ?>">Otvori</a>
                    </div>
                </div>
            </form>
        <?php endwhile; ?>
    <?php endif; ?>
</section>

<?php
app_footer();
mysqli_close($dbc);
?>