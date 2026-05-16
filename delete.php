<?php
require("conector.php");

if(isset($_GET['id']))
    {
         $id = (int) $_GET['id']; // segurança

    $sql = "SELECT * FROM estagiario WHERE idestagiario = $id";
    $result = $conexao->query($sql);

    if ($result && $result->num_rows > 0) {

       $sqlDele = "DELETE FROM estagiario WHERE idestagiario=$id";
       $resultDele = $conexao->query($sqlDele);

    }

    }
    header('Location: estagiario.php');


?>