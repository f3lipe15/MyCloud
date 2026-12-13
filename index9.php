<?php
require_once __DIR__ . '/auth.php';

$ip = $_SERVER['REMOTE_ADDR'] ?? '';

function safe($value): string
{
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
}

function ip_details(string $ip): ?array
{
    if (!filter_var($ip, FILTER_VALIDATE_IP)) {
        return null;
    }

    $url = 'https://ipinfo.io/' .
           rawurlencode($ip) . '/json';

    $context = stream_context_create([
        'http' => [
            'timeout' => 5,
            'ignore_errors' => true
        ]
    ]);

    $json = @file_get_contents(
        $url,
        false,
        $context
    );

    if ($json === false) {
        return null;
    }

    $details = json_decode($json, true);

    if (!is_array($details) ||
        isset($details['error'])) {
        return null;
    }

    return $details;
}

// Pobieranie geolokalizacji
$details = ip_details($ip);

$city = $details['city'] ?? 'Brak danych';
$region = $details['region'] ?? 'Brak danych';
$country = $details['country'] ?? 'Brak danych';
$location = $details['loc'] ?? '';

$mapsUrl = '';

if (preg_match(
    '/^-?\d+(\.\d+)?,-?\d+(\.\d+)?$/',
    $location
)) {
    $mapsUrl = 'https://www.google.com/maps?q=' .
               rawurlencode($location);
}

$pageTitle = 'Geolokalizacja';
require_once __DIR__ . '/header.php';
?>
<main class="container py-5">

    <div class="mb-4 text-white">

        <h1 class="fw-bold">
            Geolokalizacja użytkownika
        </h1>

        <p class="page-subtitle">
            Przybliżona lokalizacja użytkownika
            na podstawie adresu IP.
        </p>

    </div>


    <!-- Karta Bootstrap -->
    <div class="card border-0 shadow rounded-4 overflow-hidden">

        <div class="card-header text-white p-3">

            <h2 class="h5 mb-0">
                Informacje geolokalizacyjne
            </h2>

        </div>

        <div class="card-body p-4">

            <?php if ($details !== null): ?>

                <!-- Tabela Bootstrap -->
                <div class="table-responsive">

                    <table class="table table-striped table-hover align-middle mb-0">

                        <tbody>

                            <tr>
                                <th scope="row">Adres IP</th>
                                <td><?= safe($ip) ?></td>
                            </tr>

                            <tr>
                                <th scope="row">Miasto</th>
                                <td><?= safe($city) ?></td>
                            </tr>

                            <tr>
                                <th scope="row">Region</th>
                                <td><?= safe($region) ?></td>
                            </tr>

                            <tr>
                                <th scope="row">Kraj</th>
                                <td><?= safe($country) ?></td>
                            </tr>

                            <tr>
                                <th scope="row">Współrzędne</th>
                                <td>
                                    <?= safe(
                                        $location ?: 'Brak danych'
                                    ) ?>
                                </td>
                            </tr>

                        </tbody>

                    </table>

                </div>

                <?php if ($mapsUrl !== ''): ?>

                    <div class="mt-4">

                        <a href="<?= safe($mapsUrl) ?>"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="btn btn-primary">

                            Pokaż lokalizację w Google Maps

                        </a>

                    </div>

                <?php endif; ?>

            <?php else: ?>

                <div class="alert alert-warning mb-3">
                    Nie udało się pobrać danych geolokalizacyjnych.
                    Hosting może blokować połączenie z API
                    lub usługa jest chwilowo niedostępna.
                </div>

                <p>
                    <strong>Wykryty adres IP:</strong>
                    <?= safe($ip) ?>
                </p>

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
