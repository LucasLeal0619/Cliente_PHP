<?php
include 'banco.php';

$nome = $_POST['nome'];
$idade = $_POST['idade'];
$email = $_POST['email'];
$telefone = $_POST['telefone'];
$cidade = $_POST['cidade'];

$conexao->query("ALTER TABLE cliente MODIFY telefone VARCHAR(20) NOT NULL");

$sql = "INSERT INTO cliente (nome, idade, email, telefone, cidade) VALUES ('$nome', '$idade', '$email', '$telefone', '$cidade')";

$conexao->query($sql);

echo "Cliente cadastrado com sucesso!";
?>