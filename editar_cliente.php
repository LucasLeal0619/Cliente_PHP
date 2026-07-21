<?php
include 'banco.php';

$id = $_GET['id'];
$sql = "SELECT * FROM cliente WHERE id_Cliente = $id";
$resultado = $conexao->query($sql);
$cliente = $resultado->fetch_assoc();

include 'editar.php';
?>