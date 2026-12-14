<?php
require_once __DIR__ . '/log_visit.php';

// Rejestruj również wejścia gości, ale token aktualizacji wydawaj tylko po zalogowaniu.
try {
    require_once __DIR__ . '/database.php';
    // Na WEBD database.php ustawia $link bezpośrednio, lokalnie udostępnia funkcję.
    $link ??= dbConnection();
    $visitId = logVisit($link);
} catch (Throwable $visitError) {
    error_log('Blad rejestracji wizyty: ' . $visitError->getMessage());
}

require_once __DIR__ . '/auth.php';
if (isset($visitError)) {
    http_response_code(500);
    exit('Nie udało się zarejestrować wizyty.');
}

$visitToken = null;
if ($visitId !== null) {
    $visitToken = bin2hex(random_bytes(16));
    $_SESSION['visit_tokens'][$visitToken] = $visitId;
}

$pageTitle = 'Strona główna';
require_once __DIR__ . '/header.php';
?>
<main class="container py-5">
    <div class="welcome cloud-sky">
        <p>Technologie Multimedialne</p>
        <h1>Z5 – MyCloud</h1>
        <p>Witaj, <?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?>!</p>
    </div>

    <div class="row g-3 mt-2">
        <?php
        $sections = [
            'index9.php' => 'Geolokalizacja',
            'index10.php' => 'Goście portalu',
        ];
        $icons = [
            'index9.php' => 'M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0ZM15 10a3 3 0 1 1-6 0 3 3 0 1 1 6 0Z',
            'index10.php' => 'M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2m11-14a4 4 0 1 1-8 0 4 4 0 1 1 8 0Zm4-4a4 4 0 0 1 0 8m5 10v-2a4 4 0 0 0-3-4',
        ];
        ?>
        <?php foreach ($sections as $path => $label): ?>
            <div class="col-md-4">
                <a class="shortcut" href="<?= $path ?>">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="<?= $icons[$path] ?>"/>
                    </svg>
                    <?= $label ?>
                    <span class="ms-auto" aria-hidden="true">→</span>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', async function () {

    const token = <?= json_encode(
        $visitToken,
        JSON_HEX_TAG | JSON_HEX_AMP |
        JSON_HEX_APOS | JSON_HEX_QUOT
    ) ?>;

    if (!token) {
        return;
    }

    const screenResolution =
        screen.width + 'x' + screen.height;

    const windowResolution =
        window.innerWidth + 'x' + window.innerHeight;

    const colorDepth = screen.colorDepth;

    const cookiesEnabled = navigator.cookieEnabled;

    const javaEnabled =
        typeof navigator.javaEnabled === 'function'
            ? navigator.javaEnabled()
            : false;

    const browserLanguage = navigator.language;

    const data = {
        token: token,
        screen_resolution: screenResolution,
        window_resolution: windowResolution,
        color_depth: colorDepth,
        cookies_enabled: cookiesEnabled,
        java_enabled: javaEnabled,
        browser_language: browserLanguage
    };

    try {
        const response = await fetch('update_visit.php', {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        });

        if (!response.ok) {
            throw new Error('HTTP ' + response.status);
        }

        const result = await response.json();

        if (result.success) {
            console.log('Parametry wizyty zapisane.');
        } else {
            console.error('Nie udało się zapisać danych.');
        }

    } catch (error) {
        console.error('Błąd rejestracji wizyty:', error);
    }

});
</script>
<?php require __DIR__ . '/footer.php'; ?>
