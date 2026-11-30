<?php
require_once(__DIR__.'/../models/user.php');
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


function e($szoveg) {
    return htmlspecialchars((string) $szoveg);
}

function aktivMenu(array $oldalak): string {
    return in_array($_SERVER['PHP_SELF'], $oldalak) ? 'active' : '';
}
$szerepKor='';
$bejelentkezettNev='';

$user=$_SESSION['user'] ?? null;
if(isset($_SESSION['user'])) {
    $szerepKor = $user->getJog() ?? null;
    $bejelentkezettNev = $user->getFullnev() ?? '';
}

?>


<!DOCTYPE html>
<html lang="hu">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?= e($pageTitle ?? 'Autókölcsönző') ?></title>

        <link rel="stylesheet" href="/Kolcsonzo/assets/vendor/flatpickr/flatpickr.min.css">
        <link rel="stylesheet" href="/Kolcsonzo/assets/css/style.css">
        <link rel="stylesheet" href="/Kolcsonzo/assets/css/layout.css">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
        

        <?php if (!empty($pageCss)): ?>
            <link rel="stylesheet" href="/Kolcsonzo/assets/css/<?= $pageCss ?>">
        <?php endif; ?>
        
    </head>
    <body>
        <header class="site-header">
                <a href="<?= $szerepKor === 'Admin' ? '/Kolcsonzo/pages/admin/index.php' : '/Kolcsonzo/index.php' ?>" class="brand"><img src="/Kolcsonzo/assets/pics/logo.png" alt="">Autókölcsönző</a>

                <nav class="main-nav">
                    <?php if ($szerepKor === 'Admin'): ?>
                        <a href="/Kolcsonzo/pages/admin/jarmuvek.php" class="<?= aktivMenu(['/Kolcsonzo/pages/admin/jarmuvek.php', '/Kolcsonzo/pages/admin/jarmu-szerkesztes.php']) ?>">Járművek</a>
                        <a href="/Kolcsonzo/pages/admin/foglalasok.php" class="<?= aktivMenu(['/Kolcsonzo/pages/admin/foglalasok.php', '/Kolcsonzo/pages/admin/foglalas.php']) ?>">Foglalások</a>
                    <?php else: ?>
                        <a href="/Kolcsonzo/pages/jarmuvek.php" class="<?= aktivMenu(['/Kolcsonzo/pages/jarmuvek.php', '/Kolcsonzo/pages/jarmu.php']) ?>">Járművek</a>
                        <a href="/Kolcsonzo/pages/kolcsonzes.php" class="<?= aktivMenu(['/Kolcsonzo/pages/kolcsonzes.php']) ?>">Kölcsönzés</a>
                        <a href="/Kolcsonzo/pages/foglalasaim.php" class="<?= aktivMenu(['/Kolcsonzo/pages/foglalasaim.php']) ?>">Foglalásaim</a>
                        <a href="/Kolcsonzo/pages/adatmodositas.php" class="<?= aktivMenu(['/Kolcsonzo/pages/adatmodositas.php']) ?>">Adataim</a>
                        <a href="/Kolcsonzo/pages/kapcsolat.php" class="<?= aktivMenu(['/Kolcsonzo/pages/kapcsolat.php']) ?>">Kapcsolat</a>
                        
                    <?php endif; ?> 
                </nav>

                <div class="user-menu">
                    <?php if ($szerepKor): ?>
                        
                        <span><i class="fa-solid fa-user"></i> <?= e($bejelentkezettNev) ?></span>
                        <a href="/Kolcsonzo/pages/logout.php" class="btn-outline">Kijelentkezés</a>
                    <?php else: ?>
                        <a href="/Kolcsonzo/pages/login.php">Bejelentkezés</a>
                        <a href="/Kolcsonzo/pages/regisztracio.php" class="btn-outline">Regisztráció</a>
                    <?php endif; ?>

                </div>
        </header>