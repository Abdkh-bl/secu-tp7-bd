<?php
// updatePerson.php : mise a jour d'une personne (Exo 14)

// Recuperer les parametres de requete HTTP POST, slide 92
$id     = (int) ($_POST["valId"] ?? 0);   // cast, slide 62
$nom    = trim($_POST["valNom"] ?? "");
$prenom = trim($_POST["valPrenom"] ?? "");
$points = $_POST["valPoints"] ?? "";

// Verification simple des donnees recues : sinon retour au formulaire
if ($id <= 0 || $nom === "" || $prenom === "" || !is_numeric($points)) {
    header("Location: formUpdate.php");
    exit;
}

// Parametres de connexion MySQL (voir slide 81)
$host     = "localhost";
$user     = "root";
$password = "";
$dbname   = "db_persons";
$port     = "3306";
$dsn = "mysql:host=" . $host . ";dbname=" . $dbname . ";port=" . $port . ";charset=utf8mb4";

// Connexion PDO (voir slide 82)
$pdo = new PDO($dsn, $user, $password, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

// Requete UPDATE preparee (voir slide 99)
$sql  = "UPDATE person SET nom = :nom, prenom = :prenom, points = :points WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute(["nom" => $nom, "prenom" => $prenom, "points" => $points, "id" => $id]);

// Redirection vers la page principale
header("Location: index.php");
exit;