<?php
session_start(); // Session PHP (cours slide 125)

// Récupération avec POST (cours slide 92)
$nom = $_POST["nom"];
$prenom = $_POST["prenom"];
$points = $_POST["points"];

// Tableau associatif (cours slide 64)
$_SESSION["persons"][] = [
    "nom"=>$nom,
    "prenom"=>$prenom,
    "points"=>$points
];

// Redirection HTTP (TP)
header("Location: index.php");
exit();
?>