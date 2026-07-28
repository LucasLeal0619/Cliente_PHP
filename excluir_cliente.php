<?php 
include 'banco.php';

$id = $_GET['id'];

$sql = "DELETE FROM cliente WHERE id_Cliente = $id";

if ($conexao->query($sql) === TRUE) {
    header("Location: listar_clientes.php");
    exit();
} else {
    echo "Erro ao excluir cliente: " . $conexao->error;
}
?>
