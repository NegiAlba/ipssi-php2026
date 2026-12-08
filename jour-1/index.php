<?php


// Créer des variables 

/* Pour créer des variables en PHP
* Il suffit de précéder le nom de la variable par le signe dollar ($)
*/

$nbElevesBordeaux = 16;
$nbElevesLyon = "16";
// $totalEleves = $nbElevesBordeaux + $nbElevesLyon;

// echo $totalEleves;
echo "<br>";

$nom = "Gromat";
$prenom = "Axel";
$nomComplet = $nom . " " . $prenom;

// var_dump($totalEleves);

echo "$nom $prenom";
echo "<br>";
echo $nom . " " . $prenom;


$egalite = $nbElevesBordeaux == $nbElevesLyon;
$egaliteStricte = $nbElevesBordeaux === $nbElevesLyon;
$inegalite = $nbElevesBordeaux != $nbElevesLyon;
$inegaliteStricte = $nbElevesBordeaux !== $nbElevesLyon;
$inferieur = $nbElevesBordeaux < $nbElevesLyon;

echo "<br>";
var_dump($egalite);
echo "<br>";
var_dump($egaliteStricte);