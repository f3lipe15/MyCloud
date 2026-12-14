
<?php
require_once __DIR__ . '/auth.php';

// Dane DNS
$domain = 'pbs.edu.pl';

$records = dns_get_record($domain);
$serverIP = gethostbyname($domain);

$visitorIP = $_SERVER['REMOTE_ADDR'] ?? 'Brak danych';

$googleHost = gethostbyaddr('8.8.8.8');

$visitorHost = filter_var($visitorIP, FILTER_VALIDATE_IP)
    ? gethostbyaddr($visitorIP)
    : 'Brak danych';

// Bezpieczne wyświetlanie danych
function safe($value): string {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
}
?>

<!DOCTYPE html>
<html lang="pl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>DNS - Technologie Multimedialne</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Wsp��lny CSS strony g�0�0��wnej -->
    <link rel="stylesheet" href="twoj_css.css?v=2">

</head>

<body class="pt-5">

<!-- Wsp��lny navbar Bootstrap -->
<?php require_once __DIR__ . '/header.php'; ?>

<!-- Zawarto�0�2�0�4 strony -->
<main class="container py-5 rounded-4">

    <!-- Nag�0�0��wek -->
    <div class="mb-4">

        <h1 class="fw-bold">
            Informacje DNS i adresy IP
        </h1>

        <p class="text-secondary">
            Testowanie funkcji sieciowych PHP
            na serwerze hostingowym.
        </p>

    </div>

    <!-- Karta 1 -->
    <div class="card shadow-sm border-0 rounded-4 mb-4">

        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">
                1. Rekordy DNS - dns_get_record()
            </h5>
        </div>

        <div class="card-body p-4">

            <pre class="bg-light border rounded-3 p-3 overflow-auto mb-0"><?= safe(print_r($records, true)) ?></pre>

        </div>
    </div>

    <!-- Karta 2 -->
    <div class="card shadow-sm border-0 rounded-4 mb-4">

        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">
                2. Adres IP domeny
            </h5>
        </div>

        <div class="card-body p-4">
            <p class="fs-5 mb-0">
                <?= safe($serverIP) ?>
            </p>
        </div>

    </div>

    <!-- Karta 3 -->
    <div class="card shadow-sm border-0 rounded-4 mb-4">

        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">
                3. Adres IP odwiedzającego
            </h5>
        </div>

        <div class="card-body p-4">
            <p class="fs-5 mb-0">
                <?= safe($visitorIP) ?>
            </p>
        </div>

    </div>

    <!-- Karta 4 -->
    <div class="card shadow-sm border-0 rounded-4 mb-4">

        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">
                4. Nazwa hosta dla 8.8.8.8
            </h5>
        </div>

        <div class="card-body p-4">
            <p class="fs-5 mb-0">
                <?= safe($googleHost) ?>
            </p>
        </div>

    </div>

    <!-- Karta 5 -->
    <div class="card shadow-sm border-0 rounded-4 mb-4">

        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">
                5. Nazwa hosta odwiedzającego
            </h5>
        </div>

        <div class="card-body p-4">
            <p class="fs-5 mb-0">
                <?= safe($visitorHost) ?>
            </p>
        </div>

    </div>

    <a href="index.php" class="btn btn-secondary">
        Powrót do strony głównej
    </a>

</main>

<!-- Bootstrap JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
