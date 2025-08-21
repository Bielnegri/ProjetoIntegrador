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
       
    $sql = "DELETE FROM usuarios WHERE codigo=$codigo";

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
            'message' => 7
        );
        mysqli_close($conexao);
        echo json_encode($response);
    }
?>