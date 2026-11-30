<?php
require_once __DIR__ . '/car.php';
require_once(__DIR__.'/db.php');

class Booking {
    private int $id;
    private string $rndsz;
    private string $nev;
    private string $email;
    private string $atvetel;
    private string $leadas;
    private string $hely;
    private string $statusz;
    private string $letrehozva;
    private int $userId;
    

    public function __construct(
        int $id, string $rndsz, string $nev, string $email, string $atvetel,
        string $leadas, string $hely, string $statusz, string $letrehozva, int $userId = 0
    ) {
        $this->id = $id;
        $this->rndsz = $rndsz;
        $this->nev = $nev;
        $this->email = $email;
        $this->atvetel = $atvetel;
        $this->leadas = $leadas;
        $this->hely = $hely;
        $this->statusz = $statusz;
        $this->letrehozva = $letrehozva;
        $this->userId = $userId;
    }

    //Getterek
    public function getId(): int            { return $this->id; }
    public function getAutoRndsz(): string        { return $this->rndsz; }
    public function getNev(): string        { return $this->nev; }
    public function getEmail(): string      { return $this->email; }
    public function getAtvetel(): string    { return $this->atvetel; }
    public function getLeadas(): string     { return $this->leadas; }
    public function getHely(): string       { return $this->hely; }
    public function getStatusz(): string    { return $this->statusz; }
    public function getLetrehozva(): string { return $this->letrehozva; }
    public function getUserId(): int        { return $this->userId; }

    // A foglalt autó
    public function getAuto(): ?Car {
        $rndsz=$this->getAutoRndsz();
        global $conn;
        $stmt = mysqli_prepare($conn,"SELECT * FROM cars 
                                INNER JOIN automarka on cars.MarkaID = automarka.id 
                                INNER JOIN kategoriak on cars.kategoriaID = kategoriak.id
                                INNER JOIN valtotipusok on cars.valtoID = valtotipusok.id
                                INNER JOIN uzemanyagtipusok on cars.uzemanyagID = uzemanyagtipusok.id
                                 WHERE Rendszam = ?");
        mysqli_stmt_bind_param($stmt,"s",$rndsz);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);
        if (!$row) {
            return null;
        }
        return new Car(
            $row['Rendszam'],
            $row['Marka'],
            $row['Modell'],
            $row['kategoria'],
            $row['kep'],
            (int)$row['Ar'],
            (int)$row['ulesek'],
            (int)$row['csomagter'],
            $row['Tipus'],
            $row['tipus'],
            (int)$row['gyartasiEv'],
            $row['fogyasztas'],
            $row['leiras'],
        );
    }

    // Hány napra szól a foglalás
    public function getNapok(): int {
        return (int) ((strtotime($this->leadas) - strtotime($this->atvetel)) / 86400);
    }

    // A bérleti díj összesen (napi ár × napok)
    public function getOsszeg(): int {
        $auto = $this->getAuto();
        return $auto ? $auto->getAr() * $this->getNapok() : 0;
    }

    // Az átvételi hely olvasható neve
    public function getHelyNev(): string {
        $helyek = [
            'belvaros'  => 'Budapest – Belváros',
            'repuloter' => 'Budapest – Liszt Ferenc repülőtér',
            'gyor'      => 'Győr',
        ];
        return $helyek[$this->hely] ?? $this->hely;
    }

    // A státusz olvasható neve
    public function getStatuszNev(): string {
        $statuszok = [
            'fuggoben'    => 'Függőben',
            'jovahagyva'  => 'Jóváhagyva',
            'folyamatban' => 'Folyamatban',
            'lezarva'     => 'Lezárva',
            'lemondva'    => 'Lemondva',
        ];
        return $statuszok[$this->statusz] ?? $this->statusz;
    }

    // Dátum kiírása magyar formában, pl. 2026. 10. 31.
    public static function datum(string $datum): string {
        return date('Y. m. d.', strtotime($datum));
    }

    // A mai naptól számított dátum, pl. nap(5) = 5 nap múlva, nap(-3) = 3 napja
    private static function nap(int $eltolas): string {
        return date('Y-m-d', strtotime($eltolas . ' days'));
    }

