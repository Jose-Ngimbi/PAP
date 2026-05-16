<?php
require("conector.php");

        if (isset($_POST['update'])) {

    $id = (int) $_POST['id'];

    $sqlUpdate = "
        UPDATE estagiario SET 
            nome='{$_POST['nome']}',
            senha='{$_POST['senha']}',
            email='{$_POST['email']}',
            telefone='{$_POST['telefone']}',
            curso='{$_POST['curso']}',
            periodo='{$_POST['periodo']}',
            datanasc='{$_POST['datanasc']}'
        WHERE idestagiario=$id
    ";

    $conexao->query($sqlUpdate);

    if ($conexao->affected_rows > 0) {
        header('Location: estagiario.php');
        exit;
    } else {
        echo "Nenhuma alteração feita (dados iguais aos anteriores).";
        exit;
    }
}
?>