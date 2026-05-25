<?php // templates/veiculos/detalhe.php ?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($titulo) ?></title>
    <style>
        body { font-family: Arial, sans-serif; max-width:900px; margin:0 auto; padding:20px; }
        .voltar { display:inline-block; margin-bottom:18px; color:#1565C0; text-decoration:none; }
        .imagem { width:100%; max-height:420px; object-fit:cover; background:#eee; border-radius:8px; }
        .info { margin-top:18px; display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:12px; }
        .item { border:1px solid #ddd; border-radius:8px; padding:12px; }
        .label { color:#666; font-size:.85rem; margin-bottom:4px; }
        .preco { color:#1565C0; font-size:1.6rem; font-weight:bold; margin-top:18px; }
    </style>
</head>
<body>
    <a class="voltar" href="/">Voltar ao catálogo</a>
    <h1><?= htmlspecialchars($veiculo['marca'] . ' ' . $veiculo['modelo']) ?></h1>

    <img class="imagem"
         src="<?= $veiculo['imagem'] ? '/uploads/' . htmlspecialchars($veiculo['imagem']) : '/img/placeholder.png' ?>"
         alt="<?= htmlspecialchars($veiculo['marca'] . ' ' . $veiculo['modelo']) ?>">

    <div class="preco"><?= number_format((float) $veiculo['preco'], 2, ',', '.') ?> €</div>

    <div class="info">
        <div class="item">
            <div class="label">Ano</div>
            <div><?= (int) $veiculo['ano'] ?></div>
        </div>
        <div class="item">
            <div class="label">Quilómetros</div>
            <div><?= number_format((int) $veiculo['quilometros'], 0, '.', '.') ?> km</div>
        </div>
        <div class="item">
            <div class="label">Combustível</div>
            <div><?= htmlspecialchars($veiculo['combustivel']) ?></div>
        </div>
    </div>
</body>
</html>
