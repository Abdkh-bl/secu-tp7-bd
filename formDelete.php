<?php
session_start(); // Session PHP (cours slide 125)
?>

<form action="deletePerson.php" method="post">
    <!-- Formulaire HTML + POST (cours slide 91) -->

    ID :
    <input type="number" name="id">

    <input type="submit" value="Supprimer">
</form>