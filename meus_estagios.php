<?php
session_start();
require("conector.php");

// Verificação de  estagiário
if(!isset($_SESSION['id']) || $_SESSION['nivel'] !== 'estagiario'){
    header("Location: login.php");
    exit();
}

$id_estagiario = $_SESSION['id'];

// Busca candidaturas
$sql = "SELECT e.id_estagio, o.titulo, o.descricao, o.requisitos, e.data_inicio, e.data_fim, emp.nome
        FROM estagio e
        JOIN ofertaestagio o ON o.id_ofertaestagio = e.id_empresa
        JOIN empresa emp ON emp.id_empresa = e.id_empresa
        WHERE e.idestagiario = ?
        ORDER BY e.data_inicio ASC";


$stmt = $conexao->prepare($sql);
if (!$stmt) {
    die("Erro na query: " . $conexao->error);
}
$stmt->bind_param("i", $id_estagiario);

$stmt->execute();
$resultado = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Minhas Candidaturas</title>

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
    padding: 50px;
    display: flex;
    justify-content: center;
    align-items: center;
}

/* CARD */
.caixinha-card{
    width: 100%;
    max-width: 1250px;
    background: white;
    border-radius: 25px;
    padding: 40px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.08);
    overflow-x: auto;
}

/* TOPO */
.topo{
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 35px;
    flex-wrap: wrap;
    gap: 20px;
}

.topo h1{
    font-size: 34px;
    color: #0f172a;
    font-weight: bold;
}

.topo p{
    color: #64748b;
    margin-top: 5px;
}

/* STATUS */
.status-box{
    background: #eff6ff;
    padding: 15px 22px;
    border-radius: 15px;
    color: #2563eb;
    font-weight: 600;
    border: 1px solid #bfdbfe;
}

/* TABELA */
table{
    width: 100%;
    border-collapse: collapse;
    overflow: hidden;
    border-radius: 18px;
}

/* CABEÇALHO */
table th{
    background: linear-gradient(135deg,#2563eb,#0ea5e9);
    color: white;
    padding: 18px 15px;
    text-align: left;
    font-size: 14px;
    font-weight: 600;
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
.badge-status{
    background: #dcfce7;
    color: #166534;
    padding: 7px 14px;
    border-radius: 30px;
    font-size: 12px;
    font-weight: bold;
    display: inline-block;
}

/* MENSAGEM */
.sem-candidatura{
    text-align: center;
    padding: 60px 20px;
}

.sem-candidatura i{
    font-size: 60px;
    color: #94a3b8;
    margin-bottom: 20px;
}

.sem-candidatura h2{
    color: #0f172a;
    margin-bottom: 10px;
}

.sem-candidatura p{
    color: #64748b;
}

/* RESPONSIVO */
@media(max-width: 900px){

    .caixa-conteiner{
        padding: 20px;
    }

    .caixinha-card{
        padding: 25px;
    }

    .topo h1{
        font-size: 26px;
    }

    table{
        min-width: 900px;
    }
}

</style>

</head>

<body>

<a href="sistema.php" class="btn-voltar">
    <i class="fa-solid fa-arrow-left"></i>
    Voltar
</a>

<div class="caixa-conteiner">

    <div class="caixinha-card">

        <!-- TOPO -->
        <div class="topo">

            <div>
                <h1>Minhas Candidaturas</h1>
                <p>Acompanhe todas as vagas para as quais você se candidatou.</p>
            </div>

            <div class="status-box">
                <i class="fa-solid fa-briefcase"></i>
                Área do Estagiário
            </div>

        </div>

        <?php if($resultado->num_rows > 0): ?>

        <table>

            <tr>
                <th>ID</th>
                <th>Empresa</th>
                <th>Título</th>
                <th>Descrição</th>
                <th>Requisitos</th>
                <th>Início</th>
                <th>Término</th>
                <th>Status</th>
            </tr>

            <?php while($vaga = $resultado->fetch_assoc()): ?>

            <tr>

                <td>
                    #<?php echo $vaga['id_estagio']; ?>
                </td>

                <td>
                    <?php echo $vaga['nome']; ?>
                </td>

                <td>
                    <?php echo $vaga['titulo']; ?>
                </td>

                <td>
                    <?php echo $vaga['descricao']; ?>
                </td>

                <td>
                    <?php echo $vaga['requisitos']; ?>
                </td>

                <td>
                    <?php echo $vaga['data_inicio']; ?>
                </td>

                <td>
                    <?php echo $vaga['data_fim']; ?>
                </td>

                <td>
                    <span class="badge-status">
                        Candidatado
                    </span>
                </td>

            </tr>

            <?php endwhile; ?>

        </table>

        <?php else: ?>

        <div class="sem-candidatura">

            <i class="fa-solid fa-folder-open"></i>

            <h2>Nenhuma candidatura encontrada</h2>

            <p>
                Você ainda não se candidatou para nenhuma vaga de estágio.
            </p>

        </div>

        <?php endif; ?>

    </div>

</div>

</body>
</html>