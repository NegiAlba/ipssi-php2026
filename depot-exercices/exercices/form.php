<?php
//! CONFIG
require_once __DIR__.'/../config.php';
require_once PROJECT_ROOT.'/connect.php';

//! TRAITEMENTS

if($_SERVER["REQUEST_METHOD"] === "POST"){
    $colorHex = htmlspecialchars(strip_tags($_POST["colorHex"]));
    $colorName = htmlspecialchars(strip_tags($_POST["colorText"]));

    $insert = $pdo->prepare("INSERT INTO colors (colorHex, colorName) values (:colorHex,:colorName)");
    $insert->execute(
        [
            ':colorHex'=>$colorHex,
            ':colorName'=>$colorName
            ]
        );

    header('Location:', 'form.php');
    exit;
    
}

$select = $pdo->query("SELECT * FROM colors");
$colors = $select->fetchAll(PDO::FETCH_ASSOC);


//! LA SUITE (affichage)

include_once PROJECT_ROOT."/fragments/navbar.php";
?>

<form action="" method="post">

    <label for="colorHex">Colorpicker</label>
    <input type="color" name="colorHex" id="colorHex">
    <label for="colorText">Nom de ma couleur</label>
    <input type="text" name="colorText" id="colorText">

    <input type="submit" value="Envoyer">
</form>



<?php

foreach($colors as $color){
    echo "<div style='border:1px solid black; padding: 10px; margin:4px;'>";
    if(isset($color["colorHex"]) && $color["colorHex"] !== ""){
        echo "<div style='background-color:".$color["colorHex"]."; height:50px; width:50px; margin-right:40px;'></div>";
    }

    if(isset($color["colorName"]) && $color["colorName"] !== ""){
        echo "<p>".$color['colorName']."</p>";
    }
    echo "</div>";
}

include_once PROJECT_ROOT."/fragments/footer.php";