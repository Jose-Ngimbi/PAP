<?php
session_start();
require("conector.php");

// Verifica se a empresa está logada
if(!isset($_SESSION['id_empresa']) || $_SESSION['nivel'] !== 'empresa'){
    header("Location: login.php");
    exit();
}


if(isset($_POST['submit'])){

    $titulo = trim($_POST['titulo']);
    $descricao = trim($_POST['descricao']);
    $requisitos = trim($_POST['requisitos']);
    $dataabertura = $_POST['dataabertura'];
    $datafechamento = $_POST['datafechamento'];
    $localizacao = trim($_POST['localizacao']);
    $id_empresa = $_SESSION['id_empresa'];

    // =========================
    // VALIDAÇÃO DE 3 MESES
    // =========================
    $inicio = new DateTime($dataabertura);
    $fim = new DateTime($datafechamento);

    $intervalo = $inicio->diff($fim);
    $dias = $intervalo->days;

    // mínimo 90 dias = 3 meses
    if($dias < 90){
        echo "<script>
            alert('A vaga deve ter duração mínima de 3 meses!');
            window.history.back();
        </script>";
        exit();
    }

    // =========================
    // INSERÇÃO NO BANCO
    // =========================
    $stmt = $conexao->prepare("
        INSERT INTO ofertaestagio 
        (titulo, descricao, requisitos, dataabertura, datafechamento, localizacao, id_empresa)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");

    if (!$stmt) {
        die("Erro na query: " . $conexao->error);
    }

    $stmt->bind_param(
        "ssssssi",
        $titulo,
        $descricao,
        $requisitos,
        $dataabertura,
        $datafechamento,
        $localizacao,
        $id_empresa
    );

    if($stmt->execute()){
        echo "<script>
            alert('Vaga publicada com sucesso!');
            window.location='organizacao.php';
        </script>";
    } else {
        die("Erro ao publicar vaga: " . $stmt->error);
    }
}
?>