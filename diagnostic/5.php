<?php

function pdoDb (){
    static $pdo = null;
    if ($pdo === null){
        require __DIR__ . "/db.php";
        $dsn = "mysql:host=$host;dbname=$dbName";
        try {
            $pdo = new PDO($dsn, $user, $password);
            $pdo -> setAttribute(
                pdo::ATTR_ERRMODE,
                pdo::ERRMODE_EXCEPTION
            );

        } catch (PDOException $e) {
         exit ("Faild to connect with database" . $e -> getMessage());
        }
     }

        return $pdo;
}

$connection = pdoDb();


$stmt = $connection->prepare("SELECT * FROM velos");
$stmt->execute();

$bikes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des vélos</title>
</head>
<body>

    <h1>Liste des vélos</h1>

    <a href="6.php">Ajouter un vélo</a>

    <br><br>

    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Modele</th>
                <th>reference</th>
                <th>prix_jour</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($bikes as $bike) { ?>
                <tr>
                    <td><?= $bike['id'] ?></td>
                    <td><?= htmlspecialchars($bike['modele']) ?></td>
                    <td><?= htmlspecialchars($bike['reference']) ?></td>
                    <td><?= htmlspecialchars($bike['prix_jour']) ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

</body>
</html>