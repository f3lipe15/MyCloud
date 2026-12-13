<?php
require_once __DIR__ . '/auth.php';

$pageTitle = 'Konfiguracja PHP';
require_once __DIR__ . '/header.php';

// Oddzielny dokument chroni układ aplikacji przed stylami generowanymi przez phpinfo().
ob_start();
phpinfo(INFO_GENERAL | INFO_CONFIGURATION | INFO_MODULES);
$phpInfo = ob_get_clean();
?>
<main class="container py-5">
    <h1 class="fw-bold mb-4"><?= $pageTitle ?></h1>
    <iframe class="php-info rounded-4" title="Konfiguracja PHP" sandbox
            srcdoc="<?= htmlspecialchars($phpInfo, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"></iframe>
    <a class="btn btn-outline-light mt-4" href="index.php">Powrót do strony głównej</a>
</main>
<?php require __DIR__ . '/footer.php'; ?>
