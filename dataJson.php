<?php
session_start(); // Session PHP (cours slide 125)

$persons = $_SESSION["persons"];

$lignes = count($persons);

$points = 0;

// Boucle foreach (cours slide 69)
foreach($persons as $p)
{
    $points += $p["points"];
}

$data = [
    "persons"=>$persons,
    "lignes"=>$lignes,
    "points"=>$points
];

// Encodage JSON (cours slide 131)
echo json_encode($data, JSON_PRETTY_PRINT);
?>