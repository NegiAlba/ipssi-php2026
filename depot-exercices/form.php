<?php

include_once __DIR__."/fragments/navbar.php";
?>

<form action="" method="post">

    <label for="color">Couleur</label>
    <input type="text" name="color" id="color">

    <input type="submit" value="Envoyer">
</form>



<?php


$color = $_POST["color"] ?? "white";

if($color !== ""){
    echo "<div style='background-color:$color; height:50px; width:50px'></div>";
}

include_once __DIR__."/fragments/footer.php";