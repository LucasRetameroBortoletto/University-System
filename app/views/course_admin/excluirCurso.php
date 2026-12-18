<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete curso</title>
</head>
<body>
    <h2>Remoção de curso</h2>
    <?php if(!empty($erros)): ?>
        <?php foreach($erros as $e): ?>
            <p> <?= htmlspecialchars($e); ?> </p>
        <?php endforeach; ?>
    <?php elseif(!empty($success)): ?>
        <p> <?= htmlspecialchars($success); ?> </p>
    <?php endif; ?>

    <a href="/course/exibirCursos">Voltar para exibição de cursos</a>
</body>
</html>