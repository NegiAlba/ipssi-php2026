<?php

//? Exercice 2
// Théorème de Pythagore BC^2 = BA^2 + AC^2
echo "<h2>Exercice 2</h2>";
echo "<br>";

$ba = 8;
$ac = 12;

//?? $bc = ??

$bcCarre = $ba**2 + $ac**2; // ($ba * $ba) + ($ac * $ac)

$bc = sqrt($bcCarre);

echo "La longueur de BC est $bc quand BA est $ba et AC est $ac";
echo "<br>";

//? Exercice 3
// Trouver la valeur de x et de y en fonction de Alpha
echo "<h2>Exercice 3</h2>";
echo "<br>";

$alpha = 20;

$x = cos($alpha);
$y = sin($alpha);

echo "le point P est situé à $x sur x et est situé à $y sur y";

//? Exercice 4
echo "<h2>Exercice 4</h2><br>";

for($nombre=0;$nombre<=25;$nombre=$nombre+1){
    echo $nombre." - ";
}

echo "<br> exemple While <br>";

$nombre = 0;

while($nombre<=25){
    echo "$nombre - ";
    $nombre++;//$nombre=$nombre+1;
}

//? Exercice 5
echo "<h2>Exercice 5</h2><br>";

for($nombre=25;$nombre>0;$nombre--)
    {
        if($nombre==1){
            echo $nombre;
        }else{
            echo $nombre." - ";
        }
    }

//? Exercice 6
echo "<h2>Exercice 6</h2><br>";

$chaine = "";

for($nombre = 1;$nombre<=25;$nombre++){
    $chaine = $chaine ." ". $nombre;
    echo $chaine;
    echo "<br>";
}


//? Exercice 7
echo "<h2>Exercice 7</h2><br>";

$somme = 0;

for($nbDeTours = 1;$nbDeTours <= 30;$nbDeTours++)
{
    $somme = $somme + $nbDeTours;
}

echo "La somme des 30 premiers entiers est ".$somme."<br>";

//? Exercice 8
echo "<h2>Exercice 8</h2><br>";

$nbMystere = 12875;

// if ($nbMystere % 2 == 0) {
//     echo "Mon nombre est pair";
// }else{
//     echo "Mon nombre est impair";
// }

//? Une fonction a besoin de 3 choses : Un nom, des arguments (facultatif), Un bloc d'instruction
//? Une fonction devrait retourner quelque chose

// function estPair(int $nbAVerifier)
// {
//     if ($nbAVerifier % 2 == 0) {
//         echo "Mon nombre est pair";
//     }else{
//         echo "Mon nombre est impair";
//     }
// }

function estPair(int $nbAVerifier)
{
    if ($nbAVerifier % 2 == 0) {
        return true;
    }else{
        return false;
    }

    //! return $nbAVerifier % 2 == 0
}

estPair(1987628969836);


//? Exercice 9 : Exercice 7, mais uniquement pour les nombres pairs
echo "<h2>Exercice 9</h2><br>";

$sommePairs = 0;

for($nbDeTours = 1;$nbDeTours <= 30;$nbDeTours++)
{
    if(estPair($nbDeTours)){
        $sommePairs = $sommePairs + $nbDeTours;
    }
}

echo "La somme des 30 premiers entiers pairs est ".$sommePairs."<br>";

//? Exercice 10 : factorielle d'un nombre
echo "<h2>Exercice 10</h2><br>";

$nbFacto = 5;
$debut = 1;
$factorielle=1;

for($debut; $debut <= $nbFacto;$debut++){
    $factorielle = $factorielle * $debut;
}

echo $factorielle;


//? Exercice 11 : Echange de valeurs entre deux variables $a et $b
//? Exercice 12 : Conversion heures:minutes:secondes d'un nombre de secondes
//? Exercice 13 : Afficher les valeurs d'un tableau de chaîne de caractères (6 éléments)
//? Exercice 14 : Trouver la plus petite valeur dans un tableau d'entier (10 éléments) (IL Y A UN RACCOURCI)
//? Exercice 15 : Tri d'un tableau d'entiers dans l'ordre croissant
//? Exercice 16 : Pas faisable en l'état mais pourquoi pas.