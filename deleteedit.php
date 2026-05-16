<?php
require("conector.php");

if (isset($_GET['id'])) {

    $id = (int) $_GET['id']; // força inteiro

    if ($id > 0) {

        // Verifica se existe
        $sql = "SELECT id_empresa FROM empresa WHERE id_empresa = $id";
        $result = $conexao->query($sql);

        if ($result && $result->num_rows > 0) {

            // Apaga
            $sqlDelete = "DELETE FROM empresa WHERE id_empresa = $id";
            $conexao->query($sqlDelete);
        }
    }
}

// Redireciona sempre
header("Location: empresa.php");
exit;
?>