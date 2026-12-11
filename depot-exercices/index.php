<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');

require_once __DIR__.'/config.php';
require_once PROJECT_ROOT."/connect.php";

$jour = $_GET["jour"] ?? "";

//? La partie qui contient mes données
include_once PROJECT_ROOT."/donnees.php";

$exercicesFiltres = [];

// if($jour == '' || $jour == 1 || $jour == 2){
if($jour == '' || ($jour >= 1 && $jour <= 4)){
    foreach($exercices as $exercice){
        if($jour == '' || $jour == $exercice["jour"]){
            $exercicesFiltres[] = $exercice;
        }
    }
}else{
    $messageFiltre = "Ce jour n'existe pas dans les filtres";
}



//? J'ai un menu au restaurant (c'est un tableau / array / liste)
//! Mon tableau c'est exercices
//? Je veux chercher uniquement des boissons (idée du filtre)
//! Moi je veux uniquement ceux du premier jour
//? Je prends tous les éléments du menu et je les regarde un par un (boucle)
//! Je fais une boucle sur les exercices pour les traiter un par un
//? Je vérifie un par un s'il s'agit d'une boisson ou pas (condition)
//! J'ai une condition qui vérifie si l'exercice date du premier jour
//? Je note les boissons sur une liste à côté (filtrage)
//! J'ajoute un nouvel array chaque élément qui répond à ma condition
//? J'ai une liste avec des éléments parmi lesquels je peux choisir (array/tableau final)
//! J'utilise ce nouvel array


//? La partie qui contient ma barre de navigation
// include __DIR__."/fragments/navbar.php"; //? Inclus le fichier sur celui-ci
include_once PROJECT_ROOT."/fragments/navbar.php"; //? IDEM, mais une seule fois
// require __DIR__."/fragments/navbar.php";//? Inclus le fichier OBLIGATOIREMENT sur celui-ci
// require_once __DIR__."/fragments/navbar.php";//? IDEM, mais une seule fois


if(count($exercicesFiltres) === 0){
    $messageFiltre = "Il n'y a aucun exercice pour ces filtres";
} else {
?>
<ul>
    <?php foreach($exercicesFiltres as $exercice){ ?>
    <li>
        <a href="<?php echo BASE_URL; ?>/exercices/<?php echo $exercice["fichier"]; ?>">
            <?php echo $exercice["nom"]; ?>
        </a>
    </li>
    <?php } ?>
</ul>
<?php
}

if(isset($messageFiltre) && $messageFiltre !== ""){
    echo $messageFiltre;
}

//? La partie qui contient mon footer

require_once PROJECT_ROOT."/fragments/footer.php";//? IDEM, mais une seule fois