<?php
    session_start();
    require('backend/conexao.php');
    require("backend/util.php");
    if(!isset($_SESSION['login'])){
        header("Location: index.php?codMsg=1");
        exit();
    }
    if(!isset($_GET['codigo'])){
        header("Location: listConteudos.php?codMsg=2");
        exit();
    }
    if(!is_numeric($_GET['codigo'])){
        header("Location: listConteudos.php?codMsg=2");
        exit();
    }
    $codigo = cleanCampo($_GET['codigo']);
    $dados = array
    (
        "codigo" => 0,
        "titulo" => "",
        "site" => "",
        "autor" => "",
        "ano" => "",
        "produtor" => "",
        "comentarios" => "",
        "nome" => "",
    );
    if($codigo > 0){
        $sql = "SELECT * FROM produtos LEFT JOIN categorias ON produtos.codigo=categorias.id_produto WHERE produtos.codigo=$codigo";
        $resultado = @mysqli_query($conexao, $sql);
        if (!$resultado) {
            mysqli_close($conexao);
            header("Location: listConteudos.php?codMsg=3");
            die();
        }
        if(mysqli_num_rows($resultado)>0){
            $dados = mysqli_fetch_array($resultado);
        }
        else{
            mysqli_close($conexao);
            header("Location: listConteudos.php?codMsg=4");
            die();
        }
        mysqli_close($conexao);
    }
    
