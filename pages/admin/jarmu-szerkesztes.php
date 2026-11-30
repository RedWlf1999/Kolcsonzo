<?php
require __DIR__ . '/../../includes/auth.php';
require_once(__DIR__.'/../../models/user.php');
require_once(__DIR__.'/../../models/db.php');
onlyAdmin();
$user=$_SESSION["user"];

require_once __DIR__ . '/../../models/car.php';
require_once __DIR__ . '/../../models/sql.php';


$rndsz =  $_GET['rndsz'] ?? '';
$auto = $rndsz !== '' ? Car::Keres($rndsz) : null;
$ujAuto = ($rndsz === '');


$uzenet = isset($_GET['mentve']) ? 'Az autó adatai elmentve.' : '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST["submit"])) {
   AutoAdatok();
}


$marka      = $auto ? $auto->getMarka() : '';
$modell     = $auto ? $auto->getModell() : '';
$kategoria  = $auto ? $auto->getKategoria() : '';
$ar         = $auto ? $auto->getAr() : '';
$ulesek     = $auto ? $auto->getUlesek() : 5;
$csomagter  = $auto ? $auto->getCsomagter() : '';
$valto      = $auto ? $auto->getValto() : '';
$uzemanyag  = $auto ? $auto->getUzemanyag() : '';
$ev         = $auto ? $auto->getEv() : date('Y');
$fogyasztas = $auto ? $auto->getFogyasztas() : '';
$leiras     = $auto ? $auto->getLeiras() : '';

$kategoriak = Sql::Kategoriak();
$markak = Sql::AutoMarkak();
$valtok = Sql::Valtok();
$uzemanyagok = Sql::Uzemanyagok();

function kivalasztva($ertek, $aktualis) {
    return $ertek === $aktualis ? 'selected' : '';
}

$pageTitle = $ujAuto ? 'Új autó' : 'Autó szerkesztése';
$pageCss = 'admin.css';
include __DIR__ . '/../../includes/header.php';
?>

<main class="page">
    <a href="jarmuvek.php" class="back-link"><i class="fa-solid fa-arrow-left"></i> Vissza a járművekhez</a>

    <?php if (!$ujAuto && !$auto): ?>
        <p class="empty">Ez az autó nem található.</p>
    <?php else: ?>
        <div class="admin-head">
            <div>
                <h1><?= $ujAuto ? 'Új autó felvétele' : 'Szerkesztés: ' . e($auto->getTeljesNev()) ?></h1>
                <p>A csillaggal (*) jelölt mezők kitöltése kötelező.</p>
            </div>
        </div>

        <?php if ($uzenet !== ''): ?>
            <p class="notice"><i class="fa-solid fa-circle-info"></i> <?= e($uzenet) ?></p>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data" class="panel admin-form">
            <h2>Alapadatok</h2>
            <div class="form-grid">
             <label>Rendszám *
                    <input type="text" name="rendszam" value="<?= e($rndsz) ?>" maxlength="10" required>
                </label>    
                 <label>Márka *
                    <select name="marka" required>
                        <option value="">Válassz…</option>
                        <?php foreach ($markak as $id => $nev): ?>
                            <option value="<?= $id ?>" <?= kivalasztva($nev, $marka) ?>>
                                <?= e($nev) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>Típus *
                    <input type="text" name="modell" value="<?= e($modell) ?>" required>
                </label>
                <label>Kategória *
                    <select name="kategoria" required>
                        <option value="">Válassz…</option>
                        <?php foreach ($kategoriak as $id => $nev): ?>
                            <option value="<?= $id ?>" <?= kivalasztva($nev, $kategoria) ?>>
                                <?= e($nev) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>Napi ár (Ft) *
                    <input type="number" name="ar" value="<?= e($ar) ?>" min="0" step="500" required>
                </label>
                <label>Évjárat *
                    <input type="number" name="ev" value="<?= e($ev) ?>" min="1990" max="<?= date('Y') + 1 ?>" required>
                </label>
            </div>

            <h2>Műszaki adatok</h2>
            <div class="form-grid">
                <label>Ülések száma *
                    <input type="number" name="ulesek" value="<?= e($ulesek) ?>" min="1" max="9" required>
                </label>
                <label>Csomagtér (liter) *
                    <input type="number" name="csomagter" value="<?= e($csomagter) ?>" min="0" required>
                </label>
                <label>Váltó *
                    <select name="valto" required>
                        <option value="">Válassz…</option>
                        <?php foreach ($valtok as $id => $nev): ?>
                            <option value="<?= $id ?>" <?= kivalasztva($nev, $valto) ?>><?= e($nev) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>Üzemanyag *
                    <select name="uzemanyag" required>
                        <option value="">Válassz…</option>
                        <?php foreach ($uzemanyagok as $id => $nev): ?>
                            <option value="<?= $id ?>" <?= kivalasztva($nev, $uzemanyag) ?>><?= e($nev) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>Fogyasztás *
                    <input type="text" name="fogyasztas" value="<?= e($fogyasztas) ?>" placeholder="pl. 5,2 l/100km" required>
                </label>
            </div>

            <h2>Leírás és kép</h2>
            <label>Leírás
                <textarea name="leiras" rows="4"><?= e($leiras) ?></textarea>
            </label>

            <div class="image-field">
                <?php if ($auto): ?>
                    <img class="image-preview" src="/Kolcsonzo/assets/pics/cars/<?= e($auto->getKep()) ?>" alt="Jelenlegi kép">
                <?php endif; ?>
                <label><?= $auto ? 'Új kép feltöltése (ha cserélnéd)' : 'Kép *' ?>
                    <input type="file" name="kep" accept="image/*" <?= $ujAuto ? 'required' : '' ?>>
                </label>
            </div>

            <div class="form-actions">
                <a href="jarmuvek.php" class="btn-secondary">Mégse</a>
                <button type="submit" name="submit" class="btn-primary">
                    <i class="fa-solid fa-floppy-disk"></i> <?= $ujAuto ? 'Autó felvétele' : 'Mentés' ?>
                </button>
            </div>
        </form>
    <?php endif; ?>
