<?php

session_start();

unset($_SESSION["usuari_id"]);
unset($_SESSION["usuari_nom"]);
unset($_SESSION["usuari_rol"]);

header("Location: index.php");
exit;

?>