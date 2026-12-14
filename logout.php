
<?php
session_start();

// Usuniecie danych sesji
$_SESSION = [];

// Usuniecie ciasteczka sesyjnego
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();

    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

// Zniszczenie sesji
session_destroy();

// Powrot do formularza logowania
header('Location: index3.php');
exit();
?>
