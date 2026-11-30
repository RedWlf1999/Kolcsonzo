<?php
require_once(__DIR__.'/../models/user.php');
require_once(__DIR__.'/../models/db.php');
require __DIR__ . '/../includes/auth.php';
onlyCustomer();
$user=$_SESSION["user"];

require __DIR__ . '/../models/car.php';
require __DIR__ . '/../models/sql.php';
require_once(__DIR__.'/../models/helyek.php');
require_once(__DIR__.'/../models/extra.php');

$sql = new Sql($conn);

$extrakListaja=$sql->Extrak();
$ma = date('Y-m-d');
$legkesobbiSzuletes = date('Y-m-d', strtotime('-21 years'));
$legkesobbiJogsi = date('Y-m-d', strtotime('-1 year'));

$hibak = foglalas($sql);

$pageTitle = 'Foglalás';
$pageCss = 'kolcsonzes.css';

//tömbök
$autok=[];
$atvetelihelyek = $sql->AtveteliHelyek();
$autokJs = [];
foreach ($sql->AutokListaja() as $a) {
    $autokJs[$a->getRndsz()] = [
        'nev' => $a->getTeljesNev(),
        'ar'  => $a->getAr(),
        'kep' => $a->getKep(),
    ];
}


$valasztottId = $_POST['auto_rndsz'] ?? $_GET['auto_rndsz'] ?? '';
$atvetel = $_POST['atvetel'] ?? $_GET['atvetel'] ?? '';
$leadas  = $_POST['leadas'] ?? $_GET['leadas'] ?? '';
if ($atvetel !== '' && $leadas !== '' && $atvetel <= $leadas) {
    $autok = $sql->SzabadAutok($atvetel, $leadas);
} else {
    $autok = $sql->AutokListaja();
}




