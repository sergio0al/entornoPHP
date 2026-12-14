<?php

require_once("config.php");

?>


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
            <a href="perfil.php" class="btn-login">El meu perfil</a>
            <a href="logout.php" class="btn-login">Cerrar Session</a>
            <a href="publicar.php" class="btn-login">+</a>
            <a href="meus.php">Els meus anuncis</a>
            <?php if($_SESSION["usuari_rol"] == "admin"):?>
                <a href="admin_menu.php">Admin</a>
            <?php endif ?>
        </div>
        <?php endif ?>
    </div>
</header>