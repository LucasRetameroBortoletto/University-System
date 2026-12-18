<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Matriculando-se</h2>
    <?php if(!empty($erros)): ?>
        <?php foreach($erros as $e): ?>
            <p> <?= htmlspecialchars_decode($e); ?> </p>
        <?php endforeach; ?>
    <?php else: ?>
        
        <?= htmlspecialchars($success); ?>

    <?php endif; ?>
</body>
</html>