<?php
if (!isset($registering)) {
    header('Location: index3.php');
    exit;
}

$pageTitle = $registering ? 'Rejestracja' : 'Logowanie';
require __DIR__ . '/head.php';
?>
<body class="auth-page">
<main class="card auth-card" aria-labelledby="formTitle">
    <div class="auth-heading cloud-sky">
        <div class="cloud-brand">
            <img src="media/cloud.svg" width="32" height="28" alt="">
            Z5 – MyCloud
        </div>
        <h1 id="formTitle"><?= $pageTitle ?></h1>
    </div>

    <div class="card-body">
        <?php if ($registering && ($_GET['error'] ?? '') === 'exists'): ?>
            <div class="alert alert-danger" role="alert">
                Użytkownik o podanym loginie już istnieje. Wybierz inny login.
            </div>
        <?php elseif ($registering && ($_GET['error'] ?? '') === 'login'): ?>
            <div class="alert alert-danger" role="alert">
                Ten login nie może być nazwą katalogu. Użyj liter, cyfr, łącznika lub podkreślenia.
            </div>
        <?php elseif ($registering && ($_GET['error'] ?? '') === 'registration'): ?>
            <div class="alert alert-danger" role="alert">
                Nie udało się utworzyć konta i prywatnego katalogu. Skontaktuj się z administratorem.
            </div>
        <?php elseif (!$registering && isset($_GET['error'])): ?>
            <div class="alert alert-danger" role="alert">Nieprawidłowy login lub hasło.</div>
        <?php elseif (!$registering && isset($_GET['registered'])): ?>
            <div class="alert alert-success" role="status">
                Rejestracja zakończona pomyślnie. Możesz się zalogować.
            </div>
        <?php endif; ?>

        <form id="<?= $registering ? 'registerForm' : 'loginForm' ?>" method="post"
              action="<?= $registering ? 'add.php' : 'weryfikuj3.php' ?>"
              <?php if ($registering): ?>enctype="multipart/form-data"<?php endif; ?>
              class="auth-form needs-validation">
            <div>
                <label for="user" class="form-label">Login</label>
                <input type="text" id="user" name="user" class="form-control" maxlength="20"
                       autocomplete="username" placeholder="Wprowadź login" required>
                <div class="invalid-feedback">Wprowadź login.</div>
            </div>

            <div>
                <label for="pass" class="form-label">Hasło</label>
                <input type="password" id="pass" name="pass" class="form-control" maxlength="20"
                       autocomplete="<?= $registering ? 'new-password' : 'current-password' ?>"
                       placeholder="Wprowadź hasło" required>
                <div class="invalid-feedback">Wprowadź hasło.</div>
            </div>

            <?php if ($registering): ?>
                <div>
                    <label for="pass2" class="form-label">Powtórz hasło</label>
                    <input type="password" id="pass2" name="pass2" class="form-control" maxlength="20"
                           autocomplete="new-password" placeholder="Powtórz hasło" required>
                    <div class="invalid-feedback">Powtórz to samo hasło.</div>
                </div>

                <div>
                    <label for="avatar" class="form-label">Awatar <span>(opcjonalnie)</span></label>
                    <input type="file" id="avatar" name="avatar" class="form-control"
                           accept="image/jpeg,image/png,image/webp" aria-describedby="avatarHint">
                    <div class="form-text" id="avatarHint">JPG, PNG lub WebP do 2 MB.</div>
                    <div class="invalid-feedback">Wybierz plik o rozmiarze do 2 MB.</div>
                </div>
            <?php endif; ?>

            <button type="submit" class="btn btn-primary">
                <?= $registering ? 'Zarejestruj się' : 'Zaloguj się' ?>
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M4 12h16m-7-7 7 7-7 7"/>
                </svg>
            </button>
        </form>

        <p class="auth-switch">
            <?php if ($registering): ?>
                Masz już konto? <a href="index3.php">Zaloguj się</a>
            <?php else: ?>
                Nie masz konta? <a href="rejestruj.php">Zarejestruj się</a>
            <?php endif; ?>
        </p>
    </div>
</main>
<script src="twoj_js.js?v=<?= filemtime(__DIR__ . '/twoj_js.js') ?>"></script>
</body>
</html>
