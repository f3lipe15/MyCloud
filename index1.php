
<?php
require_once __DIR__ . '/auth.php';

// Sprawdzenie dostępu do funkcji exec()
$disabled = array_map(
    'trim',
    explode(',', ini_get('disable_functions'))
);

if (!function_exists('exec') || in_array('exec', $disabled, true)) {
    $output = 'Funkcja exec() jest zablokowana na hostingu.';
    $available = false;
} else {
    $lines = [];
    $status = 0;

    exec('netstat -an 2>&1', $lines, $status);

    $output = implode("\n", $lines);
    $available = ($status === 0 && trim($output) !== '');

    if (!$available) {
        $output = 'Polecenie netstat jest niedostępne lub zablokowane.'
                . "\n\n" . $output;
    }
}

function safe($value): string
{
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

    <title>Netstat - Laboratorium 3</title>

    <!-- Bootstrap 5 -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- Wspólny CSS -->
    <link rel="stylesheet" href="twoj_css.css?v=2">
</head>

<body class="pt-5"
      style="background-color: #2d1946; min-height: 100vh;">

<!-- Wspólny navbar -->
<?php require_once __DIR__ . '/header.php'; ?>

<main class="container py-5">

    <!-- Nagłówek -->
    <div class="mb-4 text-white">

        <h1 class="fw-bold">
            Testowanie polecenia Netstat
        </h1>

        <p class="text-white-50">
            Informacje o połączeniach sieciowych
            i portach serwera hostingowego.
        </p>

    </div>

    <!-- Karta Bootstrap -->
    <div class="card border-0 shadow rounded-4 overflow-hidden">

        <div class="card-header text-white p-3"
             style="background-color: #241735;">

            <h5 class="mb-0">
                Wynik polecenia netstat -an
            </h5>

        </div>

        <div class="card-body p-4">

            <?php if ($available): ?>

                <div class="alert alert-success">
                    Polecenie netstat zostało wykonane pomyślnie.
                </div>

                <pre class="bg-light border rounded-3 p-3 overflow-auto mb-0"><?= safe($output) ?></pre>

            <?php else: ?>

                <div class="alert alert-warning" role="alert">

                    <strong>Ograniczenie hostingu</strong>

                    <p class="mb-0 mt-2">
                        Nie udało się uruchomić polecenia
                        netstat na serwerze hostingowym.
                    </p>

                </div>

                <pre class="bg-light border rounded-3 p-3 overflow-auto mb-3"><?= safe($output) ?></pre>

            <?php endif; ?>

        </div>

    </div>

    <!-- Przycisk powrotu -->
    <div class="mt-4">

        <a href="index.php"
           class="btn btn-outline-light">
            Powrót do strony głównej
        </a>

    </div>

</main>

<!-- Bootstrap JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