</main>

<?php include __DIR__ . '/../../includes/footer.php'; 
function AutoAdatok(){
    global $uzenet;
    global $user;
    global $auto;
    global $ujAuto;
    global $rndsz;
    $Rndsz = strtoupper(trim($_POST["rendszam"] ?? ''));
    $Marka=(int)($_POST["marka"] ?? 0);
    $Modell =trim($_POST["modell"] ?? '');
    $Kat  = (int)($_POST["kategoria"] ?? 0);
    $Ar =(int)($_POST["ar"] ?? 0);
    $Ulesek = (int)($_POST["ulesek"] ?? 0);
    $Csomagter  =(int)($_POST["csomagter"] ?? 0);
    $Valto  = (int)($_POST["valto"] ?? 0);
    $Uzemanyag  =(int)($_POST["uzemanyag"] ?? 0);
    $Ev = (int)($_POST["ev"] ?? 0);
    $Fogyasztas  = trim($_POST["fogyasztas"] ?? '');
    $Leiras = trim($_POST["leiras"] ?? '');
    $ujFajlnev="";
    
    if(strlen($Rndsz) > 10){
            $uzenet="A rendszám legfeljebb 10 karakter lehet!";
        }
    elseif($Rndsz==='' || $Marka===0 || $Modell==='' || $Kat===0 || $Ar<=0 || $Ulesek<=0 || trim($_POST["csomagter"] ?? '')==='' ||
         $Valto===0 || $Uzemanyag===0 || $Ev===0 || $Fogyasztas===''){
            $uzenet="Hiányzó mező(k) kitöltése kötelező!";
        }
        else{
            $kepNev = $auto ? $auto->getKep() : '';
            $feltoltesHiba = false;
                  
        // Megnézzük, választott-e ki új fájlt a felhasználó
        if (isset($_FILES['kep']) && $_FILES['kep']['error'] !== UPLOAD_ERR_NO_FILE) {
            
            if ($_FILES['kep']['error'] === UPLOAD_ERR_OK) {
                $engedelyezettKiterjesztesek = ['jpg', 'jpeg', 'png'];
                $eredetiNev = $_FILES['kep']['name'];
                $kiterjesztes = strtolower(pathinfo($eredetiNev, PATHINFO_EXTENSION));

                // 1. Kiterjesztés ellenőrzése
                if (!in_array($kiterjesztes, $engedelyezettKiterjesztesek)) {
                    $uzenet = "Csak JPG vagy PNG formátumú kép tölthető fel!";
                    $feltoltesHiba = true;
                } else {
                    // 2. Egyedi fájlnév generálása, hogy ne írják felül egymást (pl. 65a8f9b2c1_kpNv.jpg)
                    $ujFajlnev = uniqid() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', basename($eredetiNev));
                    $celMappa = __DIR__ . '/../../assets/pics/cars/';
                    
                    if (move_uploaded_file($_FILES['kep']['tmp_name'], $celMappa . $ujFajlnev)) {
                        $kepNev = $ujFajlnev; // Ezt a fájlnevet mentjük az adatbázisba!
                    } else {
                        $uzenet = "Hiba történt a kép szerverre mentésekor.";
                        $feltoltesHiba = true;
                    }
                }
            } else {
                $uzenet = "Hiba a fájl feltöltése során (hibakód: " . $_FILES['kep']['error'] . ").";
                $feltoltesHiba = true;
            }

        } elseif ($ujAuto) {
            // Új autó felvételénél kötelező a kép, ha nem választott ki semmit, hibát dobunk
            $uzenet = "Új autó felvételénél a kép feltöltése kötelező!";
            $feltoltesHiba = true;
        }

        // Csak akkor mentünk az adatbázisba, ha a képfeltöltés is rendben lezajlott
        if (!$feltoltesHiba) {
            if($ujAuto){
                        $uzenet = $user->AutoHozzadasa(
                                    $Rndsz,
                                    $Marka,
                                    $Modell,
                                    $Kat,
                                    $Ar,
                                    $Ulesek,
                                    $ujFajlnev,
                                    $Csomagter,
                                    $Valto,
                                    $Uzemanyag,
                                    $Ev,
                                    $Fogyasztas,
                                    $Leiras
                                    );
                $sikeres = $uzenet === "Autó elmentve!";
            }else{
                $uzenet = $user->AutoAdatokFrisstese(
                                    $rndsz,
                                    $Rndsz,
                                    $Marka,
                                    $Modell,
                                    $Kat,
                                    $Ar,
                                    $Ulesek,
                                    $kepNev,
                                    $Csomagter,
                                    $Valto,
                                    $Uzemanyag,
                                    $Ev,
                                    $Fogyasztas,
                                    $Leiras
                                    );
                $sikeres = $uzenet === "Autó adatai frissítve!";
            }
            $celMappa = __DIR__ . '/../../assets/pics/cars/';
            if (!$sikeres && $ujFajlnev !== '' && file_exists($celMappa . $ujFajlnev)) {
                unlink($celMappa . $ujFajlnev);
            }
            if ($sikeres && $auto && $ujFajlnev !== '' && $auto->getKep() !== '' && file_exists($celMappa . $auto->getKep())) {
                unlink($celMappa . $auto->getKep());
            }
            if ($sikeres) {
                header("Location: jarmu-szerkesztes.php?rndsz=" . urlencode($Rndsz) . "&mentve=1");
                exit;
            }
        }
              
    }
}

