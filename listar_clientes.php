<?php  
include "banco.php";

echo "<a href='cadastrar_cliente.php'>Cadastrar novo cliente</a><br><br>";

$sql = "SELECT * FROM cliente"; 

$resultado = $conexao->query($sql);

while($cliente = $resultado->fetch_assoc()) {
    echo "ID: " . $cliente['id_Cliente'] . "<br>";
    echo "Nome Completo: " . $cliente['nome'] . "<br>";
    echo "Idade: " . $cliente['idade'] . "<br>";
    echo "Email: " . $cliente['email'] . "<br>";
    echo "Telefone: " . $cliente['telefone'] . "<br>";
    echo "Cidade: " . $cliente['cidade'] . "<br><br>";

    echo "<a href='editar_cliente.php?id=" . $cliente['id_Cliente'] . "'>Editar</a> | ";
    echo "<a href='excluir_cliente.php?id=" . $cliente['id_Cliente'] . "'>Excluir</a><br><br>";
}

?>
