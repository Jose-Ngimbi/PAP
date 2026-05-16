<?php
session_start();
require("conector.php");

// Verifica se o usuário é estagiário
if(!isset($_SESSION['id']) || $_SESSION['nivel'] !== 'estagiario'){
    header("Location: login.php");
    exit();
}

// Busca todas as vagas
$sql = "SELECT o.*, e.nome 
        FROM ofertaestagio o 
        JOIN empresa e ON o.id_empresa = e.id_empresa
        ORDER BY o.dataabertura ASC";
$resultado = $conexao->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Vagas Disponíveis</title>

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

/* HEADER */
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
    font-weight: bold;
    color: #0f172a;
}

.topo p{
    color: #64748b;
    margin-top: 5px;
}

/* BADGE INFO */
.info-box{
    background: #ecfeff;
    padding: 15px 22px;
    border-radius: 15px;
    color: #0891b2;
    font-weight: 600;
    border: 1px solid #a5f3fc;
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

/* BOTÃO CANDIDATAR */
.btn-candidatar{
    background: #2563eb;
    color: white;
    border: none;
    padding: 10px 14px;
    border-radius: 10px;
    cursor: pointer;
    font-weight: 500;
    transition: 0.3s;
}

.btn-candidatar:hover{
    background: #1d4ed8;
    transform: scale(1.05);
}

/* SEM VAGAS */
.sem-vagas{
    text-align: center;
    padding: 60px 20px;
}

.sem-vagas i{
    font-size: 60px;
    color: #94a3b8;
    margin-bottom: 20px;
}

.sem-vagas h2{
    color: #0f172a;
    margin-bottom: 10px;
}

.sem-vagas p{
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

    table{
        min-width: 900px;
    }
}

</style>

</head>

<body>

<a href="sistema.php" class="btn-voltar">
    <i class="fa-solid fa-arrow-left"></i> Voltar
</a>

<div class="caixa-conteiner">

    <div class="caixinha-card">

        <!-- TOPO -->
        <div class="topo">

            <div>
                <h1>Vagas Disponíveis</h1>
                <p>Encontre oportunidades de estágio para o seu crescimento profissional</p>
            </div>

            <div class="info-box">
                <i class="fa-solid fa-briefcase"></i>
                Oportunidades Ativas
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
                <th>Ação</th>
            </tr>

            <?php while($vaga = $resultado->fetch_assoc()): ?>

            <tr>

                <td>#<?php echo $vaga['id_ofertaestagio']; ?></td>

                <td><?php echo $vaga['nome']; ?></td>

                <td><?php echo $vaga['titulo']; ?></td>

                <td><?php echo $vaga['descricao']; ?></td>

                <td><?php echo $vaga['requisitos']; ?></td>

                <td><?php echo $vaga['dataabertura']; ?></td>

                <td><?php echo $vaga['datafechamento']; ?></td>

                <td>

                    <form action="candidatar_estagio.php" method="POST">

                        <input type="hidden" name="id_ofertaestagio"
                        value="<?php echo $vaga['id_ofertaestagio']; ?>">

                        <button type="submit" class="btn-candidatar">
                            Candidatar
                        </button>

                    </form>

                </td>

            </tr>

            <?php endwhile; ?>

        </table>

        <?php else: ?>

        <div class="sem-vagas">

            <i class="fa-solid fa-circle-exclamation"></i>

            <h2>Nenhuma vaga disponível</h2>

            <p>Volte mais tarde para novas oportunidades.</p>

        </div>

        <?php endif; ?>

    </div>

</div>

</body>
</html>