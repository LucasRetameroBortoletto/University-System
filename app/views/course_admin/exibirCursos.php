<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>relatório de cursos</title>
</head>
<body>
    <h2>Relatório de cursos</h2>
    <a href="/home/admin">Voltar Home</a>
    <br>

    <?php if(!empty($dados)): ?>
        <?php foreach($dados as $c): ?>
            <?php $data = new DateTime($c['created_at']) ?>
        <h3> <?= htmlspecialchars($c['name_course']); ?> -- ID: <?= htmlspecialchars($c['id']);?></h3>

    
            <?php if($c['professor_name'] === null):  ?>
                <?php $c['professor_name']="--> Nenhum professor vinculado <--"; ?>
            <?php endif; ?>
            <p><strong>Professor: <?= htmlspecialchars($c['professor_name']);?></strong></p>

        <p> Limite de estudantes: <?= htmlspecialchars($c['max_students']);?> ||  Criado em: <?= htmlspecialchars($data->format('d/m/Y H:i'))?></p>
        <p> Descrição: <?= htmlspecialchars(mb_strimwidth($c['description'], 0, 50, "...")); ?> </p>
        <a href="/course/editarCurso/<?= htmlspecialchars($c['id']);?>">Editar curso</a>
        <br>
        <a href="/course/detalhesCurso/<?= htmlspecialchars($c['id']);?>">Ver curso completo</a>
        <form action="/course/excluirCurso" method="post">
            <input type="hidden" name="id" value="<?= htmlspecialchars($c['id']); ?>">
            <button type="submit" onclick="return window.confirm('Deseja mesmo excluir esse curso?')">Excluir</button>
        </form>
        <hr>

        <?php endforeach; ?>
    <?php else: ?>
        <h2>Nenhum curso cadastrado</h2>
        <a href="/course/criarCurso">Cadastrar um curso</a>
    <?php endif; ?>
</body>
</html>