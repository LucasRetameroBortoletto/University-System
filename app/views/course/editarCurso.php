<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edição de cursos</title>
</head>
<body>
    <h2>Edição de curso</h2>
    <?php if(!empty($erros)): ?>
        <?php foreach($erros as $e): ?>
            <p><?= htmlspecialchars($e); ?></p>
        <?php endforeach; ?>
    <?php endif; ?>

    <?php if(!empty($success)): ?>
        <?php foreach($success as $c): ?>
            <p><?= htmlspecialchars($c); ?></p>
        <?php endforeach; ?>
    <?php endif; ?>


    <?php if(!empty($erroId)): ?>
        <?php foreach($erroId as $e): ?>
        <h2>Hmm... Parece que não foi possivel encontrar o registro</h2>
        <p><strong>Erro: <?= htmlspecialchars($e); ?></strong></p>
        <?php endforeach; ?>
    <?php else: ?>
    <form action="" method="POST">
        <label for="name_course">Nome do curso: </label>
        <input type="text" name="name_course" id="name_course" value="<?= htmlspecialchars($name_course); ?>" required>

        <label for="max_students">Limite de estudantes: </label>
        <input type="number" name="max_students" id="max_students" value="<?= htmlspecialchars($max_students); ?>" required>
        <br><br>
        <label for="description">Descrição: </label>
        <textarea name="description" id="description"><?= htmlspecialchars($description);?></textarea>
        
        <label for="role">Selecione o professor: </label>
            <select name="professor_select">
                <?php if(!empty($professor_name)): ?>
                    <option value="<?= htmlspecialchars($professor_id); ?>"><?= htmlspecialchars($professor_name); ?></option>
                <?php endif; ?>
                <option value='select'>Professor indefinido</option>
                
                <?php if(!empty($professors)): ?>
                    <?php foreach($professors as $p): ?>
                         <option value=" <?= (int) $p['id']; ?>"> <?= htmlspecialchars($p['name']); ?></option>
                     <?php endforeach; ?>
                <?php endif; ?>
            </select>
    <?php endif; ?>

            <button type="submit">Atualizar</button>
    </form>
    <a href="/course/exibirCursos">Voltar para cursos</a>
    <br>
    <a href="/home/admin">Voltar para home</a>
</body>
</html>