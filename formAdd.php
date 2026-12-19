<?php
session_start(); // Session PHP (cours slide 125)
?>

<form action="addPerson.php" method="post">
    <!-- Formulaire HTML + POST (cours slide 91) -->

    Nom:
    <input type="text" name="nom"><br><br>

    Prénom:
    <input type="text" name="prenom"><br><br>

    Points:
    <input type="number" name="points"><br><br>

    <input type="submit" value="Ajouter">
</form>