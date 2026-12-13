<?php
require_once __DIR__ . '/auth.php';

// Sprawdzenie dostępności polecenia TOP
$available = false;
$output = '';

if (function_exists('exec')) {

    $top = [];
    $error = 0;

    exec(
        'TERM=xterm /usr/bin/top -n 1 -b -i 2>&1',
        $top,
        $error
    );

    $output = implode("\n", $top);

    if ($error === 0 && trim($output) !== '') {
        $available = true;
    } else {
        $output = 'Polecenie TOP jest niedostępne lub zablokowane.'
                . "\n\n" . $output;
    }

} else {
    $output = 'Funkcja exec() jest zablokowana na hostingu.';
}

// Bezpieczne wyświetlanie wyniku
function safe($value): string
{
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
}

$pageTitle = 'TOP';
require_once __DIR__ . '/header.php';
?>
<main class="container py-5">

    <!-- Nagłówek strony -->
    <div class="mb-4 text-white">

        <h1 class="fw-bold">
            TOP - monitorowanie procesów
        </h1>

        <p class="page-subtitle">
            Informacje o procesach i obciążeniu
            serwera hostingowego.
        </p>

    </div>

    <!-- Karta Bootstrap -->
    <div class="card border-0 shadow rounded-4 overflow-hidden">

        <!-- Nagłówek karty -->
        <div class="card-header text-white p-3">

            <h2 class="h5 mb-0">
                Wynik polecenia TOP
            </h2>

        </div>

        <!-- Zawartość karty -->
        <div class="card-body p-4">

            <?php if ($available): ?>

                <div class="alert alert-success" role="alert">
                    Polecenie TOP zostało wykonane pomyślnie.
                </div>

                <pre class="bg-light border rounded-3 p-3 overflow-auto mb-0"><?= safe($output) ?></pre>

            <?php else: ?>

                <div class="alert alert-warning" role="alert">

                    <strong>Ograniczenie hostingu</strong>

                    <p class="mb-0 mt-2">
                        Nie udało się uruchomić polecenia TOP
                        na serwerze hostingowym.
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
<?php require __DIR__ . '/footer.php'; ?>
