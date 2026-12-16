<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criação de cursos</title>
</head>
<body>
    <h2>Criação de cursos</h2>
    <?php if(isset($success)): ?>
            <p><?= htmlspecialchars($success); ?></p>
    <?php endif; ?>

    <?php if(isset($erros)): ?>
        <?php foreach($erros as $e): ?>
            <p><?= htmlspecialchars($e); ?></p>
        <?php endforeach; ?>
    <?php endif; ?>

    <form action="/course/criarCurso" method="POST">
        <label for="name_course">Nome do curso: </label>
        <input type="text" name="name_course" id="name_course" value="<?= htmlspecialchars($name_course); ?>" required>

        <label for="max_students">Limite de estudantes: </label>
        <input type="number" name="max_students" id="max_students" value="<?= htmlspecialchars($max_students); ?>" required>
        <br><br>
        <label for="description">Descrição: </label>
        <textarea name="description" id="description"><?= htmlspecialchars($description);?></textarea>
        
        <label for="role">Selecione o professor: </label>
            <select name="professor_select">
                <option value='select'>Selecione um professor</option>
                
                <?php if(!empty($professors)): ?>
                    <?php foreach($professors as $p): ?>
                         <option value=" <?= (int) $p['id']; ?>"> <?= htmlspecialchars($p['name']); ?></option>
                     <?php endforeach; ?>
                <?php endif; ?>
            </select>
        
            <button type="submit">Criar</button>
    </form>
    <a href="/home/admin">Voltar|home</a>
</body>
</html>