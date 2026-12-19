<?php
session_start(); // Session PHP (cours slide 125)

if(!isset($_SESSION["persons"]))
{
    $_SESSION["persons"] = [
        ["nom"=>"nom1","prenom"=>"prenom1","points"=>5],
        ["nom"=>"nom2","prenom"=>"prenom2","points"=>10],
        ["nom"=>"nom3","prenom"=>"prenom3","points"=>15]
    ];
}

$persons = $_SESSION["persons"];

$totalPoints = 0;

// Boucle foreach (cours slide 69)
foreach($persons as $p)
{
    $totalPoints += $p["points"];
}

$lignes = count($persons);
?>