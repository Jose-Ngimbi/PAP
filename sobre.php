<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sobre Nós</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="shortcut icon" href="imagem/favicon.ico" type="image/x-icon">
    
   <style>
    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
        font-family: 'Poppins', sans-serif;
    }

    body {
        min-height: 100vh;
        background: url("../imagem/fundopage.png") no-repeat center center/cover;
        color: #fff;
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 20px;
        
    }

    .btn-voltar {
        margin-bottom: 30px;
        padding: 10px 20px;
        background-color: #fff;
        color: #2f4fb3;
        font-weight: 600;
        text-decoration: none;
        border-radius: 10px;
        box-shadow: 0 6px 15px rgba(0,0,0,0.2);
        transition: 0.3s;
    }

.container {
    max-width: 1000px;
    margin: 40px auto;
    padding: 30px;
    text-align: center;
    color: #fff;
}

h1 {
    font-size: 34px;
    margin-bottom: 15px;
}

.intro {
    max-width: 700px;
    margin: 0 auto 40px auto;
    font-size: 16px;
    line-height: 1.6;
    color: #eaeaea;
}

/* equipa */
.team {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
}

/* cards */
.card {
    background: rgba(255,255,255,0.08);
    padding: 20px;
    border-radius: 12px;
    backdrop-filter: blur(10px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.25);
    transition: 0.3s;
}

.card:hover {
    transform: translateY(-5px);
}

.card h3 {
    margin-bottom: 5px;
}

.card p {
    font-size: 14px;
    color: #ccc;
    margin-bottom: 15px;
}

/* links */
.card a {
    display: block;
    color: #fff;
    text-decoration: none;
    margin: 5px 0;
    font-size: 14px;
    transition: 0.3s;
}

.card a:hover {
    color: #2f4fb3;
}

</style>
</head>
<body>
    <a href="home.php" class="btn-voltar">Voltar a página Inicial</a>

   <div class="container">

    <h1>Sobre Nós</h1>

    <p class="intro">
        Somos uma equipa de desenvolvimento focada na criação de soluções digitais para
        gestão de estágios. O nosso objetivo é facilitar a ligação entre estudantes e empresas
        através de uma plataforma simples, segura e eficiente.
    </p>

    <div class="team">

        <div class="card">
            <h3>José Ngimbi</h3>
            <p>Full Stack Developer</p>
            <a href="#"><i class="fa-solid fa-envelope"></i> Email</a>
            <a href="https://github.com/Jose-Ngimbi" target="_blank"><i class="fa-brands fa-github"></i> GitHub</a>
        </div>

        <div class="card">
            <h3>Marisa Nicolau</h3>
            <p>Frontend Developer</p>
            <a href="#"><i class="fa-solid fa-envelope"></i> Email</a>
            <a href="#"><i class="fa-brands fa-github"></i> GitHub</a>
        </div>

        <div class="card">
            <h3>Jorge Matrosse</h3>
            <p>Auxiliar Developer</p>
            <a href="#"><i class="fa-solid fa-envelope"></i> Email</a>
            <a href="#" ><i class="fa-brands fa-github"></i> GitHub</a>
        </div>

        <div class="card">
            <h3>Eusebio Ebo</h3>
            <p>Frontend Developer</p>
            <a href="#"><i class="fa-solid fa-envelope"></i> Email</a>
            <a href="#" ><i class="fa-brands fa-github"></i> GitHub</a>
        </div>

    </div>

</div>

    

</body>
</html>