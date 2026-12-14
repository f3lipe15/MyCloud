<?php
require_once __DIR__ . '/mycloud_storage.php';

// Dane z formularza
$user = is_string($_POST['user'] ?? null) ? trim($_POST['user']) : '';
$pass = $_POST['pass'] ?? '';
$pass2 = $_POST['pass2'] ?? '';

if ($user === '' || $pass === '' || $pass2 === '') {
    exit("Wypelnij wszystkie pola formularza.");
}

if ($pass !== $pass2) {
    exit("Podane hasla nie sa identyczne.");
}

if (strlen($user) > 20 || strlen($pass) > 20) {
    exit("Login lub haslo jest za dlugie.");
}

if (!myCloudValidLogin($user)) {
    header('Location: rejestruj.php?error=login', true, 303);
    exit;
}

$uploadedPath = null;
$directory = null;

try {
    require_once __DIR__ . '/database.php';
    $link ??= requireDbConnection();

    // Sprawdzenie loginu
    $stmt = mysqli_prepare(
        $link,
        "SELECT id FROM users WHERE username = ?"
    );

    mysqli_stmt_bind_param($stmt, "s", $user);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    if (mysqli_stmt_num_rows($stmt) > 0) {
        mysqli_stmt_close($stmt);

        header('Location: rejestruj.php?error=exists', true, 303);
        exit();
    }

    mysqli_stmt_close($stmt);

    // Domyslny avatar
    $avatar = 'avatars/default.svg';

    // Sprawdzenie przeslanego zdjecia
    if (isset($_FILES['avatar']) &&
        $_FILES['avatar']['error'] !== UPLOAD_ERR_NO_FILE) {

        $file = $_FILES['avatar'];

        if ($file['error'] !== UPLOAD_ERR_OK) {
            exit("Blad przesylania avatara.");
        }

        // Maksymalnie 2 MB
        if ($file['size'] > 2 * 1024 * 1024) {
            exit("Avatar nie moze przekraczac 2 MB.");
        }

        // Sprawdzenie rzeczywistego typu pliku
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);

        $allowed = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ];

        if (!isset($allowed[$mime])) {
            exit("Dozwolone formaty: JPG, PNG, WEBP.");
        }

        // Zapis zdjecia
        $filename = bin2hex(random_bytes(16)) .
                    '.' . $allowed[$mime];

        $uploadedPath = __DIR__ . '/avatars/' . $filename;

        if (!move_uploaded_file(
            $file['tmp_name'],
            $uploadedPath
        )) {
            throw new RuntimeException(
                "Nie udalo sie zapisac avatara."
            );
        }

        $avatar = 'avatars/' . $filename;
    }

    // Utwórz prywatny katalog przed zapisaniem konta.
    $directory = myCloudDirectory($user, true);

    // Dodanie uzytkownika do bazy
    $stmt = mysqli_prepare(
        $link,
        "INSERT INTO users (username, password, avatar)
         VALUES (?, ?, ?)"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "sss",
        $user,
        $pass,
        $avatar
    );

    if (!mysqli_stmt_execute($stmt)) {
        throw new RuntimeException('Nie udało się zapisać konta.');
    }
    $directory = null;
    mysqli_stmt_close($stmt);

    header('Location: index3.php?registered=1', true, 303);
    exit();
} catch (Throwable $e) {

    // Po nieudanym INSERT usuń wyłącznie nowy, pusty katalog.
    if ($directory !== null) {
        @rmdir($directory);
    }

    if ($uploadedPath !== null && is_file($uploadedPath)) {
        @unlink($uploadedPath);
    }

    error_log("Blad rejestracji: " . $e->getMessage());
    header('Location: rejestruj.php?error=registration', true, 303);
    exit;
}