include __DIR__ . '/../includes/header.php';
?>
<script>

    const AUTOK = <?= json_encode($autokJs, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>;
</script>

<section class="page-banner">
    <h1>Autó foglalása</h1>
</section>

<main class="page">
    <?php foreach ($hibak as $hiba): ?>
        <p class="form-error"><i class="fa-solid fa-circle-exclamation"></i> <?= e($hiba) ?></p>
    <?php endforeach; ?>
    <form method="post" class="booking-layout">

        <div class="booking-form">

            <section class="form-section">
                <h2><span class="step">1</span> Autó és időpont</h2>
                 <div class="form-row">
                    <label>Átvétel
                        <input type="date" id="atvetel" name="atvetel" value="<?= e($atvetel) ?>" min="<?= $ma ?>" required>
                    </label>
                    <label>Leadás
                        <input type="date" id="leadas" name="leadas" value="<?= e($leadas) ?>" min="<?= $ma ?>" required>
                    </label>
                </div>

                <label>Autó
                   
                     <select name="auto_rndsz" id="auto" <?= ($atvetel === '' || $leadas === '')? 'disabled' : '' ?> required>
                        <option value="">Válassz autót…</option>
                        <?php foreach ($autok as $auto): ?>
                           <option value="<?= e($auto->getRndsz()) ?>" <?= $auto->getRndsz() === $valasztottId ? 'selected' : '' ?>>
                                <?= e($auto->getTeljesNev()) ?> – <?= number_format($auto->getAr(), 0, ',', ' ') ?> Ft/nap
                            </option>
                            
                        <?php endforeach; ?>
                    </select>
                </label>
               
                <label>Átvételi hely
                    <select name="hely" required>
                        <option value="">Hol szeretnéd átvenni?</option>
                        <?php foreach ($atvetelihelyek as $hely): ?>
                           
                            <option value="<?= e($hely->getID()) ?>" <?= (string)$hely->getID() === ($_POST['hely'] ?? '') ? 'selected' : '' ?>>
                                <?= htmlspecialchars($hely->getHely()) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>
            </section>

            <section class="form-section">
                <h2><span class="step">2</span> Extrák</h2>
                <div class="extras">
                    <?php foreach ($extrakListaja as  $extra): ?>
                        <label class="extra">
                            <input type="checkbox" name="extrak[]" value="<?= e($extra->getID()) ?>" data-ar="<?= e($extra->getAr()) ?>" <?= in_array((string)$extra->getID(), $_POST['extrak'] ?? [], true) ? 'checked' : '' ?>>
                            <i class="fa-solid <?= e($extra->getIkon()) ?>"></i>
                            <span class="extra-name"><?= e($extra->getNev()) ?></span>
                            <span class="extra-price">+<?= number_format($extra->getAr(), 0, ',', ' ') ?> Ft/nap</span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </section>

            <section class="form-section">
                <h2><span class="step">3</span> Személyes adatok</h2>
                <div class="form-row">
                    <label>Teljes név
                        <input type="text" name="nev" value="<?= e($user->getFullnev()) ?>" class="zarolt" readonly>
                    </label>
                    <label>Születési dátum
                        <input type="date" name="szuletesi_datum" value="<?= e($_POST['szuletesi_datum'] ?? '') ?>" max="<?= $legkesobbiSzuletes ?>" required>
                        <small>Legalább 21 évesnek kell lenned.</small>
                    </label>
                </div>
                <div class="form-row">
                    <label>Telefonszám
                        <input type="tel" name="telefon" placeholder="+36 30 123 4567" value="<?= e($_POST['telefon'] ?? $user->getTelefonszam()) ?>" required>
                    </label>
                    <label>E-mail
                        <input type="email" name="email" value="<?= e($user->getEmail()) ?>" class="zarolt" readonly>
                    </label>
                </div>
                <div class="form-row form-row-3">
                    <label>Irányítószám
                        <input type="text" id="irsz" name="iranyitoszam" value="<?= e($_POST['iranyitoszam'] ?? '') ?>" pattern="[0-9]{4}" maxlength="4"
                               placeholder="1234" title="4 számjegy" required>
                    </label>
                    <label>Település
                        <input type="text" id="telep" name="telepules" value="<?= e($_POST['telepules'] ?? '') ?>" required>
                    </label>
                    <label>Utca, házszám
                        <input type="text" name="cim" value="<?= e($_POST['cim'] ?? '') ?>" maxlength="50" required>
                    </label>
                </div>
            </section>

            <section class="form-section">
                <h2><span class="step">4</span> Okmányok</h2>
                <div class="form-row">
                    <label>Személyi igazolvány / útlevél száma
                        <input type="text" name="szemelyi_szam" placeholder="123456AB" value="<?= e($_POST['szemelyi_szam'] ?? $user->getSzemelyUtlevel()) ?>"
                               pattern="[0-9]{6}[A-Za-z]{2}|[A-Za-z]{2}[0-9]{6,7}" title="Pl. 123456AB vagy AB1234567" required>
                    </label>
                    <label>Jogosítvány száma
                        <input type="text" name="jogsi_szam" placeholder="AB123456" value="<?= e($_POST['jogsi_szam'] ?? $user->getJogositvany()) ?>"
                               pattern="[A-Za-z]{2}[0-9]{6}" title="Pl. AB123456" required>
                    </label>
                </div>
                <div class="form-row">
                    <label>Jogosítvány kiállításának dátuma
                        <input type="date" name="jogsi_kiallitas" value="<?= e($_POST['jogsi_kiallitas'] ?? '') ?>" max="<?= $legkesobbiJogsi ?>" required>
                        <small>Legalább 1 éve meglévő jogosítvány szükséges.</small>
                    </label>
                    <label>Jogosítvány lejárata
                        <input type="date" name="jogsi_lejarat" value="<?= e($_POST['jogsi_lejarat'] ?? '') ?>" min="<?= $ma ?>" required>
                    </label>
                </div>

                <label>Megjegyzés
                    <textarea name="megjegyzes" rows="3" maxlength="255" placeholder="Pl. várható érkezési idő, egyéb kérés"><?= e($_POST['megjegyzes'] ?? '') ?></textarea>
                </label>
                <label class="checkbox">
                    <input type="checkbox" name="aszf" required>
                    Elfogadom a bérlési feltételeket és az adatkezelési tájékoztatót
                </label>
            </section>
        </div>


        <aside class="booking-summary">
            <h2>Összesítő</h2>
            <img id="osszesito-kep" src="" alt="" hidden>
            <p class="summary-car" id="osszesito-auto">Még nincs autó kiválasztva</p>

            <dl class="summary-list">
                <dt>Napok száma</dt>  <dd id="osszesito-napok">–</dd>
                <dt>Bérleti díj</dt>  <dd id="osszesito-berles">–</dd>
                <dt>Extrák</dt>       <dd id="osszesito-extrak">–</dd>
            </dl>

            <div class="summary-total">
                <span>Összesen</span>
                <strong id="osszesito-osszeg">–</strong>
            </div>

            <button type="submit" class="btn-accent-full" name="submit">Foglalás véglegesítése</button>
        </aside>
    </form>
</main>
<script>
    const irszInput = document.getElementById('irsz');
    const varosInput = document.getElementById('telep');

    irszInput.addEventListener('blur', function() {
        const irsz = irszInput.value.trim();

        // Csak akkor indítunk lekérdezést, ha 4 számjegyből áll
        if (/^\d{4}$/.test(irsz)) {
            fetch('../models/varos_keres.php?irsz=' + irsz)
                .then(response => response.json())
                .then(data => {
                    if (data.varos) {
                        varosInput.value = data.varos;
                    } else {
                        varosInput.value = '';
                        alert('Nincs ilyen irányítószám az adatbázisban!');
                    }
                })
                .catch(error => console.error('Hiba történt:', error));
        }
    });
   </script>
  

<script src="/Kolcsonzo/assets/js/kolcsonzes.js"></script>

<script>
    const datumAtvetel = document.getElementById('atvetel');
    const datumLeadas = document.getElementById('leadas');
    const autoValaszto = document.getElementById('auto');

    // 1. Oldalbetöltéskor CSAK az autón futtatjuk le a kolcsonzes.js-t (ez nem tölti újra az oldalt!)
    const voltDisabled = autoValaszto.disabled;
    autoValaszto.disabled = false;
    autoValaszto.dispatchEvent(new Event('change'));
    autoValaszto.disabled = voltDisabled;

    // 2. CSAK EZUTÁN kötjük rá a dátumokra az újratöltő függvényt, hogy csak valódi felhasználói kattintásra fusson le
    function datumValtozott() {
        if (datumAtvetel.value !== '' && datumLeadas.value !== '') {
            const kivalasztottAuto = autoValaszto.value || <?= json_encode($valasztottId, JSON_HEX_TAG) ?>;
            window.location.href = '?' + new URLSearchParams({auto_rndsz: kivalasztottAuto, atvetel: datumAtvetel.value, leadas: datumLeadas.value});
        }
    }

    datumAtvetel.addEventListener('change', datumValtozott);
    datumLeadas.addEventListener('change', datumValtozott);
</script>
<?php
include __DIR__ . '/../includes/footer.php'; 
function foglalas(Sql $sql): array{
    global $user;
    $hibak = [];
    if(!isset($_POST["submit"])){
        return $hibak;
    }

    $rndsz = $_POST["auto_rndsz"] ?? '';
    $atvetel = $_POST["atvetel"] ?? '';
    $leadas = $_POST["leadas"] ?? '';
    $hely = (int)($_POST["hely"] ?? 0);
    $cim = trim($_POST["cim"] ?? '');
    $telefon = str_replace(' ', '', trim($_POST["telefon"] ?? ''));
    $szemelyi = strtoupper(trim($_POST["szemelyi_szam"] ?? ''));
    $jogsi = strtoupper(trim($_POST["jogsi_szam"] ?? ''));
    $telepulesId = $sql->getTelepulesID((int)($_POST["iranyitoszam"] ?? 0));

    if($atvetel === '' || $leadas === '' || $atvetel < date('Y-m-d') || $leadas < $atvetel){
        $hibak[] = "Hibás átvételi vagy leadási dátum.";
    }else{
        $szabad = false;
        foreach($sql->SzabadAutok($atvetel, $leadas) as $auto){
            if($auto->getRndsz() === $rndsz){
                $szabad = true;
            }
        }
        if(!$szabad){
            $hibak[] = "A kiválasztott autó ebben az időszakban nem foglalható.";
        }
    }
    if($hely === 0){
        $hibak[] = "Válassz átvételi helyet.";
    }
    if($telepulesId === null){
        $hibak[] = "Nincs ilyen irányítószám.";
    }
    if($cim === ''){
        $hibak[] = "Add meg a címedet.";
    }
    if(!preg_match('/^\+?[0-9]{9,11}$/', $telefon)){
        $hibak[] = "A telefonszám formátuma nem megfelelő (pl. +36301234567).";
    }
    if(!preg_match('/^([0-9]{6}[A-Z]{2}|[A-Z]{2}[0-9]{6,7})$/', $szemelyi)){
        $hibak[] = "A személyi igazolvány / útlevél számának formátuma nem megfelelő (pl. 123456AB vagy AB1234567).";
    }
    if(!preg_match('/^[A-Z]{2}[0-9]{6}$/', $jogsi)){
        $hibak[] = "A jogosítvány számának formátuma nem megfelelő (pl. AB123456).";
    }
    if(count($hibak) > 0){
        return $hibak;
    }

    $extrak = [];
    foreach($sql->Extrak() as $extra){
        if(in_array((string)$extra->getID(), $_POST["extrak"] ?? [], true)){
            $extrak[] = $extra->getID();
        }
    }

    $user->setTelefonszam($telefon);
    $user->setSzemelyUtlevel($szemelyi);
    $user->setJogositvany($jogsi);
    $user->AdatokModositasa();

    $user->AutoFogalalasa(
                          $rndsz,
                          $atvetel,
                          $leadas,
                          $hely,
                          $telepulesId,
                          $cim,
                          trim($_POST["megjegyzes"] ?? ''),
                          $extrak
                          );

    header("Location: foglalasaim.php");
    exit;
}