    // ===== Foglalás adatok =====
    public static function osszes(): array {
    #region    
    /*return [
            new Booking(id: 1, rndsz: "DEF354", nev: 'Teszt Elek', email: 'teszt.elek@email.hu',
                        atvetel: self::nap(5), leadas: self::nap(9), hely: 'belvaros',
                        statusz: 'fuggoben', letrehozva: self::nap(-1)),

            new Booking(id: 2, rndsz: "DEF354", nev: 'Teszt Elek', email: 'teszt.elek@email.hu',
                        atvetel: self::nap(20), leadas: self::nap(23), hely: 'repuloter',
                        statusz: 'jovahagyva', letrehozva: self::nap(-4)),

            new Booking(id: 3, rndsz: "DEF354", nev: 'Teszt Elek', email: 'teszt.elek@email.hu',
                        atvetel: self::nap(-30), leadas: self::nap(-26), hely: 'belvaros',
                        statusz: 'lezarva', letrehozva: self::nap(-40)),

            new Booking(id: 4, rndsz: "DEF354", nev: 'Teszt Elek', email: 'teszt.elek@email.hu',
                        atvetel: self::nap(-60), leadas: self::nap(-58), hely: 'gyor',
                        statusz: 'lemondva', letrehozva: self::nap(-70)),

            new Booking(id: 5, rndsz: "DEF354", nev: 'Kovács Anna', email: 'kovacs.anna@email.hu',
                        atvetel: self::nap(-1), leadas: self::nap(3), hely: 'repuloter',
                        statusz: 'folyamatban', letrehozva: self::nap(-8)),

            new Booking(id: 6, rndsz: "DEF354", nev: 'Nagy Péter', email: 'nagy.peter@email.hu',
                        atvetel: self::nap(2), leadas: self::nap(6), hely: 'belvaros',
                        statusz: 'fuggoben', letrehozva: self::nap(0)),

            new Booking(id: 7, rndsz: "DEF354", nev: 'Szabó Júlia', email: 'szabo.julia@email.hu',
                        atvetel: self::nap(10), leadas: self::nap(14), hely: 'gyor',
                        statusz: 'jovahagyva', letrehozva: self::nap(-2)),

            new Booking(id: 8, rndsz: "DEF354", nev: 'Tóth Gábor', email: 'toth.gabor@email.hu',
                        atvetel: self::nap(-10), leadas: self::nap(-5), hely: 'belvaros',
                        statusz: 'lezarva', letrehozva: self::nap(-15)),
        ];*/
        #endregion
        $sql = "SELECT foglalasok.id, userID, cars.Rendszam, Mikortol, Meddig, Letrehozva, hely, szamlazasi_cim, megjegyzes, statusz, foglalasok.VNev, foglalasok.KNev, Okmany, foglalasok.Jogositvany, email  FROM foglalasok 
                                INNER JOIN telepulesek on foglalasok.telepulesID = telepulesek.id
                                INNER JOIN user on foglalasok.userID = user.id
                                INNER JOIN cars on foglalasok.Rendszam = cars.Rendszam
                                INNER JOIN atvetelihelyek on foglalasok.atvetelihelyID = atvetelihelyek.id";
        $stmt = mysqli_prepare($GLOBALS["conn"], $sql);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $foglalasok= [];
        
        while($row =  mysqli_fetch_assoc($result)){
            $foglalasok[] = new Booking(
                (int)$row['id'],   
                $row['Rendszam'],
                $row['VNev'].' '.$row["KNev"],
                $row['email'],
                $row['Mikortol'],
                $row['Meddig'],
                $row['hely'],
                $row['statusz'],
                $row['Letrehozva'],
                (int)$row['userID']
            );
        }
        return $foglalasok;
       
   
    
        }

    public static function keres(int $id): ?Booking {
        foreach (self::osszes() as $foglalas) {
            if ($foglalas->getId() === $id) {
                return $foglalas;
            }
        }
        return null;
    }

    // Egy felhasználó foglalásai (az azonosítója alapján)
    public static function felhasznaloFoglalasai(int $userId): array {
        $eredmeny = [];
        foreach (self::osszes() as $foglalas) {
            if ($foglalas->getUserId() === $userId) {
                $eredmeny[] = $foglalas;
            }
        }
        return $eredmeny;
    }
}
