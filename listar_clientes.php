<?php  
include "banco.php";

$sql = "SELECT * FROM cliente"; 

$resultado = $conexao->query($sql);

while($cliente = $resultado->fetch_assoc()) {
    echo "Nome Completo: " . $cliente['nome'] . "<br>";
    echo "Idade: " . $cliente['idade'] . "<br>";
    echo "Email: " . $cliente['email'] . "<br>";
    echo "Telefone: " . $cliente['telefone'] . "<br>";
    echo "Cidade: " . $cliente['cidade'] . "<br><br>";
}

?>