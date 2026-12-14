<?php

require_once("config.php");

try{
    $pdo = db();
}catch(PDOException $e){
    die("ERROR DE CONEXIÓN CON BBDDS: " . $e->getMessage());
}

if(!isset($_SESSION["usuari_id"])){
    header("Location: login.php");
    exit;
}


$sql = "SELECT * FROM anuncis WHERE usuari_id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute(["id" => $_SESSION["usuari_id"]]);
$productes = $stmt->fetchAll();

?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Document</title>
</head>
<body>
    <header class="site-header">
        <div class="inner">
            <a class="logo" href="index.php">FOOT<span>MARTS</span></a>

            <input class="search" placeholder="Buscar una marca">

            <?php if(!isset($_SESSION["usuari_nom"])):?>
            <div class="auth-buttons">
                <a href="login.php" class="btn-login">Entrar</a>
                <a href="register.php" class="btn-register">Registrarse</a>
            </div>
            <?php else: ?>
            <div class="auth-buttons" style="gap: 20px;">
                <p>Hola <span style="font-weight: bold; color:#ef4444;"><?= $_SESSION["usuari_nom"] ?></span>!</p>
                <a href="logout.php" class="btn-login">Cerrar Session</a>
                <a href="publicar.php" class="btn-login">+</a>
                <a href="meus.php">Els meus anuncis</a>
            </div>
            <?php endif ?>
        </div>
    </header>
    <main class="wrap">

        <?php if (isset($_GET["seguro"]) && isset($_GET["id"])): ?>
        <div class="seguro">
            <p>¿Estás seguro de que quieres eliminar este anuncio?</p>
            <a href="delete.php?eliminar=1&id=<?= (int)$_GET["id"] ?>">Sí, eliminar</a>
            <a href="meus.php">Cancelar</a>
        </div>
        <?php endif ?>


        <div class="meus-header">
            <h1>Mis anuncios</h1>
        </div>

        <?php if(count($productes) === 0): ?>
            <div class="empty-anuncis">
                <h2>Todavía no tienes anuncios</h2>
                <p>Publica tu primer producto en Footmarts.</p>
                <a href="publicar.php" class="btn-register">Publicar anuncio</a>
            </div>
        <?php endif ?>

        <div class="grid">
        <?php foreach($productes as $anunci):?>
        <?php 

        $user_id = $anunci["usuari_id"];
        $sql_usuari = "SELECT * FROM usuaris WHERE id = :user_id";
        $stmt = $pdo->prepare($sql_usuari);
        $stmt->execute(["user_id" => $user_id]);
        $user = $stmt->fetch();
            
        $categoria_id = $anunci["categoria_id"];
        $sql_categoria = "SELECT * FROM categories WHERE id = :categoria";
        $stmt = $pdo->prepare($sql_categoria);
        $stmt->execute(["categoria" => $categoria_id]);
        $categoria = $stmt->fetch();
        
        ?>
        <div class="card">
            <a href="product.php?id=<?=$anunci["id"]?>">
            <div class="thumb"><img src="<?= $anunci["imatge"] ?? 'images/default.png' ?>" alt="<?= $anunci["titol"] ?>"></div>
            <div class="rate">☆ <?=$anunci["puntuacio"]?></div>
            <p><?=$anunci["titol"]?></p>
            <p><?= $user["nom"]?></p>
            <p><?= $categoria["nom"]?></p>
            <span class="price"><?=$anunci["preu"]?></span>
            </a>
            <a class="editarBtn" href="publicar.php?editar=1&id=<?= $anunci["id"] ?>">Editar</a>
            <a class="deleteBtn" href="meus.php?seguro=&id=<?=$anunci["id"]?>">Eliminar</a>
        </div>
        <?php endforeach ?>
        </div>
    </main>

    <nav class="nav mobile-nav">
        <a href="index.php">⌂</a>
        <a href="search.html">⌕</a>
        <a href="#">♡</a>
        <a href="meus.php" class="on">☺</a>
    </nav>
</body>
</html>