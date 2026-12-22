<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalhes curso</title>
</head>
<body>
    <h2>Detalhes Atividades:</h2>

    <?php if(!empty($erro_id)): ?>
        <h2>Hmmm..Parece que não foi possivel encontrar esta atividade </h2>
            <?php foreach($erro_id as $e): ?>
                <p><strong>Erro: <?= htmlspecialchars($e);?></strong></p>
            <?php endforeach; ?>
    <?php else: ?>
        <hr>
            <?php $data_created = new DateTime($created_at); ?>
            <?php $due_date = new DateTime($due_date); ?>

            <h3> <?= htmlspecialchars($title); ?></h3>
        
            <p> Adicionada em: <?= htmlspecialchars($data_created->format('d/m/Y H:i'))?> || <strong> Data de conclusão: </strong><?= htmlspecialchars($due_date->format('d/m/Y H:i')); ?></p>
            <p> Descrição: <?= htmlspecialchars($description); ?> </p>
            <p>Nota maxima: <?= htmlspecialchars($max_grade); ?></p>

            <a href="/activity/download/<?=htmlspecialchars($id);?>">Baixar material auxiliar</a>
            <br>
            <a href="/submission/enviar/<?=htmlspecialchars($id)?>">Enviar atividade</a>
            <br>
            <br>

    <?php endif; //Fim dos informações caso não exista erros?>


    <a href="/home/student">Voltar para home </a>
    <br>
    <a href="/activity/exibir">Voltar para atividades</a>
</body>
</html>