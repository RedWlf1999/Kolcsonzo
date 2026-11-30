<?php
    require_once(__DIR__.'/../models/user.php');
    require_once(__DIR__.'/../models/db.php');
    session_start();

    $errors = checkRegisztracio();
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Regisztráció</title>
    <link rel="stylesheet" href="/Kolcsonzo/assets/css/style.css">
    <link rel="stylesheet" href="/Kolcsonzo/assets/css/auth.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="auth-page">
    <main>
        <img src="/Kolcsonzo/assets/pics/logo.png" alt="" class="auth-logo">
        <h1>Regisztráció</h1>
        <p class="subtitle">Hozd létre a fiókodat.</p>
        <?php foreach ($errors as $hiba): ?>
            <p class="alert-error"><i class="fa-solid fa-circle-exclamation"></i> <?= htmlspecialchars($hiba) ?></p>
        <?php endforeach; ?>
        <form method="post">
            <input type="email" name="email" id="email" placeholder="E-mail" value="<?= htmlspecialchars($_POST["email"] ?? '') ?>" required/><br>
            <input type="text" name="Vnev" id="Vnev" placeholder="Vezetéknév" value="<?= htmlspecialchars($_POST["Vnev"] ?? '') ?>" required/><br>
            <input type="text" name="Knev" id="KNev" placeholder="Keresztnév" value="<?= htmlspecialchars($_POST["Knev"] ?? '') ?>" required/><br>
            <input type="password" name="password" id="password" placeholder="Jelszó" required/><br>
            <input type="password" name="password2" id="password2" placeholder="Jelszó megerősítése" required/><br>
            <input type="tel" name="telszam" id="telszam" placeholder="+36301234567" value="<?= htmlspecialchars($_POST["telszam"] ?? '') ?>"
                   pattern="\+?[0-9]{9,11}" title="Pl. +36301234567" required/><br>

            <label class="checkbox"><input type="checkbox" name="aszf" required>Elfogadom a felhasználási feltételeket</label>

            <button type="submit" name="submit">Regisztráció</button>

        </form>

        <p class="register-text">Már van fiókod? <a href="login.php">Jelentkezz be!</a></p>

    </main>
    <script src="/Kolcsonzo/assets/js/regisztracio.js"></script>
</body>
</html>
<?php
function checkRegisztracio(): array{
    global $conn;
    $errors=[];
    if(!isset($_POST["submit"])){
        return $errors;
    }

    $email=trim($_POST["email"] ?? '');
    $vnev=trim($_POST["Vnev"] ?? '');
    $knev=trim($_POST["Knev"] ?? '');
    $password1=$_POST["password"] ?? '';
    $password2=$_POST["password2"] ?? '';
    $telszam=str_replace(' ', '', trim($_POST["telszam"] ?? ''));

    if(empty($email)||empty($vnev)||empty($knev)||empty($password1)||empty($password2)||empty($telszam)){
        array_push($errors, "Minden mező kitöltése kötelező!");
        return $errors;
    }
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        array_push($errors, "Érvénytelen e-mail cím!");
    }
    if(!preg_match('/^\+?[0-9]{9,11}$/', $telszam)){
        array_push($errors, "A telefonszám formátuma nem megfelelő (pl. +36301234567)!");
    }
    if(strlen($password1) < 8 || !preg_match('/[0-9]/', $password1) || !preg_match('/[!@#$%&*?._-]/', $password1)){
        array_push($errors, "A jelszó legalább 8 karakter legyen, és tartalmazzon számot és speciális karaktert!");
    }
    if($password1!==$password2){
        array_push($errors, "A két jelszó nem egyezik!");
    }
    if(count($errors)>0){
        return $errors;
    }

    $stmt = mysqli_prepare($conn,"SELECT * FROM user WHERE email = ?");
    mysqli_stmt_bind_param($stmt,"s",$email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $results = mysqli_fetch_all($result);
    if(count($results)>0){
        array_push($errors,"Ez az e-mail cím már foglalt!");
        return $errors;
    }

    $hash_pass=password_hash($password1,PASSWORD_BCRYPT);
    $uresmezo="";
    $stmt = mysqli_prepare($conn,"INSERT INTO user (VNev, KNev, email, password, telszam, szemigazolvanyszam, jogositvanyszam) VALUES (?,?,?,?,?,?,?)");
    mysqli_stmt_bind_param($stmt,"sssssss",$vnev,$knev,$email,$hash_pass,$telszam,$uresmezo,$uresmezo);
    mysqli_stmt_execute($stmt);

    $user = new Customer((int)mysqli_insert_id($conn), $vnev, $knev, $email, $telszam, "Felhasznalo", "", "");
    session_regenerate_id(true);
    $_SESSION["user"] = $user;
    header("Location: kolcsonzes.php");
    exit;
}
