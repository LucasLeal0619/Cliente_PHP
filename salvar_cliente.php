<?php
include 'banco.php';

$nome = $_POST['nome'];
$idade = $_POST['idade'];
$email = $_POST['email'];
$telefone = $_POST['telefone'];
$cidade = $_POST['cidade'];

$sql = "INSERT INTO cliente (nome, idade, email, telefone, cidade) VALUES ('$nome', '$idade', '$email', '$telefone', '$cidade')";

if ($conexao->query($sql) === TRUE) {
    header("Location: listar_clientes.php");
    exit();
} else {
    echo "Erro ao cadastrar cliente: " . $conexao->error;
}
?>
