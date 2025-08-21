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
    <title>Formulário para alterar meus dados</title>
    <link rel="stylesheet" href="css/overlay.css">
    <link rel="stylesheet" href="css/snackbar.css">
    <link rel="stylesheet" href="css/form.css">
    <link rel="stylesheet" href="css/page.css">

    <script src="js/snackbar.js" type="text/javascript"></script>
    <script src="js/commom.js" type="text/javascript"></script>

    <script type="text/javascript" language="javascript">
        // Aguarda o carregamento da página e define os eventos
        // a serem monitorados
        document.addEventListener('DOMContentLoaded', function() {
            // Verifica se há alguma mensagem passada na url
            getCodMsg();
            /// Quando usuário clicar em entrar será feito todos os passo abaixo
            document.getElementById("alterar").onclick = function() {
                // Objeto com o campos a serem verificados no submit do formulário
                // contém o valor do campo, padrão regex e mensagem a ser
                // exibida em caso de ser inválido
                let fields = [{
                    value: document.getElementById('nome').value, 
                    regex: /^[a-zA-Z ÁáÃâÂãÉéÊêÍíÔôÓóÕõçÇ]*$/g, 
                    message: 'Campo Nome em branco ou com caracteres inválidos'
                },
                {
                    value: document.getElementById('senha').value, 
                    regex: /^[A-Za-z0-9 `\-=[\];\~#\\,./!@#$%:&*()_+{}|<>?]*$/g, 
                    message: 'Campo Senha em branco ou com caracteres inválidos'
                }];
                // Chama a função submit de dados do formulário
                // passando os parametros
                // fields: campos para validação,
                // mensagem de bloqueio da tela,
                // dados do formulário,
                // e função a ser executado em caso de sucesso.
                submitDados(
                    fields, 
                    'Salvando...',
                    new FormData(document.getElementById('formMeusDados')),
                    'backend/meusDados.php', 
                    function(response){
                        location.href = "listUsuarios.php?codMsg="+response.message;
                    }
                );
            };
        });

    </script>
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
        <!-- DIV da overlay bloqueia a tela enquanto faz alguma ação -->
        <div id="overlay">
            <div id="textOverlay"></div>
        </div>
        <!-- DIV do Formulário -->
        <div class="form-cad-meusdados">
            <form id="formMeusDados" method="post">
                <!-- DIV do Título do Formulário -->
                <div class="title">Alterar Meus Dados</div>
                <!-- DIV do Input Nome -->
                <div class="input-container">
                    <input id="nome" name="nome" class="input" type="text" placeholder=" " value="<?php echo $_SESSION['nome'] ?>"/>
                    <div class="cut"></div>
                    <label for="nome" class="placeholder">Informe seu nome completo</label>
                </div>
                <!-- DIV Input Senha -->
                <div class="input-container">
                    <input id="senha" name="senha" class="input" type="password" placeholder=" " />
                    <div class="cut"></div>
                    <label for="senha" class="placeholder">Informe sua nova senha</label>
                </div>
                <div class="botoes">
                    <div><button type="button" class="submit" id="alterar">Alterar</button></div>
                    <div><button type="button" class="cancelar" id="cancelar" onClick="goPage('menu.php');">Cancelar</button></div>
                </div>
            </form>
        </div>
    </main>
    <!-- DIV do rodapé -->
    <footer class="footer">
        <div>Sistema de Cadastro de Conteúdos - Etec de Vila Formosa - Projeto Integrador</div>
    </footer>
    <!-- DIV da snackbar para exibição da mensagem -->
    <div id="snackbar"></div>
</body>
</hmtl>