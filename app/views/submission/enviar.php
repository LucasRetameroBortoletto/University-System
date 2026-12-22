<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enviar atividade</title>
</head>
<body>
    <h2>Entrega de tividade</h2>
    <?php if(!empty($erros)): ?>
        <?php foreach($erros as $e): ?>
            <p><?= htmlspecialchars($e); ?></p>
        <?php endforeach; ?>
    <?php endif; ?>

    <?php if(!empty($success)): ?>
            <p><?= htmlspecialchars($success); ?></p>
    <?php endif; ?>

<form action="/submission/enviar/<?= htmlspecialchars($id); ?>" enctype="multipart/form-data" method="POST">
    <label for="description">Descrição: </label>
    <textarea name="description" id=""><?= htmlspecialchars($description); ?></textarea>

    <label for="file">Atividade:</label>
    <input type="file" name="file">

    <button type="submit">Enviar</button>
</form>
</body>
</html>