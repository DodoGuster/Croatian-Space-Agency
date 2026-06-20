<?php
require 'connect.php';
require 'functions.php';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ime = trim($_POST['ime'] ?? '');
    $prezime = trim($_POST['prezime'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $pass = $_POST['pass'] ?? '';
    $passRepeat = $_POST['pass_repeat'] ?? '';

    if ($ime === '') {
        $errors[] = 'Ime je obavezno.';
    }

    if ($prezime === '') {
        $errors[] = 'Prezime je obavezno.';
    }

    if ($username === '') {
        $errors[] = 'Korisničko ime je obavezno.';
    }

    if (strlen($pass) < 6) {
        $errors[] = 'Lozinka mora imati najmanje 6 znakova.';
    }

    if ($pass !== $passRepeat) {
        $errors[] = 'Lozinke nisu jednake.';
    }

    if (!$errors) {
        $stmt = mysqli_prepare($dbc, "SELECT id FROM korisnik WHERE korisnicko_ime = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, 's', $username);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {
            $errors[] = 'Korisničko ime već postoji.';
        }

        mysqli_stmt_close($stmt);
    }

    if (!$errors) {
        $hashedPassword = password_hash($pass, PASSWORD_DEFAULT);
        $level = 0;

        $stmt = mysqli_prepare($dbc, "INSERT INTO korisnik (ime, prezime, korisnicko_ime, lozinka, razina) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, 'ssssi', $ime, $prezime, $username, $hashedPassword, $level);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        $success = true;
    }
}

app_header('Registracija');
?>

<section class="form-panel">
    <span class="kicker">Novi korisnik</span>
    <h1>Registracija</h1>

    <?php if ($success): ?>
        <p class="success">Korisnik je uspješno registriran.</p>
        <a class="button" href="administrator.php">Idi na prijavu</a>
    <?php else: ?>
        <?php foreach ($errors as $error): ?>
            <p class="error"><?php echo e($error); ?></p>
        <?php endforeach; ?>

        <form class="form-grid" action="registracija.php" method="POST">
            <div class="form-item">
                <label for="ime">Ime</label>
                <input type="text" id="ime" name="ime" value="<?php echo e($_POST['ime'] ?? ''); ?>" required>
            </div>

            <div class="form-item">
                <label for="prezime">Prezime</label>
                <input type="text" id="prezime" name="prezime" value="<?php echo e($_POST['prezime'] ?? ''); ?>" required>
            </div>

            <div class="form-item">
                <label for="username">Korisničko ime</label>
                <input type="text" id="username" name="username" value="<?php echo e($_POST['username'] ?? ''); ?>" required>
            </div>

            <div class="form-item">
                <label for="pass">Lozinka</label>
                <input type="password" id="pass" name="pass" required>
            </div>

            <div class="form-item">
                <label for="pass_repeat">Ponovi lozinku</label>
                <input type="password" id="pass_repeat" name="pass_repeat" required>
            </div>

            <div class="form-actions">
                <button type="submit">Registriraj se</button>
                <a class="button secondary" href="administrator.php">Već imam račun</a>
            </div>
        </form>
    <?php endif; ?>
</section>

<?php
app_footer();
mysqli_close($dbc);
?>