
<?php
session_start();

// Sprawdzenie, czy użytkownik jest zalogowany
if (empty($_SESSION['loggedin'])) {
    header('Location: index3.php');
    exit();
}

$username = $_SESSION['username'] ?? '';
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Panel uzytkownika</title>
</head>
<body>

<h2>Witaj w panelu uzytkownika!</h2>

<p>
    Jestes zalogowany jako:
    <strong>
        <?php echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); ?>
    </strong>
</p>

<p>Ta strona jest dostepna tylko dla zalogowanych uzytkowników.</p>

<a href="logout.php">Wyloguj się</a>

</body>
</html>
