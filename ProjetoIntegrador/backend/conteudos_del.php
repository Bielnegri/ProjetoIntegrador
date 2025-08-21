<?php
    session_start();
    require('conexao.php');
    require('util.php');

    if(!isset($_SESSION['login'])){
        header("Location: ../index.php?codMsg=1");
        die();
    }
    if(!isset($_POST['codigo'])){
        $response = array(
            'status' => false,
            'message' => 'Campos obrigatórios nulos!'
        );
        echo json_encode($response);
        die();
    }
    if(!is_numeric($_POST['codigo'])){
        $response = array(
            'status' => false,
            'message' => 'Campo inválido!'
        );
        echo json_encode($response);
        die();
    }
    $codigo=cleanCampo($_POST['codigo']);

    $mensagem = 7;
    
    $sql = "DELETE FROM categorias WHERE id_produto=$codigo";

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
        $sql = "DELETE FROM produtos WHERE codigo=$codigo";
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