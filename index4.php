<?php
require_once __DIR__ . '/auth.php';

$pageTitle = 'Panel użytkownika';
require_once __DIR__ . '/header.php';
?>
<main class="container py-5">
    <h1 class="fw-bold mb-4"><?= $pageTitle ?></h1>
    <div class="card rounded-4 border-0">
        <div class="card-body d-flex align-items-center gap-3 p-4">
            <img class="rounded-circle object-fit-cover" width="64" height="64"
                 src="<?= htmlspecialchars($avatar, ENT_QUOTES, 'UTF-8') ?>" alt="Awatar użytkownika">
            <div>
                <p class="text-secondary mb-1">Zalogowano jako</p>
                <strong class="fs-4 text-break"><?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?></strong>
            </div>
        </div>
    </div>
    <a class="btn btn-outline-light mt-4" href="index.php">Powrót do strony głównej</a>
</main>
<?php require __DIR__ . '/footer.php'; ?>
