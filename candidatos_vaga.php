<?php
session_start();
require("conector.php");
// Verifica se a empresa fez login
if(!isset($_SESSION['id_empresa'])) {
    header("Location: login.php");
    exit();
}


// Pega o id da empresa logada
$id_empresa = $_SESSION['id_empresa'];


// Busca candidatos para todas as vagas da empresa
$sql = "SELECT est.id_estagio, est.idestagiario, est.data_inicio, est.data_fim, s.nome, s.email, o.titulo
        FROM estagio est
        JOIN estagiario s ON s.idestagiario = est.idestagiario
        JOIN ofertaestagio o ON o.id_ofertaestagio = est.id_empresa
        WHERE est.id_empresa = ?
        ORDER BY est.data_inicio ASC";

$stmt = $conexao->prepare($sql);
$stmt->bind_param("i", $id_empresa);
$stmt->execute();
$resultado = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Candidatos às Vagas</title>

<link rel="shortcut icon" href="imagem/favicon.ico" type="image/x-icon">

<!-- Ícones -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

*{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
}

body{
    background: #f1f5f9;
    min-height: 100vh;
    color: #0f172a;
}

/* BOTÃO VOLTAR */
.btn-voltar{
    position: fixed;
    top: 25px;
    left: 25px;
    text-decoration: none;
    background: #0f172a;
    color: white;
    padding: 12px 18px;
    border-radius: 12px;
    font-size: 14px;
    font-weight: 500;
    transition: 0.3s;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    z-index: 100;
}

.btn-voltar:hover{
    background: #2563eb;
    transform: translateY(-3px);
}

/* CONTAINER */
.caixa-conteiner{
    width: 100%;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 50px;
}

/* CARD */
.caixinha-card{
    width: 100%;
    max-width: 1200px;
    background: white;
    border-radius: 25px;
    padding: 40px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.08);
}

/* HEADER */
.header{
    text-align: center;
    margin-bottom: 30px;
}

.header h1{
    font-size: 32px;
    color: #0f172a;
    margin-bottom: 8px;
}

.header p{
    color: #64748b;
}

/* TABELA */
table{
    width: 100%;
    border-collapse: collapse;
    border-radius: 18px;
    overflow: hidden;
}

/* CABEÇALHO */
table th{
    background: linear-gradient(135deg,#2563eb,#0ea5e9);
    color: white;
    padding: 18px 15px;
    text-align: left;
    font-size: 14px;
}

/* LINHAS */
table td{
    padding: 18px 15px;
    border-bottom: 1px solid #e2e8f0;
    font-size: 14px;
    color: #334155;
}

/* ZEBRA */
table tr:nth-child(even){
    background: #f8fafc;
}

/* HOVER */
table tr:hover{
    background: #eff6ff;
    transition: 0.3s;
}

/* BADGE */
.badge{
    display: inline-block;
    padding: 6px 12px;
    border-radius: 30px;
    font-size: 12px;
    font-weight: 600;
    background: #dcfce7;
    color: #166534;
}

/* EMPTY STATE */
.empty{
    text-align: center;
    padding: 60px 20px;
}

.empty i{
    font-size: 60px;
    color: #94a3b8;
    margin-bottom: 20px;
}

.empty h2{
    color: #0f172a;
    margin-bottom: 10px;
}

.empty p{
    color: #64748b;
}

</style>

</head>

<body>

<a href="organizacao.php" class="btn-voltar">
    <i class="fa-solid fa-arrow-left"></i> Voltar
</a>

<div class="caixa-conteiner">

    <div class="caixinha-card">

        <!-- HEADER -->
        <div class="header">

            <h1>Candidatos às Minhas Vagas</h1>

            <p>Gerencie os estagiários que se candidataram às suas oportunidades</p>

        </div>

        <?php if($resultado->num_rows > 0): ?>

        <table>

            <tr>
                <th>Estagiário</th>
                <th>Email</th>
                <th>Vaga</th>
                <th>Início</th>
                <th>Término</th>
                <th>Status</th>
            </tr>

            <?php while($candidato = $resultado->fetch_assoc()): ?>

            <tr>

                <td>
                    <i class="fa-solid fa-user"></i>
                    <?php echo $candidato['nome']; ?>
                </td>

                <td>
                    <?php echo $candidato['email']; ?>
                </td>

                <td>
                    <?php echo $candidato['titulo']; ?>
                </td>

                <td>
                    <?php echo $candidato['data_inicio']; ?>
                </td>

                <td>
                    <?php echo $candidato['data_fim']; ?>
                </td>

                <td>
                    <span class="badge">
                        Pendente
                    </span>
                </td>

            </tr>

            <?php endwhile; ?>

        </table>

        <?php else: ?>

        <div class="empty">

            <i class="fa-solid fa-users-slash"></i>

            <h2>Nenhum candidato ainda</h2>

            <p>As vagas ainda não receberam candidaturas.</p>

        </div>

        <?php endif; ?>

    </div>

</div>

</body>
</html>