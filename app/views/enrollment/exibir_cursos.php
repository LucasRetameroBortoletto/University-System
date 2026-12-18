<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Cursos / matricula</h2>
    <a href="/home/student">Voltar para home</a>

<?php if(!empty($dados)): ?>
        <?php foreach($dados as $c): ?>
            <?php $data = new DateTime($c['created_at']) ?>
        <h3> <?= htmlspecialchars($c['name_course']); ?></h3>

    
            <?php if($c['professor_name'] === null):  ?>
                <?php $c['professor_name']="--> Nenhum professor vinculado <--"; ?>
            <?php endif; ?>
            <p><strong>Professor: <?= htmlspecialchars($c['professor_name']);?></strong></p>

        <p> Limite de estudantes: <?= htmlspecialchars($c['max_students']);?> ||  Criado em: <?= htmlspecialchars($data->format('d/m/Y'))?></p>
        <p> Descrição: <?= htmlspecialchars(mb_strimwidth($c['description'], 0, 50, "...")); ?> </p>

        <?php if($hide_enroll_user == false): ?>
        <form action="/enrollment/inscrever" method="POST">
            <input type="hidden" name="id_curso" value="<?= htmlspecialchars($c['id']); ?>">
            <button type="sumbit" onclick="return window.confirm('Deseja se matricular neste curso?')">Inscrever</button>
        </form>
        <?php else: ?>
            <p><strong>Não é possivel se matricular já estando em um curso</strong></p>
        <?php endif; ?>
        <hr>
        <br>
        <?php endforeach; ?>
<?php endif; ?>

</body>
</html>