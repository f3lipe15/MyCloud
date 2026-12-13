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

$pageTitle = 'Whoami';
require_once __DIR__ . '/header.php';
?>
<main class="container py-5">

    <!-- Nagłówek strony -->
    <div class="mb-4 text-white">

        <h1 class="fw-bold">
            Whoami - identyfikacja użytkownika
        </h1>

        <p class="page-subtitle">
            Sprawdzenie użytkownika systemowego
            serwera hostingowego.
        </p>

    </div>

    <!-- Karta Bootstrap -->
    <div class="card border-0 shadow rounded-4 overflow-hidden">

        <!-- Nagłówek karty -->
        <div class="card-header text-white p-3">

            <h2 class="h5 mb-0">
                Wynik polecenia whoami
            </h2>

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
<?php require __DIR__ . '/footer.php'; ?>