?>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Formulário de Cadastro de Usuários</title>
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
            // Recupera o código passado por Querystring
            let searchParams = new URLSearchParams(window.location.search);
            let codigo=searchParams.get('codigo');

            /// Quando usuário clicar em entrar será feito todos os passo abaixo
            document.getElementById("cadastrar").onclick = function() {
                // Objeto com o campos a serem verificados no submit do formulário
                // contém o valor do campo, padrão regex e mensagem a ser
                // exibida em caso de ser inválido
                let fields = [{
                    value: document.getElementById('titulo').value, 
                    regex: /^[a-zA-Z0-9 ÁáÃâÂãÉéÊêÍíÔôÓóÕõçÇ]*$/g, 
                    message: 'Campo Titulo em branco ou com caracteres inválidos'
                },
                {
                    value: document.getElementById('site').value, 
                    regex: /^[A-Za-z0-9/. `\-=[\];\~#\\,./!@#$%:&*()_+{}|<>?]*$/g, 
                    message: 'Campo Site em branco ou com caracteres inválidos'
                },
                {
                    value: document.getElementById('autor').value, 
                    regex: /^[A-Za-z0-9 `\-=[\];\~#\\,./!@#$%:&*()_+{}|<>?]*$/g, 
                    message: 'Campo Autor em branco ou com caracteres inválidos'
                },
                {
                    value: document.getElementById('ano').value, 
                    regex: /^[a-zA-Z 0-9ÁáÃâÂãÉéÊêÍíÔôÓóÕõçÇ \-\_]*$/g, 
                    message: 'Campo Ano em branco ou com caracteres inválidos'
                    
                },
                {
                    value: document.getElementById('produtor').value, 
                    regex: /^[A-Za-z0-9 `\-=[\];\~#\\,./!@#$%:&*()_+{}|<>?]*$/g, 
                    message: 'Campo Produtor em branco ou com caracteres inválidos'
                },
                {
                    value: document.getElementById('comentarios').value, 
                    regex: /^[A-Za-z0-9 `\-=[\];\~#\\,./!@#$%:&*()_+{}|<>?]*$/g, 
                    message: 'Campo Comentários em branco ou com caracteres inválidos'
                }
                ];
                // Chama a função submit de dados do formulário
                // passando os parametros
                // fields: campos para validação,
                // mensagem de bloqueio da tela,
                // dados do formulário,
                // e função a ser executado em caso de sucesso.
                submitDados(
                    fields, 
                    'Salvando...',
                    new FormData(document.getElementById('formCadConteudo')),
                    'backend/conteudos_cad.php', 
                    function(response){
                        location.href = "listConteudos.php?codMsg="+response.message;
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
        <div class="form-cad-conteudos">
            <form id="formCadConteudo" action="" method="post">
                <div class="primaria">
                    <div class="secundaria">
                        <input id="codigo" name="codigo" class="input" type="hidden" placeholder=" " value="<?php echo ($dados['codigo']) ? $dados['codigo'] : '0'; ?>" />
                        <!-- DIV do Título do Formulário -->
                        <div class="title">Cadastro de Conteúdos</div>
                        <!-- DIV do Input Título -->
                        <div class="input-container">
                            <input id="titulo" name="titulo" class="input" type="text" placeholder=" " value="<?php echo $dados['titulo']; ?>" />
                            <div class="cut cut-produto"></div>
                            <label for="titulo" class="placeholder">Informe o título do conteúdo</label>
                        </div>
                        <!-- DIV do Input Site -->
                        <div class="input-container">
                            <input id="site" name="site" class="input" type="text" placeholder=" " value="<?php echo $dados['site']; ?>" />
                            <div class="cut cut-produto"></div>
                            <label for="site" class="placeholder">Informe o site do conteúdo</label>
                        </div>
                        <!-- DIV Input Autor -->
                        <div class="input-container">
                            <input id="autor" name="autor" class="input" type="text" placeholder=" " value="<?php echo $dados['autor']; ?>" />
                            <div class="cut cut-produto"></div>
                            <label for="autor" class="placeholder">Informe o autor do conteúdo</label>
                        </div>
                        <!-- DIV Input Ano -->
                        <div class="input-container">
                            <input id="ano" name="ano" class="input numero" type="number" placeholder=" " value="<?php echo $dados['ano']; ?>" />
                            <div class="cut cut-produto"></div>
                            <label for="ano" class="placeholder">Informe o ano do conteúdo</label>
                        </div>
                        <!-- DIV Input Produtor -->
                        <div class="input-container">
                            <input id="produtor" name="produtor" class="input" type="text" placeholder=" " value="<?php echo $dados['produtor']; ?>" />
                            <div class="cut cut-produto"></div>
                            <label for="produtor" class="placeholder">Informe o produtor do conteúdo</label>
                        </div>
                        <!-- DIV Input Comentários -->
                        
                    </div>
                    <div class="secundaria">
                        <div class="title">Categorias</div>
                        <!-- DIV Input Categorias -->
                        <div class="radio-container">
                            <input name="categoria" type="radio" class="radio" value="filmes" <?php echo($dados['nome']) == "filmes" ? "checked" : " " ?>>
                            <label for class="container"> Filmes </label>
                        </div>
                        <div class="radio-container">
                            <input name="categoria" type="radio" class="radio" value="livros" <?php echo($dados['nome']) == "livros" ? "checked" : " " ?>>
                            <label for class="container"> Livros </label>
                        </div>
                        <div class="radio-container">
                            <input name="categoria" type="radio" class="radio" value="sites" <?php echo($dados['nome']) == "sites" ? "checked" : " " ?>>
                            <label for class="container"> Sites </label>
                        </div>
                        <div class="radio-container">
                            <input name="categoria" type="radio"  class="radio" value="midias diversas" <?php echo($dados['nome']) == "midias diversas" ? "checked" : " " ?>>
                            <label for class="container"> Mídias diversas </label>
                        </div>
                        <div class="radio-container">
                            <input name="categoria" type="radio" class="radio" value="outras" <?php echo($dados['nome']) == "outras" ? "checked" : " " ?>>
                            <label for class="container"> Outras </label>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="input-container2">
                        <input id="comentarios" name="comentarios" class="input" type="text" placeholder=" " value="<?php echo $dados['comentarios']; ?>" />
                        <div class="cut cut-produto"></div>
                        <label for="comentarios" class="placeholder">Informe os comentários do conteúdo</label>
                    </div>
                    <div class="botoesProduto">
                        <div><button type="button" class="submit" id="cadastrar">Salvar</button></div>
                        <div><button type="button" class="submit" id="consultar" onClick="goPage('listConteudos.php');">Consultar</button></div>
                        <div><button type="button" class="cancelar" id="cancelar" onClick="goPage('menu.php');">Cancelar</button></div>
                    </div>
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