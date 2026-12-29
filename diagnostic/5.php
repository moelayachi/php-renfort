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

echo "Database connected successfully!";