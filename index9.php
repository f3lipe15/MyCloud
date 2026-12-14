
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
?>

<!DOCTYPE html>
<html lang="pl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Geolokalizacja - Laboratorium 3</title>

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


<!-- Główna zawartość -->
<main class="container py-5">

    <!-- Nagłówek -->
    <div class="mb-4 text-white">

        <h1 class="fw-bold">
            Geolokalizacja użytkownika
        </h1>

        <p class="text-white-50">
            Przybliżona lokalizacja użytkownika
            na podstawie adresu IP.
        </p>

    </div>


    <!-- Karta Bootstrap -->
    <div class="card border-0 shadow rounded-4 overflow-hidden">

        <div class="card-header text-white p-3"
             style="background-color: #241735;">

            <h5 class="mb-0">
                Informacje geolokalizacyjne
            </h5>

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
                           class="btn text-white"
                           style="background-color: #6546a3;">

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


<!-- Bootstrap JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
