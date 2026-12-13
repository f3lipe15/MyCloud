<?php
require_once __DIR__ . '/auth.php';

// Sprawdzenie dostępności polecenia ls -al
$available = false;
$output = '';

if (function_exists('shell_exec')) {

    $result = shell_exec('ls -al 2>&1');

    if ($result !== null && trim($result) !== '') {

        $output = $result;

        // Sprawdzenie komunikatów o błędach
        if (stripos($output, 'permission denied') === false &&
            stripos($output, 'command not found') === false &&
            stripos($output, 'not permitted') === false) {

            $available = true;
        }

    } else {
        $output = 'Polecenie ls -al nie zwróciło danych. '
                . 'Może być zablokowane przez hosting.';
    }

} else {
    $output = 'Funkcja shell_exec() jest zablokowana na hostingu.';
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

$pageTitle = 'Lista plików';
require_once __DIR__ . '/header.php';
?>
<main class="container py-5">

    <!-- Nagłówek strony -->
    <div class="mb-4 text-white">

        <h1 class="fw-bold">
            Lista plików i uprawnień
        </h1>

        <p class="page-subtitle">
            Wyświetlanie zawartości katalogu serwera
            za pomocą polecenia ls -al.
        </p>

    </div>

    <!-- Karta Bootstrap -->
    <div class="card border-0 shadow rounded-4 overflow-hidden">

        <!-- Nagłówek karty -->
        <div class="card-header text-white p-3">

            <h2 class="h5 mb-0">
                Wynik polecenia ls -al
            </h2>

        </div>

        <!-- Zawartość karty -->
        <div class="card-body p-4">

            <?php if ($available): ?>

                <div class="alert alert-success" role="alert">
                    Polecenie ls -al zostało wykonane.
                </div>

                <pre class="bg-light border rounded-3 p-3 overflow-auto mb-0"><?= safe($output) ?></pre>

            <?php else: ?>

                <div class="alert alert-warning" role="alert">

                    <strong>Ograniczenie hostingu</strong>

                    <p class="mb-0 mt-2">
                        Nie udało się wyświetlić listy plików
                        za pomocą polecenia ls -al.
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
