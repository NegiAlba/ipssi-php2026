<?php


// Boucles FOR et boucles WHILE 

$places = 4;

while ($places > 0){
    echo "(WHILE) Il reste " . $places . " places disponibles <br>";
    $places = $places - 1; // $places--;
}


for ($places = 4; $places > 0; $places--){
    echo "(FOR) Il reste ". $places ." places disponibles <br>";
}


// Tableaux (Arrays)

//Array indexé
$hardSkills = ["PHP", "JavaScript", "Python", "SQL", "HTML & CSS"];


for($index = 0; $index <=4; $index++)
    {
        echo $hardSkills[$index];
        echo "<br>";
    }

//Array associatifs
$coursDuMardi = ["sujet"=>"PHP", "nbEleves"=>32, "presentiel"=>true];


foreach ($coursDuMardi as $cle => $valeur) {

    echo "La clé est $cle <br>";
    echo "La valeur $valeur <br>";
}

//Fonction

echo "<br>";
echo "<br>";

function bouclerSurtableau(array $array){
    foreach ($array as $cle => $valeur){
        echo "La clé est $cle <br>";
        echo "La valeur $valeur <br>";
    }
}

bouclerSurtableau($hardSkills);
bouclerSurtableau($coursDuMardi);