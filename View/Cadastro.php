<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Cadastro de Produtos</title>
</head>
<body>
    <h1>Cadastro de Produtos</h1>
    <form method="POST" action="../Controller/ProdutoController.php">
        Código: <input type="number" name="cx_codigo" min="1" required> <br>
        Produto: <input type="text" name="cx_produto" required> <br>
        Data de validade: <input type="date" name="cx_data" required> <br>
        Preço: <input type="number" name="cx_preco" step="0.01" required> <br>
        <input type="submit" value="Cadastrar">
    </form>
</body>
</html>
