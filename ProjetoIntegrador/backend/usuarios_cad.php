<?php
    session_start();
    require('conexao.php');
    require('util.php');
    if(!isset($_POST['codigo']) || !isset($_POST['nome']) || !isset($_POST['telefone']) || !isset($_POST['email']) || !isset($_POST['usuario']) || !isset($_POST['senha'])){
        $response = array(
            'status' => false,
            'message' => 'Campos obrigatórios nulos!'
        );
        echo json_encode($response);
        die();
    }
    if(!is_numeric($_POST['codigo'])){
        header("Location: ../index.php");
        die();
    }
    $codigo=cleanCampo($_POST['codigo']);
    $nome=cleanCampo($_POST['nome']);
    $telefone=cleanCampo($_POST['telefone']);
    $email=cleanCampo($_POST['email']);
    $usuario=cleanCampo($_POST['usuario']);
    $senha=cleanCampo($_POST['senha']);
    $sql = "SELECT codigo FROM usuarios WHERE usuario='$usuario'";
    $resultado = @mysqli_query($conexao, $sql);
    if (!$resultado) {
        $mensagem = 3;
        $response = array(
            'status' => false,
            'message' => $mensagem
        );
        mysqli_close($conexao);
        echo json_encode($response);
        die();
    } 
    if(mysqli_num_rows($resultado)>0){
        $response = array(
            'status' => false,
            'message' => 'Usuário já cadastrado'
        );
        mysqli_close($conexao);
        echo json_encode($response);
        die();
    }
    $sql = "INSERT INTO usuarios(nome, telefone, email, usuario, senha) VALUES('$nome', '$telefone', '$email','$usuario','$senha')";
	$resultado = @mysqli_query($conexao, $sql);
    if (!$resultado) {
        $mensagem = 3;
        $response = array(
            'status' => false,
            'message' => $mensagem
        );
        mysqli_close($conexao);
        echo json_encode($response);
        die();
	} 
    else{
        $mensagem = 5;
        $response = array(
            'status' => true,
            'message' => $mensagem
        );
        mysqli_close($conexao);
        echo json_encode($response);
    }
?>