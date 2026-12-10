<?php

require __DIR__."/config.php";

//? J'instancie une nouvelle connexion à ma database
//? Ici il y a quelques signaux, d'abord PDO est la classe que j'utilise pour connecter PHP à une DB
//? Pour créer une nouvelle connexion, je dois utiliser new PDO()
//? Enfin, à l'intérieur de new PDO(), je dois préciser le chemin vers cette base de données
//? Le premier élément du chemin vers ma BDD est son type, ici sqlite, mais il existe mysql, pgsql aussi
$pdo = new PDO("sqlite:".DB_PATH);

//? Ici je précise à mon serveur que je veux définir un attribut à ma base de données
//? Cet attribut c'est PDO::ATTR_ERRMODE, qui cible en fait l'attribut du mode d'erreurs
//? Et après la virgule, je précise le mode d'erreurs que je souhaite
//? Et je veux que mes erreurs soient des exceptions (elles auraient pu être silencieuse par ex)
//TODO Les exceptions ce sont des façon de générer des erreurs dans PHP d'une manière normée.
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$pdo->exec("CREATE TABLE IF NOT EXISTS colors (
    id INTEGER PRIMARY KEY,
    colorName TEXT NOT NULL,
    colorHex TEXT NOT NULL
    )"
);