<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criação de atividades</title>
</head>
<body>
    <?php extract($dados); ?>

    <h2>Area do professor - Criação de atividades</h2>
    <br>
        <?php if(!empty($erros)): ?>
            <?php foreach($erros as $e): ?>
            <p><?= htmlspecialchars($e); ?></p>
            <?php endforeach; ?>
        <?php endif; ?>

         <?php if(!empty($success)): ?>
            <p><strong><?= htmlspecialchars($success); ?></p></strong>
        <?php endif; ?>

    <br>
    <form method="POST" enctype="multipart/form-data" action="/activity/criarAtividade">
        <label for="title">Titulo: </label>
        <input type="text" name="title" id="title" value="<?= htmlspecialchars($title); ?>" required >
        <label for="description">Descrição: </label>
        <textarea name="description" id="description"><?= htmlspecialchars($description); ?></textarea>
        <label for="Prazo">Prazo: </label>
        <input type="datetime-local" name="due_date" value="<?= htmlspecialchars($due_date); ?>" required >
        <label for="max_grade">Nota maxima: </label>
        <input type="number" name="max_grade" value="100" value="<?= htmlspecialchars($max_grade); ?>" required >
        <br>

        <label for="file">Material auxiliar / atividade:</label>
        <input type="file" id="file" name="file">
        <br>    

        <button type="submit">Salvar</button>
    </form>
    <a href="/home/professor">Voltar para Home</a>
</body>
</html>