<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/aulasweb/CadastroPDO/View/style.css">
    <title>Consulta de Produtos</title>
</head>
<body>
    <h1>Produtos cadastrados</h1>
    <table border="1">
        <tr>
            <th>Código</th>
            <th>Produto</th>
            <th>Data de Validade</th>
            <th>Preço</th>
        </tr>
        <?php foreach ($produtos as $p): ?>
            <tr>
                <td><?= $p['codigo'] ?></td>
                <td><?= htmlspecialchars($p['produto']) ?></td>
                <td><?= date('d/m/Y', strtotime($p['data_validade'])) ?></td>
                <td>R$ <?= number_format($p['preco'], 2, ',', '.') ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
