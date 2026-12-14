<?php

require_once("config.php");

try{
    $pdo = db();
}catch(PDOException $e){
    die("ERROR DE CONEXIÓN CON BBDDS: " . $e->getMessage());
}

$error = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $nom = $_POST["nom"];
    $correu = $_POST["correu"];
    $contrasenya = password_hash($_POST["contrasenya"], PASSWORD_DEFAULT);
    
    if($nom == "" || $correu == "" || $contrasenya == ""){
        die("Falten camps per omplir");
    }else{
        $pdo = db();
        $sql = "INSERT INTO usuaris (nom, email, contrasenya, rol) VALUES (:nom, :correu, :contrasenya, 'admin')";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            "nom" => $nom,
            "correu" => $correu,
            "contrasenya" => $contrasenya,
        ]);
        $error = "Usuari registrat correctament";
    }


}




?>

<h1>REGISTRO DAW</h1>
<form method="POST">

    <?php if($error != ""):?>
        <p><?=$error?></p>
    <?php endif ?>

    <label for="nom">
        Nom<input type="text" name="nom" required>
    </label>
    
    <label for="email">
        Email<input type="email" name="correu" required>
    </label>

    <label for="password">
        Contrasenya <input type="password" name="contrasenya" required minlength="8">
    </label>

    <button>Registrarse</button>
</form>


<a href="login.php">JA TINC UN COMPTE CREAT</a>