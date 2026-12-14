<?php

require_once("config.php");

try {
    $pdo = db();
} catch (PDOException $e) {
    die("ERROR DE CONEXIÓN CON BBDDS: " . $e->getMessage());
}


if (!isset($_SESSION["usuari_rol"]) || $_SESSION["usuari_rol"] != "admin") {
    header("Location: index.php");
    exit;
}



if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["borrar_id"])) {
    $sql = "DELETE FROM usuaris WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(["id" => $_POST["borrar_id"]]);
    header("Location: usuarios.php");
    exit;
}



$usuarios = $pdo->query("SELECT id, nom, rol FROM usuaris ORDER BY id")->fetchAll();

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <title>Usuarios</title>
</head>
<body>
    <?php include("header-footer/Header.php"); ?>

    <main class="admin-page">
        <div class="admin-page__top">
            <a href="admin_menu.php" class="admin-back">← Volver</a>
            <h1>Usuarios</h1>
        </div>

        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Rol</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($usuarios as $u): ?>
                <tr>
                    <td><?= $u["id"] ?></td>
                    <td><?= htmlspecialchars($u["nom"]) ?></td>
                    <td>
                        <span class="rol rol--<?= $u["rol"] ?>"><?= $u["rol"] ?></span>
                    </td>
                    <td>
                        <form method="POST">
                            <input type="hidden" name="borrar_id" value="<?= $u["id"] ?>">
                            <button type="submit" class="btn-borrar">Borrar</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </main>
</body>
</html>