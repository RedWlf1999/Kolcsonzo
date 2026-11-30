<?php
require_once(__DIR__.'/../models/user.php');
require_once(__DIR__.'/../models/db.php');
require_once(__DIR__.'/../models/sql.php');
session_start();

$error = '';
$email = trim($_POST["email"] ?? '');
if(isset($_POST["submit"])){
    $error = checkLogin();
}

?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bejelentkezés</title>
    <link rel="stylesheet" href="/Kolcsonzo/assets/css/style.css">
    <link rel="stylesheet" href="/Kolcsonzo/assets/css/auth.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="auth-page">
    <main>
        <img src="/Kolcsonzo/assets/pics/logo.png" alt="" class="auth-logo">
        <h1>Autókölcsönző</h1>
        <p class="subtitle">Jelentkezz be az autófoglaláshoz.</p>
        <?php if ($error !== ''): ?>
            <p class="alert-error"><i class="fa-solid fa-circle-exclamation"></i> <?= htmlspecialchars($error) ?></p>
        <?php endif; ?>
        <form method="post">
            <div class="input-icon">
                <i class="fa-solid fa-user"></i>
                <input type="email" name="email" placeholder="E-mail" value="<?= htmlspecialchars($email) ?>" required>
            </div>
            <div class="input-icon">
                <i class="fa-solid fa-lock"></i>
                <input type="password" name="password" placeholder="Jelszó" required>
            </div>
            <button type="submit" name="submit">Bejelentkezés</button>
        </form>
        <p class="register-text">
            Még nincs fiókod? <a href="regisztracio.php">Regisztrálj!</a>
        </p>
    </main>
</body>
</html>
<?php
function checkLogin(){
        global $conn;
   
        $email = trim($_POST["email"] ?? '');
        $password = $_POST["password"] ?? '';
        
        $stmt = mysqli_prepare($conn,"SELECT * FROM user WHERE email = ?");
        mysqli_stmt_bind_param($stmt,"s",$email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $results = mysqli_fetch_all($result);
        
        if(count($results)==1){
          
            if(password_verify($password,$results[0][4])){
                if($results[0][6]===2){
                    $user = new Customer((int)$results[0][0],$results[0][1],$results[0][2],$results[0][3],$results[0][5], Sql::findJog($results[0][6]), $results[0][7],$results[0][8]);
                    session_regenerate_id(true);
                    header("Location:kolcsonzes.php");
                }else{
                    $user = new Admin((int)$results[0][0],$results[0][1],$results[0][2],$results[0][3],$results[0][5], Sql::findJog($results[0][6]));
                    session_regenerate_id(true);
                    header("Location:admin/index.php");
                }
                $_SESSION["user"]= $user;
               
               
                exit;
            }else {
                return "Hibás e-mail cím vagy jelszó";
            }

         }else{
            return "Hibás e-mail cím vagy jelszó";
        }

        $sor = $results[0];
        if((int)$sor[6]===3){
            $user = new Customer((int)$sor[0],$sor[1],$sor[2],$sor[3],$sor[5], "Felhasznalo", $sor[7] ?? '',$sor[8] ?? '');
            $cel = "kolcsonzes.php";
            $vissza = $_GET["vissza"] ?? '';
            if(str_starts_with($vissza, '/Kolcsonzo/') && !str_starts_with($vissza, '/Kolcsonzo/pages/admin/')){
                $cel = $vissza;
            }
        }else{
            $user = new Admin((int)$sor[0],$sor[1],$sor[2],$sor[3],$sor[5], "Admin");
            $cel = "admin/index.php";
        }

        session_regenerate_id(true);
        $_SESSION["user"] = $user;
        header("Location: ".$cel);
        exit;
}
