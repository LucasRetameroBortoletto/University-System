<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalhes curso</title>
</head>
<body>
    <h2>Detalhes curso: </h2>

    <?php if(!empty($erroId)): ?>
        <h2>Hmmm..Parece que não foi possivel encontrar este registro</h2>
            <?php foreach($erroId as $e): ?>
                <p><strong>Erro: <?= htmlspecialchars($e);?></strong></p>
            <?php endforeach; ?>
    <?php else: ?>
        <?php extract($dados); ?>
        <hr>
        <h2> <?= htmlspecialchars($name_course); ?> || ID: <?= htmlspecialchars($id) ?></h2>
        <?php $data = new DateTime($created_at); ?>
        <p>Criado: <?= $data->format('d/m/Y H:i') ?> || Numero max de estudantes: <?= htmlspecialchars($max_students) ?></p>
            <p>Professor: 
            <?php if($professor_name === null): ?>
            <strong>--> Nenhum professor vinculado <--</strong>    
            <?php else: ?>
                <strong><?= htmlspecialchars($professor_name); ?></strong>
            </p>
            <?php endif; //Fim tratamento de professor não vinculado?>

        <p>Descrição:  <?= nl2br(htmlspecialchars($description)); ?> </p>


    <?php endif; //Fim dos informações caso não exista erros?>


    <br>
    <a href="/course/editarCurso/<?= htmlspecialchars($id);?>">Editar curso</a>
    <br>
    <a href="/course/exibirCursos">Voltar para cursos</a>
    <br>
    <a href="/home/admin">Voltar para home</a>
</body>
</html>