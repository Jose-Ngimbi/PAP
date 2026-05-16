<?php
require("conector.php");

$result = $conexao->query("SELECT * FROM supervisor");

while($sup = $result->fetch_assoc()){
    echo $sup['id_supervisor'] . " - " . $sup['nome'] . "<br>";
}
?>