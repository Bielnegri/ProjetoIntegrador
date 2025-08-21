<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login</title>
    <link rel="stylesheet" href="css/overlay.css">
    <link rel="stylesheet" href="css/snackbar.css">
    <link rel="stylesheet" href="css/form.css">
    <script src="js/snackbar.js" type="text/javascript"></script>
    <script src="js/commom.js" type="text/javascript"></script>

    <script type="text/javascript" language="javascript">
        // Aguarda o carregamento da página e define os eventos
        // a serem monitorados
        document.addEventListener("DOMContentLoaded", function(e) {
            // Verifica se há alguma mensagem passada na url
            getCodMsg();
            //Recupera a data atual

            let data = getDataAtual();
            document.getElementById('data').innerHTML = data;

            // Quando usuário clicar em entrar será feito todos os passo abaixo
            document.getElementById("entrar").onclick = function() {   
                
                let fields = [{
                    value: document.getElementById('usuario').value, 
                    regex: /^[a-zA-Z 0-9ÁáÃâÂãÉéÊêÍíÔôÓóÕõçÇ \-\_]*$/g, 
                    message: 'Campo Usuário em branco ou com caracteres inválidos'
                },
                {
                    value: document.getElementById('senha').value, 
                    regex: /^[A-Za-z0-9 `\-=[\];\~#\\,./!@#$%:&*()_+{}|<>?]*$/g, 
                    message: 'Campo Senha em branco ou com caracteres inválidos'
                }];
                
                submitDados(
                    fields, 
                    'Autenticando...',
                    new FormData(document.getElementById('formLogin')),
                    'backend/login.php', 
                    function(){
                        location.href = 'menu.php';
                    }
                );

            };
        });
    </script>
</head>
<body>
    <!-- DIV da overlay bloqueia a tela enquanto faz o login -->
    <div id="overlay">
        <div id="textOverlay"></div>
    </div>
    <!-- DIV do Formulário -->
    <div class="form-login">
        <form id="formLogin" action="" method="post">
            <!-- DIV do Título do Formulário -->
            <div class="title"><img src="logo.png"/></div>
            <div class="title"> Login </div>
            <!-- DIV do Input Usuario -->
            <div class="input-container">
                <input id="usuario" name="usuario" class="input" type="text" placeholder=" " />
                <div class="cut"></div>
                <label for="usuario" class="placeholder">Informe seu usuário</label>
            </div>
             <!-- DIV Input Semha -->
            <div class="input-container">
                <input id="senha" name="senha" class="input" type="password" placeholder=" " />
                <div class="cut"></div>
                <label for="senha" class="placeholder">Informe sua senha</label>
            </div>
            <div class="botoes botao-index">
                <button type="button" class="submit" id="entrar">Entrar</button>
            </div>
            <div class="subtitle"> Não possuí conta? Cadastre-se abaixo! </div>
            <div class="botoes botao-index">
                <button type="button" class="submit" onClick="goPage('cadastro.php');">Cadastrar-se</button>
            </div>
            <div class=input-container>
                <div class="data" id="data"></div>
            </div>
        </form>
    </div>
    <!-- DIV da snackbar para exibição da mensagen -->
    <div id="snackbar"></div>
</body>
</html>