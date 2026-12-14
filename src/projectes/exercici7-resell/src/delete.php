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


if(!isset($_GET["id"])){
    header("Location: index.php");
    exit;
}



$sql = "SELECT * FROM anuncis WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute(["id" => $_GET["id"]]);
$producte = $stmt->fetch();


if(!$producte){
    header("Location: index.php");
    exit;
}

if($producte["usuari_id"] != $_SESSION["usuari_id"] && ($_SESSION["usuari_rol"] ?? "") !== "admin"){
    header("Location: index.php");
    exit;
}




$sql = "DELETE FROM anuncis WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute(["id" => $_GET["id"]]);


header("Location: index.php");
exit;

?>