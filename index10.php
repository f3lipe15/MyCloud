<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/database.php';
$link ??= requireDbConnection();

// Bezpieczne wyświetlanie wartości
function safe($value): string
{
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
}

// Geolokalizacja na podstawie adresu IP
function ip_details(string $ip): array
{
    if (!filter_var($ip, FILTER_VALIDATE_IP)) {
        return [];
    }

    $url = 'https://ipinfo.io/' . rawurlencode($ip) . '/json';

    $context = stream_context_create([
        'http' => [
            'timeout' => 5,
            'ignore_errors' => true
        ]
    ]);

    $json = @file_get_contents($url, false, $context);

    if ($json === false) {
        return [];
    }

    $details = json_decode($json, true);

    if (!is_array($details) || isset($details['error'])) {
        return [];
    }

    return $details;
}

// Pobieranie wizyt z bazy MySQL
$result = mysqli_query(
    $link,
    "SELECT
        id,
        ipaddress,
        browser,
        screen_resolution,
        window_resolution,
        color_depth,
        cookies_enabled,
        java_enabled,
        browser_language,
        datetime
     FROM goscieportalu
     ORDER BY datetime DESC, id DESC"
);

$visits = mysqli_fetch_all(
    $result,
    MYSQLI_ASSOC
);

mysqli_free_result($result);

// Geolokalizacja raz dla każdego unikalnego IP
$locations = [];

foreach ($visits as $visit) {
    $ip = $visit['ipaddress'];

    if (!array_key_exists($ip, $locations)) {
        $locations[$ip] = ip_details($ip);
    }
}

