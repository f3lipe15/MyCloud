
<?php

function detectBrowser(): string
{
    $agent = $_SERVER['HTTP_USER_AGENT'] ?? '';

    if (stripos($agent, 'Edg/') !== false) {
        return 'Microsoft Edge';
    }
    if (stripos($agent, 'OPR/') !== false ||
        stripos($agent, 'Opera') !== false) {
        return 'Opera';
    }
    if (stripos($agent, 'Firefox/') !== false ||
        stripos($agent, 'FxiOS/') !== false) {
        return 'Mozilla Firefox';
    }
    if (stripos($agent, 'CriOS/') !== false ||
        stripos($agent, 'Chrome/') !== false) {
        return 'Google Chrome';
    }
    if (stripos($agent, 'Safari/') !== false) {
        return 'Safari';
    }

    return 'Nieznana';
}

function logVisit(mysqli $link): ?int
{
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';

    if (!filter_var($ip, FILTER_VALIDATE_IP)) {
        return null;
    }

    $browser = detectBrowser();

    $stmt = mysqli_prepare(
        $link,
        "INSERT INTO goscieportalu (ipaddress, browser)
         VALUES (?, ?)"
    );

    mysqli_stmt_bind_param($stmt, 'ss', $ip, $browser);
    mysqli_stmt_execute($stmt);

    $id = mysqli_insert_id($link);

    mysqli_stmt_close($stmt);

    return $id > 0 ? $id : null;
}
