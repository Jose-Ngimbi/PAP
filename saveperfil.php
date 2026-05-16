<?php
require("conector.php");


if (isset($_POST['update'])) {

    $id = (int) $_POST['id'];

    // Buscar a senha atual do banco
    $stmt = $conexao->prepare("SELECT senha FROM estagiario WHERE idestagiario = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->bind_result($senhaAtual);
    $stmt->fetch();
    $stmt->close();

    // Verificar se o usuário digitou uma nova senha
    if (!empty($_POST['senha'])) {
        // Criptografar a nova senha
        $novaSenha = password_hash($_POST['senha'], PASSWORD_DEFAULT);
    } else {
        // Manter a senha antiga
        $novaSenha = $senhaAtual;
    }

    // Atualizar os dados
    $stmt = $conexao->prepare("
        UPDATE estagiario SET 
            nome = ?, 
            senha = ?, 
            email = ?, 
            telefone = ?, 
            curso = ?, 
            periodo = ?, 
            datanasc = ?
        WHERE idestagiario = ?
    ");
    $stmt->bind_param(
        "sssssssi",
        $_POST['nome'],
        $novaSenha,
        $_POST['email'],
        $_POST['telefone'],
        $_POST['curso'],
        $_POST['periodo'],
        $_POST['datanasc'],
        $id
    );

    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        header('Location: perfil.php');
        exit;
    } else {
        echo "Nenhuma alteração feita (dados iguais aos anteriores).";
        exit;
    }

    $stmt->close();
}
?>