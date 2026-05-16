<?php
session_start();
require("conector.php");

// Verifica se é estagiário
if(!isset($_SESSION['id']) || $_SESSION['nivel'] !== 'estagiario'){
    header("Location: login.php");
    exit();
}

if(isset($_POST['id_ofertaestagio'])){
    $id_oferta = $_POST['id_ofertaestagio'];
    $idestagiario = $_SESSION['id'];

    // Busca informações da vaga
    $stmt = $conexao->prepare("SELECT * FROM ofertaestagio WHERE id_ofertaestagio = ?");
    if(!$stmt) die("Erro na query: ".$conexao->error);
    $stmt->bind_param("i", $id_oferta);
    $stmt->execute();
    $res = $stmt->get_result();
    $vaga = $res->fetch_assoc();

    if($vaga){
        $id_empresa = $vaga['id_empresa'];
        $data_inicio = $vaga['dataabertura'];
        $data_fim = $vaga['datafechamento'];
        $carga_horaria = "20 Horas"; // padrão
        $id_supervisor = 2; 

        // Verificação de candidatura a vaga
        $check = $conexao->prepare("SELECT * FROM estagio WHERE idestagiario = ? AND id_ofertaestagio = ?");
        if(!$check) die("Erro na query check: ".$conexao->error);
        $check->bind_param("ii", $idestagiario, $id_oferta);
        $check->execute();
        $check_res = $check->get_result();

        if($check_res->num_rows > 0){
            echo "<script>alert('Você já se candidatou a esta vaga!');window.location='vagas_disponivel.php';</script>";
            exit();
        }

        // Inserção de Candidatura
        $stmt2 = $conexao->prepare("INSERT INTO estagio (data_inicio, data_fim, carga_horaria_semanal, idestagiario, id_empresa,id_ofertaestagio, id_supervisor) VALUES (?, ?, ?, ?, ?, ?, ?)");
        if(!$stmt2) die("Erro na query insert: ".$conexao->error);
        $stmt2->bind_param("ssiiiii", $data_inicio, $data_fim, $carga_horaria, $idestagiario, $id_empresa, $id_oferta, $id_supervisor);

        if($stmt2->execute()){
            echo "<script>alert('Candidatura enviada com sucesso!');window.location='sistema.php';</script>";
        } else {
            die("Erro ao candidatar-se: " . $stmt2->error);
        }

    } else {
        die("Vaga não encontrada.");
    }
} else {
    header("Location: vagas_disponivel.php");
    exit();
}
?>