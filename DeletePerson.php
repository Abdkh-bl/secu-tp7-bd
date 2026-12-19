<?php
session_start(); // Session PHP (cours slide 125)

// Récupération avec POST (cours slide 92)
$id = $_POST["id"];

$id--;

// Condition if (cours slide 67)
if(isset($_SESSION["persons"][$id]))
{
    unset($_SESSION["persons"][$id]);
    $_SESSION["persons"] = array_values($_SESSION["persons"]);
}

header("Location: index.php");
exit();
?>