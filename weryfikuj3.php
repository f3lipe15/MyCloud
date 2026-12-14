<?php
// Uruchomienie mechanizmu sesji
session_start();

// Dane z formularza
$user = $_POST['user'] ?? '';
$pass = $_POST['pass'] ?? '';

try {
    require_once __DIR__ . '/database.php';
    $link ??= requireDbConnection();

    // Pobranie użytkownika po loginie
    $stmt = mysqli_prepare(
        $link,
        "SELECT username, password FROM users WHERE username = ?"
    );

    mysqli_stmt_bind_param($stmt, "s", $user);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $db_username, $db_password);

    $valid = mysqli_stmt_fetch($stmt) && $db_password === $pass;
    mysqli_stmt_close($stmt);

    if ($valid) {

        // Logowanie poprawne - utworzenie sesji
        session_regenerate_id(true);
        unset($_SESSION['mycloud_csrf'], $_SESSION['mycloud_flash']);

        $_SESSION['loggedin'] = true;
        $_SESSION['username'] = $db_username;

        // Przejscie do strony chronionej
        header('Location: index.php');
    } else {
        header('Location: index3.php?error=1');
    }
    exit();
} catch (Throwable $e) {
    error_log("Blad logowania: " . $e->getMessage());
    echo "Wystapil blad podczas logowania.";
}
