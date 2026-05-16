<?php
session_start();
require("conector.php");
if (!isset($_SESSION['email']) || $_SESSION['nivel'] !== 'admin') {
    // Se não for admin, redireciona para login
    header('Location: login.php');
    exit();
}

// Consulta os estágios
$sql = "SELECT 
estagio.id_estagio,
estagiario.nome AS estagiario,
empresa.nome AS empresa,
supervisor.nome AS supervisor,
ofertaestagio.titulo AS oferta,
estagio.data_inicio,
estagio.data_fim,
estagio.carga_horaria_semanal
FROM estagio
LEFT JOIN estagiario ON estagio.idestagiario = estagiario.idestagiario
LEFT JOIN empresa ON estagio.id_empresa = empresa.id_empresa
LEFT JOIN supervisor ON estagio.id_supervisor = supervisor.id_supervisor
LEFT JOIN ofertaestagio ON estagio.id_ofertaestagio = ofertaestagio.id_ofertaestagio";

$resultado = $conexao->query($sql);
if(!$resultado){
    die("Erro na query: " . $conexao->error);
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Lista de Estágios</title>
<style>
 
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
    font-family: 'Segoe UI', sans-serif;
}

body {
    min-height: 100vh;
    background: linear-gradient(rgba(0,0,0,0.55), rgba(0,0,0,0.55)),
                url("../imagem/fundopage.png") no-repeat center center/cover;
    color: #fff;
    padding: 40px;
}

/* CONTAINER PRINCIPAL */
.container {
    max-width: 1200px;
    margin: 0 auto;
    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(12px);
    border: 1px solid rgba(255,255,255,0.1);
    padding: 30px;
    border-radius: 20px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.4);
}

/* TÍTULO */
header h1 {
    text-align: center;
    font-size: 28px;
    margin-bottom: 25px;
    font-weight: 600;
    color: #fff;
}

/* TABELA */
table {
    width: 100%;
    border-collapse: collapse;
    overflow: hidden;
    border-radius: 15px;
}

/* HEADER DA TABELA */
table th {
    background: rgba(255,255,255,0.15);
    color: #fff;
    padding: 14px;
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* LINHAS */
table td {
    background: rgba(255,255,255,0.08);
    color: #f1f5f9;
    padding: 14px;
    font-size: 14px;
    border-bottom: 1px solid rgba(255,255,255,0.08);
}

/* HOVER SUAVE */
table tbody tr:hover td {
    background: rgba(47,79,179,0.35);
    transition: 0.25s ease;
}

/* LINHAS ALTERNADAS */
table tbody tr:nth-child(even) td {
    background: rgba(255,255,255,0.05);
}

/* EMPTY STATE */
.sem-registro {
    text-align: center;
    margin-top: 20px;
    padding: 15px;
    background: rgba(255,255,255,0.1);
    border-radius: 12px;
    font-weight: 500;
}
.btn-voltar{
    position: fixed;
    top: 20px;
    left: 20px;
    z-index: 9999;

    padding: 10px 18px;
    background: rgba(255,255,255,0.15);
    color: #fff;
    border-radius: 12px;
    text-decoration: none;
    backdrop-filter: blur(8px);
    border: 1px solid rgba(255,255,255,0.2);
    transition: 0.3s;
}

.btn-voltar:hover{
    background: rgba(255,255,255,0.25);
    transform: translateY(-3px);
}
</style>
</head>
<body>

<a href="admin.php" class="btn-voltar">Voltar</a>

<div class="container">
    <header>
        <h1>Lista de Estágios</h1>
    </header>

    <?php if($resultado->num_rows > 0): ?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Estagiário</th>
                <th>Empresa</th>
                <th>Supervisor</th>
                <th>Oferta</th>
                <th>Data Início</th>
                <th>Data Fim</th>
                <th>Carga Horária</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $resultado->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['id_estagio']; ?></td>
                <td><?php echo $row['estagiario'] ?? 'Não definido'; ?></td>
                <td><?php echo $row['empresa'] ?? 'Não definido'; ?></td>
                <td><?php echo $row['supervisor'] ?? 'Não definido'; ?></td>
                <td><?php echo $row['oferta'] ?? 'Não definido'; ?></td>
                <td><?php echo $row['data_inicio']; ?></td>
                <td><?php echo $row['data_fim']; ?></td>
                <td><?php echo $row['carga_horaria_semanal']; ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p class="sem-registro">Nenhum estágio cadastrado no momento.</p>
    <?php endif; ?>

</div>

</body>
</html>