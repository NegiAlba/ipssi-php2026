<?php

$nom = "Axel";
$heure = 21;

if($heure>24){
    echo "L'heure est incorrecte";
    return;
}

if ($heure > 18 && $heure < 24){
    $salutation = "Bonsoir";
} elseif($heure > 0 && $heure < 4) {
    $salutation = "Bonsoir";
} else {
    $salutation = "Bonjour";
}



/*
* if($heure < 18){
* $salutation = "Bonjour";
* } else {
* $salutation = "Bonsoir";
* }
*
*/

echo $salutation . ", " . $nom . ", il est ". $heure ." heures";