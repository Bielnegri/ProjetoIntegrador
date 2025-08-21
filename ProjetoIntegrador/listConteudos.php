<?php
    session_start();
    require('backend/conexao.php');
    if(!isset($_SESSION['login'])){
        header("Location: index.php?codMsg=1");
        exit();
    }
    $sql = "SELECT * FROM produtos LEFT JOIN categorias ON produtos.codigo=categorias.id_produto ORDER BY titulo";
	$resultado = @mysqli_query($conexao, $sql);
    if (!$resultado) {
        mysqli_close($conexao);
        header("Location: listConteudos.php?codMsg=2");
        die();
	} 
?>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Lista de Produtos</title>
    <link rel="stylesheet" href="css/overlay.css">
    <link rel="stylesheet" href="css/snackbar.css">
    <link rel="stylesheet" href="css/list.css">
    <link rel="stylesheet" href="css/page.css">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/dialog.css">
    <script src="js/snackbar.js" type="text/javascript"></script>
    <script src="js/commom.js" type="text/javascript"></script>

    <script type="text/javascript" language="javascript">
        var overlayme, dialogtext, btnConfirma;
        // Aguarda o carregamento da página e define os eventos
        // a serem monitorados
        document.addEventListener('DOMContentLoaded', function() {
            // Verifica se há alguma mensagem passada na url
            getCodMsg();

            // Pega os elementos da tela de confirmação exclusão
            // pelo id
            overlayme = document.getElementById("dialog-container"); 
            dialogtext = document.getElementById("dialog-text"); 
            btnConfirma = document.getElementById("confirm");  
            // Evento do cline no botão cancelar
            // da tela de confirmação
            document.getElementById("cancel").onclick = function(){cancel(overlayme)};
    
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
        <!-- Dialog -->
        <div class="overlay" id="dialog-container">
            <div class="popup">
                <p id="dialog-text">This will be saved. Continue ?</p>
                <div class="text-right">
                <button class="dialog-btn-confirm" id="confirm">Confirmar</button>
                <button class="dialog-btn-cancel" id="cancel">Cancelar</button>
                </div>
            </div>
        </div>
        <!-- Tabela Listagem -->
        <table class="tableProduto">
            <thead>
                <!-- Barra Titulo -->
                <tr>
                    <td class="barTitulo barTituloProduto">Lista de Conteúdos</td>
                </tr>
                <!-- Barra Botão Incluir -->
                <tr>
                    <td class="barButton barButtonProduto">
                        <button type="button" class="btnAdd" onClick="goPage('formCadConteudo.php?codigo=0');"><i class="fa fa-arrow-left"></i> Voltar</button>
                        <button type="button" class="btnBack" onClick="goPage('menu.php');"><i class="fa fa-bars"></i> Menu</button>
                    </td>
                </tr>
                <!-- Cabeçalho Colunas -->
                <tr>
                    <th>Código</th>
                    <th>Titulo</th>
                    <th>Site</th>
                    <th>Autor</th>
                    <th>Ano</th>
                    <th>Produtor</th>
                    <th>Comentarios</th>
                    <th>Categoria</th>
                    <th>Opções</th>
                </tr>
            </thead>
            <tbody>
                <!-- Sem registros -->
                <?php 
                
                if(mysqli_num_rows($resultado)<=0)
                {
                ?>
                    <tr>
                        <td class="regBranco regBrancoProduto">
                            Nenhum registro encontrado.
                        </td>
                    </tr>
                <?php
                }else{
                    while($dados = $resultado->fetch_assoc()){
                ?>
                        <!-- Registros -->
                        <tr>
                            <td class="textRight"><?php echo $dados['codigo']; ?></td>
                            <td><?php echo $dados['titulo']; ?></td>
                            <td><?php echo $dados['site']; ?></td>
                            <td><?php echo $dados['autor']; ?></td>
                            <td><?php echo $dados['ano']; ?></td>
                            <td><?php echo $dados['produtor']; ?></td>
                            <td><?php echo $dados['comentarios']; ?></td>
                            <td><?php echo $dados['nome']; ?></td>
                            <td class="td-action">
                                <button type="button" class="btnEdit" title="Editar" onClick="goPage('formCadConteudo.php?codigo=<?php echo $dados['codigo']; ?>');"><i class="fa fa-edit"></i></button>
                                <button type="button" class="btnDel" title="Excluir" onClick="show_dialog('Tem certeza que deseja excluir esse registro?','<?php echo $dados['codigo']; ?>','backend/conteudos_del.php','listConteudos.php');"><i class="fa fa-trash"></i></button>
                            </td>
                        </tr>
                <?php
                    }
                }
                mysqli_close($conexao);
                ?>
            </tbody>            
        </table>
    </main>
    <!-- DIV do rodapé -->
    <footer class="footer">
        <div>Sistema de Cadastro de Conteúdos - Etec de Vila Formosa - Projeto Integrador</div>
    </footer>
    <!-- DIV da snackbar para exibição da mensagen -->
    <div id="snackbar"></div>
</body>
</hmtl>