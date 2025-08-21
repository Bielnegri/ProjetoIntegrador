<?php
    session_start();
    if(!isset($_SESSION['login'])){
        header("Location: index.php?codMsg=1");
        exit();
    }
?>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Menu</title>
    <link rel="stylesheet" href="css/snackbar.css">
    <link rel="stylesheet" href="css/page.css">
    <link rel="stylesheet" href="css/menu.css">

    <script src="js/snackbar.js" type="text/javascript"></script>
    <script src="js/commom.js" type="text/javascript"></script>
    
</head>
<body>
    <!-- DIV Cabeçalho -->
    <header class="header">
        <div class="title"><img src="logo.png"/></div>
        <div class="texto">Sistema de Repositório Personalizado</div>
        <div class="icon" id="logout" onClick="goPage('backend/logout.php');">
            <svg fill="none" stroke="#08d" stroke-width="2.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5.636 5.636a9 9 0 1012.728 0M12 3v9"></path>
            </svg>
            <span>Sair</span> 
        </div>
    </header>
    <!-- DIV do Corpo/Meio da página -->
    <main class="main">
        <!-- Card de Produtos -->
        <div class="card">
            <!-- Titulo do Card -->
            <div class="title">Conteudos</div>
            <!-- Icone do Card -->
            <div class="icon">
                <svg fill="none" stroke="#08d" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 11.25v8.25a1.5 1.5 0 01-1.5 1.5H5.25a1.5 1.5 0 01-1.5-1.5v-8.25M12 4.875A2.625 2.625 0 109.375 7.5H12m0-2.625V7.5m0-2.625A2.625 2.625 0 1114.625 7.5H12m0 0V21m-8.625-9.75h18c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125h-18c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"></path>
                </svg>
            </div>
            <!-- Descrição do itens no Card -->
            <div class="features">
                <ul class="no-bullets">
                    <li>Consultar</li>
                    <li>Incluir</li>
                    <li>Alterar</li>
                    <li>Excluir</li>
                </ul>
            </div>
            <!-- Link para acesso ao modulo -->
            <a href="#" class="btn" onClick="goPage('formCadConteudo.php?codigo=0');">Acessar</a>
        </div>
        <!-- Card de Meus Dados -->
        <div class="card">
            <!-- Titulo do Card -->
            <div class="title">Meus Dados</div>
            <!-- Icone do Card -->
            <div class="icon">
                <svg fill="none" stroke="#08d" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"></path>
                </svg>  
            </div>
            <!-- Descrição do itens no Card -->
            <div class="features">
                <ul class="no-bullets">
                    <li>Troca de Senha</li>
                    <li>&nbsp;</li>
                    <li>&nbsp;</li>
                    <li>&nbsp;</li>
                </ul>
            </div><!--/features-->
            <!-- Link para acesso ao modulo -->
            <a href="#" class="btn" onClick="goPage('formMeusDados.php');">Acessar</a>
        </div>
        <!--/card-->
    </main>
    <!-- DIV do rodapé -->
    <footer class="footer">
        <div>Sistema de Cadastro de Conteúdos - Etec de Vila Formosa - Projeto Integrador</div>
    </footer>
    <!-- DIV da snackbar para exibição da mensagem -->
    <div id="snackbar"></div>
</body>
</hmtl>