<?php
include 'banco.php';

$id = $_POST['id'];
$nome = $_POST['nome'];
$idade = $_POST['idade'];
$email = $_POST['email'];
$telefone = $_POST['telefone'];
$cidade = $_POST['cidade'];

$conexao->query("ALTER TABLE cliente MODIFY telefone VARCHAR(20) NOT NULL");

$sql = "UPDATE cliente SET nome='$nome', idade='$idade', email='$email', telefone='$telefone', cidade='$cidade' WHERE id_Cliente=$id";

if ($conexao->query($sql) === TRUE) {
    header("Location: listar_clientes.php");
    exit();
} else {
    echo "Erro ao atualizar cliente: " . $conexao->error;
}
?>