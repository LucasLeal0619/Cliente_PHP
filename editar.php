<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Clientes</title>
    <link rel="stylesheet" href="./css/style.css">
</head>
<body>
    <div class="form-container">
        <h1>Formulário de Atualização de Clientes</h1>
        <form action="./atualizar_cliente.php" method="post">
            <input type="hidden" name="id" value="<?php echo $cliente['id_Cliente']; ?>">
            <input type="text" name="nome" placeholder="Digite o seu nome" required value="<?php echo $cliente['nome']; ?>">
            <input type="text" name="idade" placeholder="Digite a sua idade" required value="<?php echo $cliente['idade']; ?>">
            <input type="text" name="email" placeholder="Digite o seu email" required value="<?php echo $cliente['email']; ?>">
            <input type="text" name="telefone" placeholder="Digite o seu telefone" required value="<?php echo $cliente['telefone']; ?>">
            <input type="text" name="cidade" placeholder="Digite a sua cidade" required value="<?php echo $cliente['cidade']; ?>">
            <button type="submit">Atualizar Cadastro</button>
        </form>
    </div>
</body>
</html>