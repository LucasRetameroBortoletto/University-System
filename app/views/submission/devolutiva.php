<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>devolutiva notas</title>
</head>
<body>
    <h2>Devolutiva das atividades</h2>
        <?php if(!empty($erro)): ?>
        <?php foreach($erro as $e): ?>
        <p><?= htmlspecialchars($e); ?></p>
        <?php endforeach; ?>
    <?php else:?>
        <p><?= htmlspecialchars($success); ?></p>
    <?php endif; ?>


    <a href="/submission/exibir">Voltar para atividades</a>
</body>
</html>