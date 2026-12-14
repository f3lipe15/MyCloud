<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';

$username = $_SESSION['username'];
$avatar = 'avatars/default.svg';
try {
    require_once __DIR__ . '/database.php';
    $link ??= dbConnection();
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

require __DIR__ . '/head.php';
?>
<body class="app-page mt-0 pt-0">
<header class="site-header sticky-top mt-0">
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
                    <li class="nav-item">
                        <a class="nav-link d-flex align-items-center gap-2" href="mycloud.php"
                           <?= in_array($currentPage, ['mycloud.php', 'select.php'], true) ? 'aria-current="page"' : '' ?>>
                            <img src="media/cloud.svg" width="22" height="18" alt="">
                            MyCloud
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index10.php"
                           <?= $currentPage === 'index10.php' ? 'aria-current="page"' : '' ?>>Goście portalu</a>
                    </li>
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
