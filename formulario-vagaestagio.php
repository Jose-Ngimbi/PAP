<?php
session_start();
require("conector.php");
// Verifica se a empresa fez login
if(!isset($_SESSION['id_empresa']) || $_SESSION['nivel'] !== 'empresa'){
    header("Location: login.php");
    exit();
}

// Pega o id da empresa logada
$id_empresa = $_SESSION['id_empresa'];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Publicar Vaga de Estágio</title>
<link rel="stylesheet" href="./estilo/formulario.css">
</head>
<body>
<a href="organizacao.php" class="btn-voltar">← Voltar para a página inicial</a>
<div class="caixa-conteiner">
    <div class="caixinha-card">
        <h1 class="h1">Publicar Vaga de Estágio</h1>

        <form action="processavagaestagio.php" method="POST">

            <!-- Título da Vaga -->
            <div class="caixotes">
                <input type="text" name="titulo" maxlength="100" required>
                <label>Título da Vaga</label>
            </div>

            <!-- Descrição -->
            <div class="caixotes">
                <textarea name="descricao" rows="3" maxlength="500" required></textarea>
                <label>Descrição</label>
            </div>

            <!-- Requisitos -->
            <div class="caixotes">
                <textarea name="requisitos" rows="3" maxlength="500" required></textarea>
                <label>Requisitos</label>
            </div>

            <!-- Data de Início -->
            <div class="caixotes">
                <input type="date" name="dataabertura" required>
                <div id="duracaoInfo" style="margin-top:10px;font-weight:bold;color:#fff;"></div>
                <label>Início do Estágio</label>
            </div>

            <!-- Data de Término -->
            <div class="caixotes">
                <input type="date" name="datafechamento" required>
                <div id="duracaoInfo" style="margin-top:10px;font-weight:bold;color:#fff;"></div>
                <label>Término do Estágio</label>
            </div>
            <div class="caixotes">
                <input type="text" name="localizacao" required>
                <label>Localização</label>
            </div>

            <br>
            <button type="submit" name="submit" class="button">Publicar Vaga</button>

        </form>
    </div>
</div>
<script>
const dataInicio = document.querySelector('input[name="dataabertura"]');
const dataFim = document.querySelector('input[name="datafechamento"]');
const info = document.getElementById("duracaoInfo");

function calcularDuracao(){
    if(dataInicio.value && dataFim.value){

        const inicio = new Date(dataInicio.value);
        const fim = new Date(dataFim.value);

        const diffTime = fim - inicio;
        const dias = diffTime / (1000 * 60 * 60 * 24);

        if(dias > 0){
            info.innerHTML = `📅 Duração da vaga: ${Math.floor(dias)} dias`;

            if(dias < 90){
                info.style.color = "red";
                info.innerHTML += " ⚠ mínimo 3 meses (90 dias)";
            } else {
                info.style.color = "lightgreen";
                info.innerHTML += " ✔ válida";
            }
        } else {
            info.style.color = "orange";
            info.innerHTML = "⚠ Data inválida";
        }
    } else {
        info.innerHTML = "";
    }
}

dataInicio.addEventListener("change", calcularDuracao);
dataFim.addEventListener("change", calcularDuracao);
</script>
</body>
</html>