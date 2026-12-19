<?php
// Paramètres de connexion par défaut de XAMPP
$host = 'localhost';
$dbname = 'db_person';
$username = 'root';
$password = ''; // Par défaut, vide sur XAMPP

try {
    // Connexion à la base de données avec PDO
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Récupération de toutes les données de la table PERSON
    $stmt = $pdo->query("SELECT * FROM PERSON");
    $persons = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Erreur de connexion ou de requête SQL : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Personnes (Table PERSON)</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background-color: #f4f4f9;
        }
        h2 {
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #fff;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 12px 15px;
            border: 1px solid #ddd;
            text-align: left;
        }
        th {
            background-color: #007BFF;
            color: white;
            text-transform: uppercase;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
        .empty {
            color: #666;
            font-style: italic;
        }
    </style>
</head>
<body>

    <h2>Contenu de la table PERSON</h2>

    <?php if (count($persons) > 0): ?>
        <table>
            <thead>
                <tr>
                    <!-- Génération automatique des en-têtes selon les colonnes de la table -->
                    <?php foreach (array_keys($persons[0]) as $columnName): ?>
                        <th><?= htmlspecialchars($columnName) ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <!-- Affichage des lignes de données -->
                <?php foreach ($persons as $row): ?>
                    <tr>
                        <?php foreach ($row as $value): ?>
                            <td><?= htmlspecialchars($value ?? 'NULL') ?></td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="empty">La table PERSON est actuellement vide.</p>
    <?php endif; ?>

</body>
</html>
