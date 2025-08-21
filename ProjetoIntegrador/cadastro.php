<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Cadastro</title>
    <link rel="stylesheet" href="css/overlay.css">
    <link rel="stylesheet" href="css/snackbar.css">
    <link rel="stylesheet" href="css/form.css">

    <script src="js/snackbar.js" type="text/javascript"></script>
    <script src="js/commom.js" type="text/javascript"></script>

    <script type="text/javascript" language="javascript">
        // Aguarda o carregamento da página e define os eventos
        // a serem monitorados
        document.addEventListener('DOMContentLoaded', function() {
            // Verifica se há alguma mensagem passada na url
            getCodMsg();
            // Recupera o código passado por Querystring
            let searchParams = new URLSearchParams(window.location.search);
            let codigo=searchParams.get('codigo');
            
            /// Quando usuário clicar em entrar será feito todos os passo abaixo
            document.getElementById("cadastrar").onclick = function() {
                // Objeto com o campos a serem verificados no submit do formulário
                // contém o valor do campo, padrão regex e mensagem a ser
                // exibida em caso de ser inválido
                let fields = [{
                    value: document.getElementById('nome').value, 
                    regex: /^[a-zA-Z ÁáÃâÂãÉéÊêÍíÔôÓóÕõçÇ]*$/g, 
                    message: 'Campo Nome em branco ou com caracteres inválidos'
                },
                {
                    value: document.getElementById('telefone').value, 
                    regex: /^[a-zA-Z 0-9ÁáÃâÂãÉéÊêÍíÔôÓóÕõçÇ \-\_]*$/g, 
                    message: 'Campo Telefone em branco ou com caracteres inválidos'
                },
                {
                    value: document.getElementById('email').value, 
                    regex: /^[a-zA-Z@. 0-9ÁáÃâÂãÉéÊêÍíÔôÓóÕõçÇ \-\_]*$/g, 
                    message: 'Campo Email em branco ou com caracteres inválidos'
                },
                {
                    value: document.getElementById('usuario').value, 
                    regex: /^[a-zA-Z 0-9ÁáÃâÂãÉéÊêÍíÔôÓóÕõçÇ \-\_]*$/g, 
                    message: 'Campo Usuário em branco ou com caracteres inválidos'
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
                    new FormData(document.getElementById('formCadUsuarios')),
                    'backend/usuarios_cad.php', 
                    function(response){
                        location.href = "index.php?codMsg="+response.message;
                    }
                );
            };
        });       

    </script>
</head>
<body>
    <!-- DIV da overlay bloqueia a tela enquanto faz alguma ação -->
    <div id="overlay">
        <div id="textOverlay"></div>
    </div>
    <!-- DIV do Formulário -->
    <div class="form-cad-usuarios">
        <form id="formCadUsuarios" action="" method="post">
            <input id="codigo" name="codigo" class="input" type="hidden" placeholder=" " value="0"/>
            <!-- DIV do Título do Formulário -->
            <div class="title">Cadastro</div>
            <!-- DIV do Input Nome -->
            <div class="input-container">
                <input id="nome" name="nome" class="input" type="text" placeholder=" " />
                <div class="cut"></div>
                <label for="nome" class="placeholder">Informe seu nome completo</label>
            </div>
            <!-- DIV do Input Telefone -->
            <div class="input-container">
                <input id="telefone" name="telefone" class="input" type="text" placeholder=" "/>
                <div class="cut"></div>
                <label for="telefone" class="placeholder">Informe seu telefone</label>
            </div>
            <!-- DIV do Input Email -->
            <div class="input-container">
                <input id="email" name="email" class="input" type="text" placeholder=" "/>
                <div class="cut"></div>
                <label for="email" class="placeholder">Informe seu email</label>
            </div>
            <!-- DIV do Input Usuário -->
            <div class="input-container">
                <input id="usuario" name="usuario" class="input" type="text" placeholder=" "/>
                <div class="cut"></div>
                <label for="usuario" class="placeholder">Informe seu usuário</label>
            </div>
            <!-- DIV Input Senha -->
            <div class="input-container">
                <input id="senha" name="senha" class="input" type="password" placeholder=" "/>
                <div class="cut"></div>
                <label for="senha" class="placeholder">Informe sua senha</label>
            </div>
            <div class="botoes">
                <div><button type="button" class="submit" id="cadastrar">Salvar</button></div>
                <div><button type="button" class="cancelar" id="cancelar" onClick="goPage('index.php');">Cancelar</button></div>
            </div>
        </form>
    </div>
    <!-- DIV da snackbar para exibição da mensagem -->
    <div id="snackbar"></div>
</body>
</hmtl>