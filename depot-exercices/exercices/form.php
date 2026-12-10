<?php

require_once __DIR__.'/../config.php';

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


$colorHex = $_POST["colorHex"] ?? "white";
$colorText = $_POST["colorText"] ?? "NoName";

if($colorHex !== ""){
    echo "<div style='background-color:$colorHex; height:50px; width:50px; margin-right:40px;'></div>";
}

if($colorText !== ""){
    echo "<p>Ma couleur s'appelle $colorText</p>";
}

include_once PROJECT_ROOT."/fragments/footer.php";