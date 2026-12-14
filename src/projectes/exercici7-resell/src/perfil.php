<?php

require_once("config.php");

try {
    $pdo = db();
} catch (PDOException $e) {
    die("ERROR DE CONEXIÓN CON BBDDS: " . $e->getMessage());
}

$error = "";


if(!isset($_SESSION["usuari_id"])){
    header("Location: index.php");
    exit;
}


$slq = "SELECT * FROM usuaris WHERE id = :id";
$stmt = $pdo->prepare($slq);
$stmt->execute(["id" => $_SESSION["usuari_id"]]);
$perfil = $stmt->fetch();



if($_SERVER["REQUEST_METHOD"] === "POST"){
    $nom = $_POST["nom"];
    $avatar = $_POST["avatar"];
    $slq = "UPDATE usuaris set nom = '$nom', avatar = '$avatar' WHERE id = :id";
    $stmt = $pdo->prepare($slq);
    $stmt->execute(["id" => $_SESSION["usuari_id"]]);
    $_SESSION["usuari_nom"] = $nom;

    $error = "Todos los cambios han sido aplicados correctamente.";
}



?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <title>Mi perfil</title>
</head>
<body>

    <?php include("header-footer/Header.php"); ?>

    <main class="perfil">
        <section class="perfil-card">

            <div class="perfil-cabecera">
                <img class="perfil-avatar" src="<?= $perfil["avatar"] ?>" alt="Avatar">
                <div>
                    <h1 class="perfil-titulo">Mi perfil</h1>
                    <p class="perfil-correo"><?=$perfil["correu"]?></p>
                </div>
            </div>

            <?php if($error != ""):?>
                <div class="perfil-mensaje"><?=$error?></div>
            <?php endif ?>

            <form method="POST" class="perfil-form">
                <div class="perfil-campo">
                    <label for="nom">Nombre</label>
                    <input type="text" id="nom" name="nom" value="<?=$perfil["nom"]?>" required>
                </div>

                <div class="perfil-campo">
                    <label for="avatar">URL del avatar</label>
                    <input type="text" id="avatar" name="avatar" value="<?=$perfil["avatar"]?>" placeholder="https://...">
                </div>

                <div class="perfil-campo">
                    <label for="correu">Correo</label>
                    <input type="email" id="correu" value="<?=$perfil["correu"]?>" disabled>
                    <small>El correo no se puede modificar.</small>
                </div>

                <button type="submit" class="perfil-boton">Guardar cambios</button>
            </form>

        </section>
    </main>

</body>
</html>