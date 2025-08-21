<?php
    session_start();
    require('conexao.php');
    require('util.php');
    if(!isset($_SESSION['login'])){
        header("Location: ../index.php?codMsg=1");
        die();
    }
    if(!isset($_POST['codigo']) || !isset($_POST['titulo']) || !isset($_POST['site']) || !isset($_POST['autor']) || !isset($_POST['ano']) || !isset($_POST['produtor']) || !isset($_POST['comentarios'])){
        $response = array(
            'status' => false,
            'message' => 'Campos obrigatórios nulos!'
        );
        echo json_encode($response);
        die();
    }
    if(!is_numeric($_POST['codigo'])){
        header("Location: ../listProdutos.php?codMsg=2");
        die();
    }
    $codigo=cleanCampo($_POST['codigo']);
    $titulo=cleanCampo($_POST['titulo']);
    $site=cleanCampo($_POST['site']);
    $autor=cleanCampo($_POST['autor']);
    $ano=cleanCampo($_POST['ano']);
    $produtor=cleanCampo($_POST['produtor']);
    $comentarios=cleanCampo($_POST['comentarios']);
    $categoria = $_POST['categoria'];

    if($codigo > 0){
        $mensagem = 6;
        $sql = "UPDATE produtos SET titulo='$titulo', site='$site', autor='$autor', ano=$ano, produtor='$produtor', comentarios='$comentarios' WHERE codigo=$codigo";
    }
    else{
        $sql = "SELECT * FROM produtos WHERE BINARY titulo='$titulo'";
        $resultado = @mysqli_query($conexao, $sql);
        if (!$resultado) {
            $response = array(
                'status' => false,
                'message' => 'Problema conexão com o bando de dados'
            );
            mysqli_close($conexao);
            echo json_encode($response);
            die();
        } 
        if(mysqli_num_rows($resultado)>0){
            $response = array(
                'status' => false,
                'message' => 'Produto já cadastrado'
            );
            mysqli_close($conexao);
            echo json_encode($response);
            die();
        }
        $mensagem = 5;
        $sql = "INSERT INTO produtos(titulo, site, autor, ano, produtor, comentarios) VALUES('$titulo','$site','$autor',$ano,'$produtor','$comentarios')";
    }
	$resultado = @mysqli_query($conexao, $sql);
    
    if (!$resultado) {
        $response = array(
            'status' => false,
            'message' => 1
        );
        mysqli_close($conexao);
        echo json_encode($response);
        die();
	} 
    else{
        $last_id = mysqli_insert_id($conexao);
        if($codigo > 0){
            $mensagem = 6;
            $sql = "UPDATE categorias SET nome='$categoria' WHERE id_produto=$codigo";
        }
        else{
            $sql = "INSERT INTO categorias(nome, id_produto) VALUES('$categoria',$last_id)";
        }
        $resultado = @mysqli_query($conexao, $sql);

        if (!$resultado) {
            $response = array(
                'status' => false,
                'message' => 'Problema conexão com o bando de dados'
            );
            mysqli_close($conexao);
            echo json_encode($response);
            die();
        } 
        else{
            $response = array(
                'status' => true,
                'message' => $mensagem
            );
            mysqli_close($conexao);
            echo json_encode($response);
        }   
    }
?>