<?php require_once("config.php"); ?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <title>Document</title>
</head>
<body>
    <?php include("header-footer/Header.php"); ?>

    <main>
        <div class="admin-menu">
        <h1 class="admin-menu__title">Panel de administración</h1>

        <div class="admin-menu__grid">
            <a href="index.php" class="admin-card">
                <span class="admin-card__icon">📢</span>
                <span class="admin-card__text">Anuncios</span>
            </a>

            <a href="usuarios.php" class="admin-card">
                <span class="admin-card__icon">👤</span>
                <span class="admin-card__text">Usuarios</span>
            </a>
        </div>
    </div>
    </main>


</body>
</html>