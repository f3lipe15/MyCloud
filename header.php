<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';

$username = $_SESSION['username'];
$avatar = 'avatars/default.svg';
try {
    require_once __DIR__ . '/database.php';
    $link = dbConnection();
    $stmt = mysqli_prepare($link, 'SELECT avatar FROM users WHERE username = ?');
    mysqli_stmt_bind_param($stmt, 's', $username);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $dbAvatar);

    if (mysqli_stmt_fetch($stmt) && $dbAvatar
        && preg_match('~^avatars/[a-zA-Z0-9_-]+\.(svg|jpg|png|webp)$~', $dbAvatar)) {
        $avatar = $dbAvatar;
    }
    mysqli_stmt_close($stmt);
} catch (Throwable $e) {
    error_log('Blad pobierania avatara: ' . $e->getMessage());
}

$currentPage = basename($_SERVER['SCRIPT_NAME']);
$serverTools = [
    'index1.php' => 'Netstat',
    'index2.php' => 'Konfiguracja PHP',
    'index5.php' => 'Whoami – użytkownik serwera',
    'index6.php' => 'TOP – procesy serwera',
    'index7.php' => 'Lista plików',
];
$sections = [
    'index8.php' => 'DNS',
    'index9.php' => 'Geolokalizacja',
    'index10.php' => 'Goście portalu',
];

require __DIR__ . '/head.php';
?>
<body class="app-page">
<header class="site-header sticky-top">
    <nav class="navbar navbar-expand-lg" data-bs-theme="dark" aria-label="Nawigacja główna">
        <div class="container-xxl">
            <a class="navbar-brand cloud-brand" href="index.php">
                <img src="media/cloud.svg" width="36" height="30" alt="">
                Z5 – MyCloud
            </a>
            <button type="button" class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#main_nav"
                    aria-controls="main_nav" aria-expanded="false" aria-label="Menu główne">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="main_nav">
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <button class="nav-link dropdown-toggle<?= isset($serverTools[$currentPage]) ? ' active' : '' ?>"
                                type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Narzędzia serwera
                        </button>
                        <ul class="dropdown-menu">
                            <?php foreach ($serverTools as $path => $label): ?>
                                <li>
                                    <a class="dropdown-item" href="<?= $path ?>"
                                       <?= $currentPage === $path ? 'aria-current="page"' : '' ?>><?= $label ?></a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </li>
                    <?php foreach ($sections as $path => $label): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= $path ?>"
                               <?= $currentPage === $path ? 'aria-current="page"' : '' ?>><?= $label ?></a>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <div class="account-menu ms-lg-auto">
                    <a class="account-link" href="index4.php" title="Panel użytkownika">
                        <img src="<?= htmlspecialchars($avatar, ENT_QUOTES, 'UTF-8') ?>" alt=""
                             width="34" height="34" class="rounded-circle object-fit-cover">
                        <span class="text-truncate"><?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?></span>
                    </a>
                    <a href="logout.php" class="btn btn-outline-light btn-sm">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M10 4H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h5m5-13 5 5-5 5m5-5H9"/>
                        </svg>
                        Wyloguj się
                    </a>
                </div>
            </div>
        </div>
    </nav>
</header>
