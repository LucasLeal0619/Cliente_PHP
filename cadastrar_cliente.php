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
        <h1>Formulário de Cadastro de Clientes</h1>
        <p><a href="listar_clientes.php">Ver clientes</a></p>
        <form action="./salvar_cliente.php" method="post">
        <input type="text" name="nome" placeholder="Digite o seu nome" required>
        <input type="text" name="idade" placeholder="Digite a sua idade" required>
        <input type="text" name="email" placeholder="Digite o seu email" required>
        <input type="text" name="telefone" placeholder="Digite o seu telefone" required>
        <input type="text" name="cidade" placeholder="Digite a sua cidade" required>
        <button type="submit">Cadastrar</button>
    </form>
    </div>
</body>
</html>