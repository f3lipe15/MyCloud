
<?php
require_once __DIR__ . '/auth.php';

// Sprawdzenie dostępności polecenia whoami
$available = false;
$output = '';

if (function_exists('exec')) {

    $lines = [];
    $status = 0;

    exec('whoami 2>&1', $lines, $status);

    $output = implode("\n", $lines);

    if ($status === 0 && trim($output) !== '') {
        $available = true;
    } else {
        $output = 'Polecenie whoami jest niedostępne lub zablokowane.';
    }

} else {
    $output = 'Funkcja exec() jest zablokowana na hostingu.';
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

    <title>Whoami - Laboratorium 3</title>

    <!-- Bootstrap 5 -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- Wspólny arkusz stylów -->
    <link rel="stylesheet" href="twoj_css.css?v=2">

</head>

<body class="pt-5"
      style="background-color: #2d1946; min-height: 100vh;">

<!-- Wspólny navbar Bootstrap -->
<?php require_once __DIR__ . '/header.php'; ?>

<main class="container py-5">

    <!-- Nagłówek strony -->
    <div class="mb-4 text-white">

        <h1 class="fw-bold">
            Whoami - identyfikacja użytkownika
        </h1>

        <p class="text-white-50">
            Sprawdzenie użytkownika systemowego
            serwera hostingowego.
        </p>

    </div>

    <!-- Karta Bootstrap -->
    <div class="card border-0 shadow rounded-4 overflow-hidden">

        <!-- Nagłówek karty -->
        <div class="card-header text-white p-3"
             style="background-color: #241735;">

            <h5 class="mb-0">
                Wynik polecenia whoami
            </h5>

        </div>

        <!-- Zawartość karty -->
        <div class="card-body p-4">

            <?php if ($available): ?>

                <div class="alert alert-success" role="alert">
                    Polecenie whoami zostało wykonane pomyślnie.
                </div>

                <p class="mb-0">
                    <strong>Użytkownik systemowy:</strong>
                    <?= safe($output) ?>
                </p>

            <?php else: ?>

                <div class="alert alert-warning" role="alert">

                    <strong>Ograniczenie hostingu</strong>

                    <p class="mb-0 mt-2">
                        Nie udało się uruchomić polecenia
                        whoami na serwerze hostingowym.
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