$pageTitle = 'Goście portalu';
$useBootstrapTable = true;
require_once __DIR__ . '/header.php';
?>
<main class="container-fluid px-3 px-lg-4 py-4">
  <div class="mb-4">
    <h1 class="fw-bold">Rejestr odwiedzin portalu</h1>
    <p class="page-subtitle">Historia wizyt, geolokalizacja IP oraz parametry urządzeń.</p>
  </div>
  <div class="card border-0 shadow rounded-4 overflow-hidden">
    <div class="card-header text-white d-flex flex-wrap gap-2 justify-content-between align-items-center py-3">
      <h2 class="h5 mb-0">Lista odwiedzin</h2>
      <span class="badge text-bg-light">Łącznie: <?= count($visits) ?></span>
    </div>
    <div class="card-body p-3 p-lg-4">
      <div class="alert alert-light border small mb-3">Wpisz np. <strong>Safari</strong> w wyszukiwarkę lub kliknij nazwę przeglądarki w tabeli. Kliknij nagłówek kolumny, aby posortować rekordy.</div>
      <div class="table-responsive">
        <table id="visitsTable" class="table table-striped table-hover table-bordered align-middle"
               data-search="true" data-search-align="left" data-search-placeholder="Wpisz IP, Safari, miasto..."
               data-pagination="true" data-page-size="10" data-page-list="[5,10,25,50,100]"
               data-sort-name="datetime" data-sort-order="desc"
               data-locale="pl-PL" data-classes="table table-striped table-hover table-bordered align-middle">
          <thead class="table-dark">
            <tr>
              <th data-field="id" data-sortable="true">ID</th>
              <th data-field="ipaddress" data-sortable="true">Adres IP</th>
              <th data-field="browser" data-sortable="true">Przeglądarka</th>
              <th data-field="screen_resolution" data-sortable="true">Rozdzielczość ekranu</th>
              <th data-field="window_resolution" data-sortable="true">Rozdzielczość okna</th>
              <th data-field="color_depth" data-sortable="true">Głębia kolorów</th>
              <th data-field="cookies" data-sortable="true">Cookies</th>
              <th data-field="java" data-sortable="true">Java</th>
              <th data-field="language" data-sortable="true">Język</th>
              <th data-field="datetime" data-sortable="true">Data i godzina</th>
              <th data-field="city" data-sortable="true">Miasto</th>
              <th data-field="region" data-sortable="true">Region</th>
              <th data-field="country" data-sortable="true">Kraj</th>
              <th data-field="loc" data-sortable="true">Współrzędne</th>
              <th data-field="maps">Google Maps</th>
            </tr>
          </thead>
          <tbody>
          <?php foreach ($visits as $visit): ?>
            <?php
              $ip = $visit['ipaddress'];
              $geo = $locations[$ip] ?? [];
              $browser = $visit['browser'] ?: 'Brak danych';
              $city = $geo['city'] ?? 'Brak danych';
              $region = $geo['region'] ?? 'Brak danych';
              $country = $geo['country'] ?? 'Brak danych';
              $loc = $geo['loc'] ?? '';
              $validLoc = preg_match('/^-?\d+(\.\d+)?,-?\d+(\.\d+)?$/', $loc);
              $cookies = $visit['cookies_enabled'] ?? null;
              $java = $visit['java_enabled'] ?? null;
            ?>
            <tr>
              <td><?= safe($visit['id']) ?></td>
              <td class="text-nowrap"><?= safe($ip) ?></td>
              <td><button type="button" class="btn btn-sm btn-outline-secondary browser-filter text-nowrap" data-browser="<?= safe($browser) ?>" title="Filtruj według tej przeglądarki"><?= safe($browser) ?></button></td>
              <td class="text-nowrap"><?= safe($visit['screen_resolution'] ?? 'Brak danych') ?></td>
              <td class="text-nowrap"><?= safe($visit['window_resolution'] ?? 'Brak danych') ?></td>
              <td class="text-nowrap"><?= safe($visit['color_depth'] ?? 'Brak danych') ?><?= $visit['color_depth'] !== null ? ' bit' : '' ?></td>
              <td><?= $cookies === 'Tak' ? '<span class="badge text-bg-success">Tak</span>' : ($cookies === 'Nie' ? '<span class="badge text-bg-danger">Nie</span>' : 'Brak danych') ?></td>
              <td><?= $java === 'Tak' ? '<span class="badge text-bg-success">Tak</span>' : ($java === 'Nie' ? '<span class="badge text-bg-danger">Nie</span>' : 'Brak danych') ?></td>
              <td><?= safe($visit['browser_language'] ?? 'Brak danych') ?></td>
              <td class="text-nowrap"><?= safe($visit['datetime']) ?></td>
              <td><?= safe($city) ?></td>
              <td><?= safe($region) ?></td>
              <td><?= safe($country) ?></td>
              <td class="text-nowrap"><?= safe($loc ?: 'Brak danych') ?></td>
              <td><?php if ($validLoc): ?><a class="btn btn-sm btn-outline-primary" href="https://www.google.com/maps?q=<?= rawurlencode($loc) ?>" target="_blank" rel="noopener noreferrer">Mapa</a><?php else: ?>Brak danych<?php endif; ?></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <button type="button" class="btn btn-outline-secondary btn-sm mt-2" id="clearFilter">Wyczyść filtr</button>
      <div id="tableError" class="alert alert-warning mt-3 d-none" role="alert">Nie można uruchomić Bootstrap Table. Sprawdź, czy biblioteki JavaScript zostały załadowane.</div>
    </div>
  </div>
  <a class="btn btn-outline-light mt-4" href="index.php">Powrót do strony głównej</a>
</main>
<script defer src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script defer src="https://cdn.jsdelivr.net/npm/bootstrap-table@1.24.2/dist/bootstrap-table.min.js"></script>
<script defer src="https://cdn.jsdelivr.net/npm/bootstrap-table@1.24.2/dist/locale/bootstrap-table-pl-PL.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
  if (!window.jQuery || !jQuery.fn.bootstrapTable) {
    document.getElementById('tableError').classList.remove('d-none');
    return;
  }
  const $table = jQuery('#visitsTable');
  $table.bootstrapTable();
  document.addEventListener('click', function (event) {
    const browserButton = event.target.closest('.browser-filter');
    if (browserButton) {
      $table.bootstrapTable('resetSearch', browserButton.dataset.browser);
      return;
    }
    if (event.target.closest('#clearFilter')) {
      $table.bootstrapTable('resetSearch', '');
    }
  });
});
</script>
<?php require __DIR__ . '/footer.php'; ?>
