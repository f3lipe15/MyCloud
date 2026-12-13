<?php
require_once __DIR__ . '/auth.php';

error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');

try {
    require __DIR__ . '/index.php';
} catch (Throwable $e) {
    http_response_code(200);

    echo '<h2>Wykryto blad PHP</h2>';
    echo '<pre>';

    echo 'Wersja PHP: ' . PHP_VERSION . "\n";
    echo 'Typ bledu: ' . get_class($e) . "\n";
    echo 'Komunikat: ' . htmlspecialchars($e->getMessage()) . "\n";
    echo 'Plik: ' . htmlspecialchars($e->getFile()) . "\n";
    echo 'Linia: ' . $e->getLine();

    echo '</pre>';
}
