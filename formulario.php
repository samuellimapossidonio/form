<?php
    // configuração do banco de dados no xampp
    $host = "localhost";
    $user = "root";
    $senha = "";
    $banco = "aula_db";

    //conectar  com o banco de dados
    $conn = new mysqli($host ,$user , $senha ,$banco)

    //verificar a conecção se esta tudo certo
    if ($conn->connect_error) {
        die("conecção nao deu certo " . $conn->connect_error);
    }

    //receber os dados do formulario no html
    $primeiro = $_POST['nome']; // nesta part ja deve estar com o nome do user 
    $segundo = $_POST['dataDeNascimento']; //nessa parte com email do user
    $terceiro = $_POST['email']; //nesta parte com a data de nascimento do user
    $quarto = $_POST['cpf'];// nesta parte com o cpf do user 

    //verificar se os dados foram recebidos
    if (empty($primeiro) || empty($segundo) || empty(terceiro) || empty(quarto)) {
        echo "por favor preencha os campos !";
        exit;
    }

    //preparar a query (consulta) oara inserir od dados  banco de dados
    $stmt = $conn->prepare( "INSERT INTO usuariod(nome ,email, data_nascimento, cpf)VALUES (?,?,?,?)";

    //verificar se a query foi preparadacorretamente 
?>