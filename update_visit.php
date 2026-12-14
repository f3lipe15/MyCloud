<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

header('Content-Type: application/json; charset=utf-8');

function respond(int $status, array $data): void
{
    http_response_code($status);
    echo json_encode($data);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(405, ['success' => false]);
}

$input = json_decode(file_get_contents('php://input'), true);

if (!is_array($input)) {
    respond(400, ['success' => false]);
}

$token = $input['token'] ?? '';

if (!is_string($token) ||
    !isset($_SESSION['visit_tokens'][$token])) {
    respond(403, [
        'success' => false,
        'message' => 'Nieprawidlowy token wizyty'
    ]);
}

$visitId = (int)$_SESSION['visit_tokens'][$token];

function textValue($value, int $maxLength): ?string
{
    if (!is_string($value)) {
        return null;
    }

    return substr($value, 0, $maxLength);
}

function resolutionValue($value): ?string
{
    if (!is_string($value) ||
        !preg_match('/^\d{1,5}x\d{1,5}$/', $value)) {
        return null;
    }

    return $value;
}

$screen = resolutionValue($input['screen_resolution'] ?? null);
$window = resolutionValue($input['window_resolution'] ?? null);

$depth = filter_var(
    $input['color_depth'] ?? null,
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1, 'max_range' => 128]]
);

$depth = $depth === false ? null : $depth;

$cookies = ($input['cookies_enabled'] ?? null) === true
    ? 'Tak' : 'Nie';

$java = ($input['java_enabled'] ?? null) === true
    ? 'Tak' : 'Nie';

$language = textValue(
    $input['browser_language'] ?? null,
    30
);

try {
    require_once __DIR__ . '/database.php';
    $link ??= dbConnection();

    $stmt = mysqli_prepare(
        $link,
        "UPDATE goscieportalu
         SET screen_resolution = ?,
             window_resolution = ?,
             color_depth = ?,
             cookies_enabled = ?,
             java_enabled = ?,
             browser_language = ?
         WHERE id = ?"
    );

    mysqli_stmt_bind_param(
        $stmt,
        'ssisssi',
        $screen,
        $window,
        $depth,
        $cookies,
        $java,
        $language,
        $visitId
    );

    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    unset($_SESSION['visit_tokens'][$token]);

    respond(200, ['success' => true]);

} catch (Throwable $e) {
    error_log('Blad aktualizacji wizyty: ' . $e->getMessage());

    respond(500, [
        'success' => false,
        'message' => 'Blad zapisu danych'
    ]);
}
