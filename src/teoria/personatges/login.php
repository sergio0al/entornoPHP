<?php 

require_once("config.php");

try{
    $pdo = db();
}catch(PDOException $e){
    die("ERROR DE CONEXIÓN CON BBDDS: " . $e->getMessage());
}

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $correu = $_POST["correu"];
    $contrasenya = $_POST["contrasenya"];

    if($correu == "" || $contrasenya == ""){
        die("Falten camps per omplir");
    }else{
        $sql = "SELECT * FROM usuaris WHERE email = :correu";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            "correu" => $correu,
        ]);
        $usuari = $stmt->fetch();

        if($usuari && password_verify($contrasenya, $usuari["contrasenya"])){
            $_SESSION["usuari_id"] = $usuari["id"];
            $_SESSION["usuari_nom"] = $usuari["nom"];
            $_SESSION["usuari_rol"] = $usuari["rol"];
            header("Location: index.php");
            exit;
        }else{
            echo "Contraseña incorrecta";
        }
    }
}


?>

<h1>LOGIN DAW</h1>
<form method="POST"> 
    <label for="email">
        Email<input type="email" name="correu" required>
    </label>

    <label for="password">
        Contrasenya <input type="password" name="contrasenya" required minlength="8">
    </label>

    <button>Entrar</button>
</form>